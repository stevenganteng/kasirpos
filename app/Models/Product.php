<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'kode_barang',
        'nama',
        'category_id',
        'harga_beli',
        'harga_jual',
        'barcode',
    ];

    protected $casts = [
        'harga_beli' => 'decimal:2',
        'harga_jual' => 'decimal:2',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            // Only generate barcode if completely empty
            // If user provides barcode, use it as is (no override)
            if (empty($product->barcode) || trim($product->barcode) === '') {
                $product->barcode = $product->generateBarcode();
            }
            // If barcode provided manually, keep as is (supports alphanumeric)
            elseif (!empty($product->barcode)) {
                $product->barcode = trim($product->barcode);
                // Only normalize if numeric and not 13 digits (for EAN-13 compatibility)
                if (ctype_digit($product->barcode) && strlen($product->barcode) != 13) {
                    $product->barcode = self::normalizeBarcode($product->barcode);
                }
                // If alphanumeric or already valid numeric, keep as is
            }
        });
        
        static::updating(function ($product) {
            // Only normalize barcode if it's being changed (dirty)
            // NEVER regenerate barcode automatically on update
            if ($product->isDirty('barcode') && !empty($product->barcode)) {
                // User is updating barcode manually
                $barcode = trim($product->barcode);
                // Only normalize if numeric and not 13 digits (for EAN-13 compatibility)
                if (ctype_digit($barcode) && strlen($barcode) != 13) {
                    $product->barcode = self::normalizeBarcode($barcode);
                }
                // If alphanumeric or already valid numeric, keep as is
            }
            // If barcode is not dirty, keep it as is (no changes)
        });
    }
    
    /**
     * Normalize barcode to ensure it's 13 digits
     */
    public static function normalizeBarcode($barcode)
    {
        // Remove non-numeric characters
        $digits = preg_replace('/\D/', '', (string) $barcode);
        
        // If already 13 digits, return as is
        if (strlen($digits) == 13) {
            return $digits;
        }
        
        // If less than 13, pad with zeros
        if (strlen($digits) < 13) {
            $digits = str_pad($digits, 12, '0', STR_PAD_LEFT);
            // Calculate checksum
            $sumOdd = 0;
            $sumEven = 0;
            for ($i = 0; $i < 12; $i++) {
                $digit = (int) $digits[$i];
                if (($i % 2) === 0) {
                    $sumOdd += $digit;
                } else {
                    $sumEven += $digit;
                }
            }
            $checksum = (10 - (($sumOdd + ($sumEven * 3)) % 10)) % 10;
            return $digits . $checksum;
        }
        
        // If more than 13, truncate and recalculate
        $digits = substr($digits, 0, 12);
        $sumOdd = 0;
        $sumEven = 0;
        for ($i = 0; $i < 12; $i++) {
            $digit = (int) $digits[$i];
            if (($i % 2) === 0) {
                $sumOdd += $digit;
            } else {
                $sumEven += $digit;
            }
        }
        $checksum = (10 - (($sumOdd + ($sumEven * 3)) % 10)) % 10;
        return $digits . $checksum;
    }

    /**
     * Generate EAN-13 compatible barcode from kode_barang
     *
     * This generates a 13 digit numeric code:
     * - Take only numeric characters from kode_barang
     * - Pad/truncate to 12 digits
     * - Calculate the 13th digit as EAN-13 checksum
     *
     * Hasilnya bisa dipakai di mesin barcode scanner yang
     * diset membaca EAN-13.
     */
    public function generateBarcode()
    {
        // Ambil hanya angka dari kode_barang
        $digits = preg_replace('/\D/', '', (string) $this->kode_barang);

        // Pastikan panjang 12 digit (EAN-13: 12 data + 1 checksum)
        $digits = substr($digits, 0, 12);
        $digits = str_pad($digits, 12, '0', STR_PAD_LEFT);

        // Hitung checksum EAN-13
        $sumOdd  = 0; // posisi 1,3,5,7,9,11 (index 0,2,4,6,8,10)
        $sumEven = 0; // posisi 2,4,6,8,10,12 (index 1,3,5,7,9,11)

        for ($i = 0; $i < 12; $i++) {
            $digit = (int) $digits[$i];
            if (($i % 2) === 0) {
                $sumOdd += $digit;
            } else {
                $sumEven += $digit;
            }
        }

        $checksum = (10 - (($sumOdd + ($sumEven * 3)) % 10)) % 10;

        return $digits . $checksum;
    }

    /**
     * Get the category that owns the product
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get all transaction items for this product
     */
    public function transactionItems()
    {
        return $this->hasMany(TransactionItem::class);
    }
}
