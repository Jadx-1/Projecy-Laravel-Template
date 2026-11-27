# Catatan Perbaikan Proyek Laravel

## Modul yang sudah disiapkan
- **Member:** tambah, tampil, edit, dan hapus data (nama, email, nomor telepon).
- **Categories:** tambah, tampil, edit, dan hapus kategori (nama dan deskripsi).
- **Products:** daftar, tambah, edit, hapus, dan endpoint JSON produk.
- **Users:** tambah, tampil, edit, dan hapus user. Password tetap di-hash dan tidak ditampilkan pada tabel.

## Menjalankan proyek
1. Pastikan PHP dan Composer sudah terpasang serta MySQL aktif jika memakai konfigurasi MySQL.
2. Jika file `.env` lokal kamu masih ada, pertahankan file itu. Jika belum ada, salin `.env.example` menjadi `.env`.
3. Atur koneksi database di `.env`. Untuk konfigurasi MySQL, contoh:
   - `DB_CONNECTION=mysql`
   - `DB_HOST=127.0.0.1`
   - `DB_PORT=3306`
   - `DB_DATABASE=laravel_pos`
   - `DB_USERNAME=root`
   - `DB_PASSWORD=` (sesuaikan dengan password MySQL milikmu)
4. Buat database `laravel_pos` di MySQL jika belum ada.
5. Jalankan:
   ```bash
   php artisan key:generate
   php artisan migrate
   php artisan optimize:clear
   php artisan serve
   ```
6. Buka alamat lokal yang ditampilkan oleh `php artisan serve`.

**Penting:** gunakan `php artisan migrate`, bukan `migrate:fresh`, agar tabel/data lama tidak dihapus. Migrasi baru hanya menambahkan tabel `members` dan `categories`.

## Catatan
- File `.env` sengaja tidak disertakan dalam ZIP agar APP_KEY dan konfigurasi lokal tidak tersebar. File `.env.example` tetap tersedia.
- Route `POST /member` sekarang tersedia melalui `member.store`; form tambah member mengirim ke route tersebut.
- Modul transaksi, order, dan laporan belum memiliki implementasi backend pada proyek sumber, sehingga tautan placeholder-nya tidak ditampilkan sebagai fitur aktif.
- Pengujian sintaks PHP dan daftar route berhasil dijalankan. Migrasi database belum dapat diuji di lingkungan pemeriksaan ini karena ekstensi driver PDO SQLite tidak tersedia; jalankan migrasi di lingkungan PHP/MySQL milikmu.
