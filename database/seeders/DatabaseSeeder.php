<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Superadmin
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@pos.com',
            'password' => Hash::make('password'),
            'role' => 'superadmin',
        ]);

        // Create Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@pos.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Leader Kasir
        User::create([
            'name' => 'Leader Kasir',
            'email' => 'leader@pos.com',
            'password' => Hash::make('password'),
            'role' => 'leader_kasir',
            'pin' => Hash::make('1234'),
        ]);

        // Create Kasir
        User::create([
            'name' => 'Kasir',
            'email' => 'kasir@pos.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
        ]);

        // Create Manajer
        User::create([
            'name' => 'Manajer',
            'email' => 'manajer@pos.com',
            'password' => Hash::make('password'),
            'role' => 'manajer',
        ]);

        // Create Default Settings
        Setting::set('store_name', 'POS Supermarket');
        Setting::set('store_address', 'Jl. Contoh No. 123, Jakarta');
        Setting::set('receipt_footer', 'Terima kasih atas kunjungan Anda');

        // Create Sample Categories
        $category1 = Category::create([
            'name' => 'Makanan',
            'description' => 'Kategori makanan',
        ]);

        $category2 = Category::create([
            'name' => 'Minuman',
            'description' => 'Kategori minuman',
        ]);

        $category3 = Category::create([
            'name' => 'Snack',
            'description' => 'Kategori snack',
        ]);

        // Create Sample Products
        Product::create([
            'kode_barang' => 'BRG001',
            'nama' => 'Indomie Goreng',
            'category_id' => $category1->id,
            'harga_beli' => 2500,
            'harga_jual' => 3500,
        ]);

        Product::create([
            'kode_barang' => 'BRG002',
            'nama' => 'Aqua 600ml',
            'category_id' => $category2->id,
            'harga_beli' => 2000,
            'harga_jual' => 3000,
        ]);

        Product::create([
            'kode_barang' => 'BRG003',
            'nama' => 'Chitato',
            'category_id' => $category3->id,
            'harga_beli' => 5000,
            'harga_jual' => 7000,
        ]);

        // Seed Permissions
        $this->call(PermissionSeeder::class);
    }
}
