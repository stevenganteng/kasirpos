<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;

class RegenerateBarcodes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'barcode:regenerate {--force : Force regenerate even if barcode exists}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Regenerate barcodes for all products to ensure consistency';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Regenerating barcodes...');
        
        $force = $this->option('force');
        $products = Product::all();
        $updated = 0;
        $skipped = 0;
        
        foreach ($products as $product) {
            $oldBarcode = $product->barcode;
            
            // Generate new barcode
            $newBarcode = $product->generateBarcode();
            
            // Check if barcode needs update
            if ($force || empty($oldBarcode) || strlen($oldBarcode) != 13 || $oldBarcode != $newBarcode) {
                $product->barcode = $newBarcode;
                $product->save();
                $updated++;
                
                if ($oldBarcode != $newBarcode) {
                    $this->line("Product {$product->nama} ({$product->kode_barang}): {$oldBarcode} -> {$newBarcode}");
                }
            } else {
                $skipped++;
            }
        }
        
        $this->info("Completed! Updated: {$updated}, Skipped: {$skipped}");
        
        return Command::SUCCESS;
    }
}
