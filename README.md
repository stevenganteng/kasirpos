# POS Supermarket - Aplikasi Point of Sales

Aplikasi Point of Sales (POS) untuk supermarket berbasis web menggunakan Laravel dan MySQL. Fokus pada kecepatan kasir dan laporan yang komprehensif.

## Fitur Utama

### 1. Master Barang
- Kode barang, nama, kategori, harga beli, harga jual, barcode
- Barcode otomatis generate dari kode barang
- Barcode dapat di-scan dan otomatis masuk ke keranjang

### 2. Sistem Penjualan Kasir
- Scan barcode langsung tambah ke keranjang
- Jika barang sama di-scan ulang, qty bertambah
- Kasir bisa ubah qty manual
- Hitung subtotal dan total otomatis
- Proses bayar dan hitung kembalian
- Simpan transaksi
- Cetak nota thermal 58 mm dan 80 mm

### 3. Level User dan Hak Akses
- **Superadmin**: Kelola semua data, bisa soft delete, menu khusus, tidak terlihat oleh admin
- **Admin**: Kelola barang dan user kasir, tidak bisa soft delete, tidak bisa lihat superadmin
- **Leader Kasir**: Akses kasir, bisa batalkan scan barang dengan verifikasi PIN
- **Kasir**: Scan dan jual saja, tidak bisa batalkan scan
- **Manajer**: Hanya bisa lihat laporan, tidak bisa input atau edit data

### 4. Laporan Transaksi dan Keuangan
- Filter per bulan dan tahun
- Data laporan: total transaksi, total penjualan, total modal, keuntungan
- Chart batang untuk penjualan bulanan (ECharts.js)
- Chart lingkaran untuk perbandingan modal dan penjualan

### 5. Setting Nota
- Ubah judul toko
- Upload logo
- Alamat toko
- Footer teks nota
- Semua perubahan langsung tampil di nota

## Instalasi

### 1. Clone Repository
```bash
git clone <repository-url>
cd kasirpos
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env` dan sesuaikan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kasirpos
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Buat Database
Buat database MySQL dengan nama `kasirpos` (atau sesuai konfigurasi di .env)

### 5. Jalankan Migration dan Seeder
```bash
php artisan migrate
php artisan db:seed
```

### 6. Buat Storage Link
```bash
php artisan storage:link
```

### 7. Jalankan Aplikasi
```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## Akun Default

Setelah menjalankan seeder, tersedia akun default:

| Role | Email | Password | PIN (Leader Kasir) |
|------|-------|----------|-------------------|
| Superadmin | superadmin@pos.com | password | - |
| Admin | admin@pos.com | password | - |
| Leader Kasir | leader@pos.com | password | 1234 |
| Kasir | kasir@pos.com | password | - |
| Manajer | manajer@pos.com | password | - |

## Struktur Database

### Tabel Utama:
- `users` - Data user dengan role dan PIN
- `categories` - Kategori barang
- `products` - Master barang
- `transactions` - Transaksi penjualan
- `transaction_items` - Item dalam transaksi
- `activity_logs` - Log aktivitas sistem
- `settings` - Pengaturan aplikasi (nota, dll)

## Penggunaan

### 1. Login
- Akses `/login`
- Masukkan email dan password sesuai role

### 2. Kasir (Leader Kasir / Kasir)
- Akses menu "Kasir"
- Scan barcode atau ketik barcode di input field
- Tekan Enter untuk menambahkan ke keranjang
- Ubah qty jika perlu
- Leader Kasir bisa batalkan item dengan PIN
- Input jumlah bayar
- Klik "Bayar" untuk menyimpan transaksi
- Nota akan otomatis terbuka untuk dicetak

### 3. Master Data (Admin / Superadmin)
- **Barang**: Kelola master barang
- **Kategori**: Kelola kategori barang
- **User**: Kelola user sistem

### 4. Laporan (Manajer / Admin / Superadmin)
- Filter berdasarkan bulan dan tahun
- Lihat statistik penjualan
- Lihat grafik penjualan bulanan
- Lihat perbandingan modal vs keuntungan

### 5. Setting (Admin / Superadmin)
- Ubah nama toko
- Upload logo
- Set alamat toko
- Set footer nota

## Cetak Nota

Aplikasi mendukung 3 format cetak:
- **Print Standar**: Format A4 untuk print biasa
- **Print 58mm**: Format thermal printer 58mm
- **Print 80mm**: Format thermal printer 80mm

Akses melalui:
- `/transaction/{id}/print` - Standar
- `/transaction/{id}/print-58mm` - 58mm
- `/transaction/{id}/print-80mm` - 80mm

## Keamanan

- Role-based access control (RBAC)
- Password dan PIN di-hash menggunakan bcrypt
- Log aktivitas penting (login, logout, create, update, delete)
- Soft delete hanya untuk superadmin
- Validasi input di semua form
- CSRF protection

## Teknologi

- **Backend**: Laravel 12
- **Database**: MySQL
- **Frontend**: Bootstrap 5, jQuery
- **Charts**: ECharts.js
- **Icons**: Bootstrap Icons

## Catatan Penting

1. Pastikan storage link sudah dibuat untuk upload logo
2. Pastikan database sudah dibuat sebelum migrate
3. Untuk production, ubah semua password default
4. Pastikan file `.env` tidak di-commit ke repository
5. Untuk thermal printer, gunakan format 58mm atau 80mm

## Troubleshooting

### Error: Storage link tidak ada
```bash
php artisan storage:link
```

### Error: Class not found
```bash
composer dump-autoload
```

### Error: Migration failed
Pastikan database sudah dibuat dan konfigurasi di `.env` benar.

## License

MIT License
