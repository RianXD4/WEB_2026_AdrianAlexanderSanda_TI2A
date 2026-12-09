# SIMPUS-mini — Jobsheet 11 & 12

Aplikasi perpustakaan mini berbasis PHP + PostgreSQL yang mencakup materi
**Jobsheet 11 (Keamanan Web Dasar)** dan **Jobsheet 12 (Integrasi Modul Peminjaman)**.

## Fitur

- CRUD buku dan anggota (prepared statement PDO).
- Login/registrasi petugas dengan `password_hash()`.
- Escape output dengan `e()` (`htmlspecialchars`, `ENT_QUOTES`) untuk mencegah XSS.
- Token CSRF per sesi pada seluruh form POST, diverifikasi sebelum query dijalankan.
- `session_regenerate_id(true)` setelah login untuk mencegah session fixation.
- Modul peminjaman: pencatatan pinjam, pengembalian, dan riwayat per anggota.
- Transaksi database (`beginTransaction` / `commit` / `rollBack`) + `SELECT ... FOR UPDATE`
  agar stok tidak bisa menjadi negatif saat dua peminjaman diproses bersamaan.
- Dashboard dengan jumlah buku, anggota, transaksi aktif, dan buku terlambat yang
  dihitung langsung dari database.
- Validasi tambahan: anggota dengan peminjaman terlambat lebih dari 14 hari tidak
  dapat meminjam buku baru.

## Menjalankan

1. Sesuaikan koneksi database lewat environment variable berikut (atau ubah
   `includes/config.php`):
   - `DB_HOST` (default `localhost`)
   - `DB_PORT` (default `5432`)
   - `DB_NAME` (default `simpus_mini`)
   - `DB_USER` (default `postgres`)
   - `DB_PASS` (default `postgres`)
2. Jalankan skema database:

   ```bash
   psql -d simpus_mini -f sql/01_buku_anggota.sql
   psql -d simpus_mini -f sql/03_peminjaman.sql
   ```

3. Jalankan aplikasi:

   ```bash
   php -S localhost:8000
   ```

   Atau akses lewat virtual host Laragon yang mengarah ke folder ini.

4. Login dengan akun awal `admin` / `admin123`, atau registrasi petugas baru.

## Struktur Modul

- `includes/helpers.php` — fungsi `e()` untuk escaping output.
- `includes/csrf.php` — `csrf_token()`, `csrf_field()`, `csrf_verify()`.
- `peminjaman/tambah.php` + `proses_tambah.php` — peminjaman baru + pengurangan stok.
- `peminjaman/kembali.php` + `proses_kembali.php` — pengembalian + penambahan stok.
- `peminjaman/riwayat.php` — riwayat peminjaman per anggota (JOIN).
- `sql/03_peminjaman.sql` — tabel `peminjaman` beserta foreign key dan index.
