<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TransactionController extends Controller
{
    public function index()
    {
        return view('transaction.index');
    }

    public function scanProduct(Request $request)
    {
        $request->validate([
            'barcode' => 'required|string',
        ]);

        $scannedBarcode = trim($request->barcode);
        
        // Strategy 1: Try exact match first (most common case)
        $product = Product::where('barcode', $scannedBarcode)->first();
        
        // Strategy 2: If not found and scanned code is numeric, try normalization
        if (!$product && ctype_digit($scannedBarcode)) {
            // Normalize the scanned barcode (pad and calculate checksum if needed)
            $normalizedBarcode = Product::normalizeBarcode($scannedBarcode);
            if ($normalizedBarcode != $scannedBarcode) {
                $product = Product::where('barcode', $normalizedBarcode)->first();
            }
            
            // Strategy 3: Try searching by kode_barang (extract numbers from kode_barang)
            if (!$product) {
                $product = Product::where('kode_barang', $scannedBarcode)
                    ->orWhere('kode_barang', 'like', '%' . $scannedBarcode . '%')
                    ->first();
            }
            
            // Strategy 4: Try to generate barcode from scanned code (if it's a kode_barang)
            if (!$product && strlen($scannedBarcode) <= 12) {
                $tempProduct = new Product();
                $tempProduct->kode_barang = $scannedBarcode;
                $generatedBarcode = $tempProduct->generateBarcode();
                $product = Product::where('barcode', $generatedBarcode)->first();
            }
            
            // Strategy 5: Try matching without leading zeros (in case scanner removes them)
            if (!$product && strlen($scannedBarcode) < 13) {
                // Get all products and check if scanned barcode matches when leading zeros removed
                $allProducts = Product::whereRaw('LENGTH(barcode) = 13')->get();
                foreach ($allProducts as $p) {
                    // Remove leading zeros and compare
                    $dbBarcodeNoZeros = ltrim($p->barcode, '0');
                    if ($dbBarcodeNoZeros === $scannedBarcode || 
                        substr($p->barcode, -strlen($scannedBarcode)) === $scannedBarcode) {
                        $product = $p;
                        break;
                    }
                }
            }
        }
        
        // Strategy 6: Try searching by nama (last resort)
        if (!$product) {
            $product = Product::where('nama', 'like', '%' . $scannedBarcode . '%')->first();
        }

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Barang tidak ditemukan dengan barcode: ' . $scannedBarcode,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'product' => [
                'id' => $product->id,
                'kode_barang' => $product->kode_barang,
                'nama' => $product->nama,
                'harga_beli' => $product->harga_beli,
                'harga_jual' => $product->harga_jual,
                'barcode' => $product->barcode,
            ],
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.harga_jual' => 'required|numeric',
            'items.*.harga_beli' => 'required|numeric',
            'items.*.subtotal' => 'required|numeric',
            'total' => 'required|numeric|min:0',
            'bayar' => 'required|numeric|min:0',
            'kembalian' => 'required|numeric|min:0',
            'payment_method' => 'required|string|in:tunai,gopay,ovo,dana,shopeepay,linkaja,bank_transfer,bank_bca,bank_mandiri,bank_bni,bank_bri',
        ]);

        DB::beginTransaction();
        try {
            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'total' => $request->total,
                'bayar' => $request->bayar,
                'kembalian' => $request->kembalian,
                'payment_method' => $request->payment_method,
            ]);

            foreach ($request->items as $item) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['product_id'],
                    'qty' => $item['qty'],
                    'harga_beli' => $item['harga_beli'],
                    'harga_jual' => $item['harga_jual'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            ActivityLog::log('create_transaction', $transaction, 'Transaction created', Auth::id());

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil disimpan',
                'transaction' => $transaction->load('items.product'),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan transaksi: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function cancelItem(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'pin' => 'required|string',
        ]);

        $pin = $request->pin;
        $authorized = false;
        $leaderUser = null;

        if ($user->role === 'leader_kasir') {
            // Leader kasir membatalkan sendiri menggunakan PIN pribadinya
            if (Hash::check($pin, $user->pin)) {
                $authorized = true;
                $leaderUser = $user;
            }
        } elseif ($user->role === 'kasir') {
            // Kasir biasa harus memakai PIN dari salah satu user dengan role leader_kasir
            $leaders = User::where('role', 'leader_kasir')->whereNotNull('pin')->get();

            foreach ($leaders as $leader) {
                if (Hash::check($pin, $leader->pin)) {
                    $authorized = true;
                    $leaderUser = $leader;
                    break;
                }
            }
        }

        if (!$authorized) {
            ActivityLog::log('cancel_item_failed', null, 'Failed PIN verification for cancel item', $user->id);

            return response()->json([
                'success' => false,
                'message' => 'PIN leader kasir salah atau Anda tidak memiliki izin',
            ], 401);
        }

        ActivityLog::log('cancel_item', null, 'Item cancelled from cart', $user->id);

        return response()->json([
            'success' => true,
            'message' => 'Item berhasil dibatalkan',
        ]);
    }

    public function print($id)
    {
        $transaction = Transaction::with(['items.product', 'user'])->findOrFail($id);
        
        return view('transaction.print', compact('transaction'));
    }

    public function print58mm($id)
    {
        $transaction = Transaction::with(['items.product', 'user'])->findOrFail($id);
        
        return view('transaction.print58mm', compact('transaction'));
    }

    public function print80mm($id)
    {
        $transaction = Transaction::with(['items.product', 'user'])->findOrFail($id);
        
        return view('transaction.print80mm', compact('transaction'));
    }
}
