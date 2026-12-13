# Rancangan Aplikasi Sistem Informasi Laporan Transaksi Servis Mobil (RBAC)
**Mahasiswa:** Raihan Ramadhan (231011403340 - Kelas 07TPLK006)

## Akun Demo (3 Role)
- **Admin:** `admin` / `password`
- **Kasir:** `kasir` / `password`
- **Pemilik:** `pemilik` / `password`

## Panduan Deploy ke Web Hosting (InfinityFree / cPanel)
1. Buat database MySQL baru di panel hosting Anda.
2. Buka **phpMyAdmin** di hosting, lalu **Import** file `database.sql`.
3. Upload seluruh isi folder `sistem_informasi_servis_mobil` ke dalam `htdocs` atau `public_html`.
4. Edit file `config/koneksi.php` dan sesuaikan variabel `$host`, `$user`, `$pass`, dan `$db` sesuai pengaturan database hosting Anda.
