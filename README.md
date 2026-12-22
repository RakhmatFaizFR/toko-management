# Toko Management

Aplikasi manajemen toko berbasis Laravel dan MySQL untuk database `db_toko_pbd`.

## Fitur aplikasi
- Dashboard ringkasan barang, vendor, pengadaan, dan penjualan.
- CRUD Data Barang dan Satuan.
- CRUD Data Vendor dan Pengguna.
- Pencatatan Pengadaan dan Penerimaan.
- Pencatatan Penjualan.
- Pencatatan Retur barang ke vendor.
- Riwayat Kartu Stok.
- Pengelolaan Margin Penjualan.

## Kebijakan akses database
Seluruh operasi database pada controller aplikasi menggunakan SQL langsung melalui:
- `DB::select()` dan `DB::selectOne()` untuk membaca data.
- `DB::insert()` untuk menambah data.
- `DB::update()` untuk memperbarui data.
- `DB::delete()` untuk menghapus data.
- `DB::statement()` untuk memanggil Stored Procedure.
- `DB::transaction()` untuk menjaga beberapa perintah SQL tetap konsisten dalam satu transaksi.

Controller dan route aplikasi tidak menggunakan Eloquent ORM atau Query Builder. Validasi `exists` dan `unique` yang membutuhkan akses database dilakukan melalui SQL langsung.

## Function, Stored Procedure, dan Trigger
Fitur penjualan memanggil:
- Function `fn_harga_jual(?)` untuk menghitung harga jual dari harga dasar dan margin aktif.
- Stored Procedure `sp_hitung_total_penjualan(?, ?)` untuk menghitung subtotal, nilai PPN, dan total transaksi.
- Trigger `trg_stok_penjualan` untuk memvalidasi ketersediaan stok.
- Trigger `trg_stok_penjualan_sesudah` untuk mencatat stok keluar.
- Trigger `trg_stok_penerimaan` untuk mencatat stok masuk.

File `database/sql/routines.sql` berisi definisi Function, Stored Procedure, dan Trigger tersebut. Script itu menghapus lalu membuat ulang routines dengan nama yang sama. Jalankan hanya bila routines belum ada atau setelah mencadangkan definisi yang sedang digunakan.

Retur ke vendor dicatat sebagai transaksi `R` pada `kartu_stok` oleh controller dalam transaksi database.

## Persyaratan
- PHP 8.3 atau lebih baru.
- Composer.
- MySQL yang sudah memiliki database `db_toko_pbd`.
- Node.js hanya diperlukan jika ingin membangun ulang asset frontend.

## Cara menjalankan di Laragon
1. Ekstrak folder `toko-management` ke `C:\laragon\www\toko-management`.
2. Buka terminal pada folder project.
3. Salin `.env.example` menjadi `.env`.
4. Pastikan pengaturan database pada `.env` sesuai MySQL lokal:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_toko_pbd
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Isi `DB_PASSWORD` jika MySQL kamu memakai password.
5. Jalankan:
   ```bash
   composer install
   php artisan key:generate
   php artisan optimize:clear
   php artisan serve
   ```
6. Buka `http://127.0.0.1:8000`.

## Penting untuk database yang sudah ada
Database `db_toko_pbd` adalah database yang sudah ada dan berisi tabel, view, relasi, serta data. Jangan menjalankan:
- `php artisan migrate:fresh`
- `php artisan migrate:refresh`
- Import dump yang berisi perintah `DROP TABLE`

Perintah tersebut dapat menghapus atau mengubah struktur/data database yang sedang digunakan. Project ini tidak memerlukan migrasi Laravel bawaan untuk menjalankan fitur bisnisnya.

## Catatan implementasi
- Pengadaan pada form saat ini dibuat untuk satu barang per transaksi.
- Penerimaan memilih salah satu detail pengadaan dan membatasi jumlah diterima berdasarkan sisa pesanan.
- Penjualan pada form saat ini dibuat untuk satu barang per transaksi.
- Persentase PPN dimasukkan pada form transaksi; kolom `ppn` menyimpan nilai PPN dalam rupiah.
- Kode status transaksi `1` dipakai sebagai nilai awal karena sudah diterima oleh struktur database pada pengujian sebelumnya.
- Penghapusan data master akan ditolak dengan pesan yang sesuai jika data tersebut masih dipakai oleh relasi transaksi.

## Keamanan
- File `.env` lokal tidak disertakan dalam ZIP. Buat dari `.env.example`.
- Jangan membagikan `.env`, password database, atau `APP_KEY`.
- Folder `vendor` tidak disertakan. Jalankan `composer install` setelah ekstraksi.
