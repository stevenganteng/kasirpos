<?php

namespace App\Http\Controllers;

use App\Helpers\BarcodeGenerator;
use App\Models\Product;
use Illuminate\Http\Request;

class BarcodeController extends Controller
{
    /**
     * Generate and display barcode image
     */
    public function show($id, Request $request)
    {
        $product = Product::findOrFail($id);
        
        $width = (int) $request->get('width', 400);
        $height = (int) $request->get('height', 150);
        
        // Validate barcode exists
        if (empty($product->barcode)) {
            abort(400, 'Product barcode is empty');
        }

        // Jika barcode numeric 13 digit, gunakan SVG EAN-13 (tidak butuh ekstensi GD)
        if (ctype_digit($product->barcode) && strlen($product->barcode) === 13) {
            $svg = BarcodeGenerator::generateSvgEAN13($product->barcode, $width, $height);

            if ($svg === false) {
                abort(500, 'Failed to generate SVG barcode');
            }

            return response($svg, 200)
                ->header('Content-Type', 'image/svg+xml')
                ->header('Cache-Control', 'public, max-age=3600')
                ->header('Content-Disposition', 'inline; filename=\"barcode.svg\"');
        }

        // Fallback: gunakan generator berbasis GD (untuk alphanumeric / format lain)
        $img = BarcodeGenerator::generate($product->barcode, $width, $height);

        if ($img === false) {
            abort(500, 'Failed to generate barcode');
        }

        ob_start();
        imagepng($img, null, 0); // No compression for crisp barcode
        $imageData = ob_get_contents();
        ob_end_clean();
        imagedestroy($img);

        return response($imageData, 200)
            ->header('Content-Type', 'image/png')
            ->header('Cache-Control', 'public, max-age=3600')
            ->header('Content-Disposition', 'inline; filename=\"barcode.png\"');
    }
    
    /**
     * Generate barcode by barcode number
     */
    public function generate($barcode, Request $request)
    {
        $width = (int) $request->get('width', 400);
        $height = (int) $request->get('height', 150);
        
        // Validate barcode format
        if (strlen($barcode) != 13 || !ctype_digit($barcode)) {
            abort(400, 'Invalid barcode format. Must be 13 digits.');
        }
        
        $img = BarcodeGenerator::generateEAN13($barcode, $width, $height);
        
        if ($img === false) {
            abort(500, 'Failed to generate barcode');
        }
        
        ob_start();
        imagepng($img, null, 0); // No compression for crisp barcode
        $imageData = ob_get_contents();
        ob_end_clean();
        imagedestroy($img);
        
        return response($imageData, 200)
            ->header('Content-Type', 'image/png')
            ->header('Cache-Control', 'public, max-age=3600')
            ->header('Content-Disposition', 'inline; filename="barcode.png"');
    }

    /**
     * Print barcode in 58mm thermal size
     */
    public function print58mm($id)
    {
        $product = Product::findOrFail($id);
        
        if (empty($product->barcode)) {
            abort(400, 'Product barcode is empty');
        }
        
        return view('barcode.print58mm', compact('product'));
    }

    /**
     * Print barcode in 80mm thermal size
     */
    public function print80mm($id)
    {
        $product = Product::findOrFail($id);
        
        if (empty($product->barcode)) {
            abort(400, 'Product barcode is empty');
        }
        
        return view('barcode.print80mm', compact('product'));
    }
}
