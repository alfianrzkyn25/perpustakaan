# E-Perpus Kelompok 3

Aplikasi ini menggunakan **PHP + MySQL + Bootstrap**. GitHub dipakai untuk menyimpan versi kode (repository), bukan untuk menjalankan PHP.

## Menjalankan di komputer (Laragon / XAMPP)

1. Letakkan folder proyek di folder web server, misalnya `www/perpustkaan_kel3-master` (Laragon) atau `htdocs/perpustkaan_kel3-master` (XAMPP).
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin, buat database bernama `perpustakaan`, lalu import `perpustakaan.sql`.
4. Periksa `models/m_koneksi.php`. Sesuaikan host, username, password, dan nama database dengan pengaturan lokal.
5. Buka `http://localhost/perpustkaan_kel3-master/`.

## Catatan GitHub

- Push ke GitHub tidak otomatis membuat aplikasi PHP berjalan.
- **Jangan aktifkan GitHub Pages sebagai hosting aplikasi ini**, karena GitHub Pages tidak memproses PHP dan tidak menyediakan MySQL untuk aplikasi.
- Gunakan server yang mendukung PHP dan MySQL untuk menjalankan aplikasinya. Repository GitHub tetap dapat dipakai untuk menyimpan dan mengelola source code.

## Struktur penting

- `assets/` — CSS dan file gambar yang diunggah.
- `view/` — halaman aplikasi.
- `controller/` — proses login, buku, peminjaman, pengembalian, dan denda.
- `models/` — koneksi database, model login, dan helper URL.
