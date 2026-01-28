<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\RolePermission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultPermissions = [
            // Dashboard
            ['name' => 'dashboard', 'display_name' => 'Dashboard', 'group' => 'dashboard', 'description' => 'Akses halaman dashboard'],
            
            // Transaction
            ['name' => 'transaction.index', 'display_name' => 'Kasir', 'group' => 'transaction', 'description' => 'Akses halaman kasir'],
            ['name' => 'transaction.scan', 'display_name' => 'Scan Barcode', 'group' => 'transaction', 'description' => 'Scan barcode barang'],
            ['name' => 'transaction.store', 'display_name' => 'Simpan Transaksi', 'group' => 'transaction', 'description' => 'Simpan transaksi penjualan'],
            ['name' => 'transaction.cancel-item', 'display_name' => 'Batalkan Item', 'group' => 'transaction', 'description' => 'Batalkan item dari keranjang'],
            ['name' => 'transaction.print', 'display_name' => 'Cetak Nota', 'group' => 'transaction', 'description' => 'Cetak nota transaksi'],
            
            // Report
            ['name' => 'report.index', 'display_name' => 'Laporan', 'group' => 'report', 'description' => 'Akses halaman laporan'],
            
            // Product
            ['name' => 'product.index', 'display_name' => 'Lihat Barang', 'group' => 'master_data', 'description' => 'Lihat daftar barang'],
            ['name' => 'product.create', 'display_name' => 'Tambah Barang', 'group' => 'master_data', 'description' => 'Tambah barang baru'],
            ['name' => 'product.edit', 'display_name' => 'Edit Barang', 'group' => 'master_data', 'description' => 'Edit data barang'],
            ['name' => 'product.delete', 'display_name' => 'Hapus Barang', 'group' => 'master_data', 'description' => 'Hapus barang (soft delete)'],
            
            // Category
            ['name' => 'category.index', 'display_name' => 'Lihat Kategori', 'group' => 'master_data', 'description' => 'Lihat daftar kategori'],
            ['name' => 'category.create', 'display_name' => 'Tambah Kategori', 'group' => 'master_data', 'description' => 'Tambah kategori baru'],
            ['name' => 'category.edit', 'display_name' => 'Edit Kategori', 'group' => 'master_data', 'description' => 'Edit data kategori'],
            ['name' => 'category.delete', 'display_name' => 'Hapus Kategori', 'group' => 'master_data', 'description' => 'Hapus kategori (soft delete)'],
            
            // User
            ['name' => 'user.index', 'display_name' => 'Lihat User', 'group' => 'user_management', 'description' => 'Lihat daftar user'],
            ['name' => 'user.create', 'display_name' => 'Tambah User', 'group' => 'user_management', 'description' => 'Tambah user baru'],
            ['name' => 'user.edit', 'display_name' => 'Edit User', 'group' => 'user_management', 'description' => 'Edit data user'],
            ['name' => 'user.delete', 'display_name' => 'Hapus User', 'group' => 'user_management', 'description' => 'Hapus user (soft delete)'],
            
            // Setting
            ['name' => 'setting.index', 'display_name' => 'Setting', 'group' => 'setting', 'description' => 'Akses halaman setting'],
            ['name' => 'setting.update', 'display_name' => 'Update Setting', 'group' => 'setting', 'description' => 'Update pengaturan aplikasi'],
            
            // Permission
            ['name' => 'permission.index', 'display_name' => 'Hak Akses', 'group' => 'system', 'description' => 'Kelola hak akses per role'],
        ];

        // Create permissions
        foreach ($defaultPermissions as $perm) {
            Permission::firstOrCreate(
                ['name' => $perm['name']],
                $perm
            );
        }

        // Set default permissions for each role
        $defaultRolePermissions = [
            'admin' => [
                'dashboard', 'report.index',
                'product.index', 'product.create', 'product.edit',
                'category.index', 'category.create', 'category.edit',
                'user.index', 'user.create', 'user.edit',
                'setting.index', 'setting.update',
                'permission.index',
            ],
            'leader_kasir' => [
                'transaction.index', 'transaction.scan', 'transaction.store',
                'transaction.cancel-item', 'transaction.print',
            ],
            'kasir' => [
                'transaction.index', 'transaction.scan', 'transaction.store',
                'transaction.print',
            ],
            'manajer' => [
                'dashboard', 'report.index',
            ],
        ];

        foreach ($defaultRolePermissions as $role => $permissionNames) {
            foreach ($permissionNames as $permName) {
                $permission = Permission::where('name', $permName)->first();
                if ($permission) {
                    RolePermission::firstOrCreate(
                        ['role' => $role, 'permission_id' => $permission->id]
                    );
                }
            }
        }
    }
}
