# Aplikasi PPDB - SMK PGRI 2 Ponorogo

Aplikasi Pendaftaran Peserta Didik Baru berbasis PHP Native, MySQL, Bootstrap 5, HTML, CSS, dan JavaScript. Dibuat mengikuti Jobsheet ASAS Ganjil XII RPL.

## 1. Persyaratan
- XAMPP (Apache dan MySQL)
- PHP 8.x disarankan
- Browser modern
- Koneksi internet untuk memuat Bootstrap CDN dan Bootstrap Icons

## 2. Instalasi
1. Ekstrak folder `UJIAN_PPDB_NAMA_SISWA` ke `C:\\xampp\\htdocs\\`.
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih menu **Import**, lalu impor file `database/db_ppdb.sql`.
5. Untuk database PPDB yang sudah ada, impor `database/admin_setup.sql` agar tabel admin dibuat.
6. Pastikan database `db_ppdb`, tabel `pendaftaran`, dan `admin_users` sudah terbentuk.
7. Periksa konfigurasi `config/koneksi.php`. Pengaturan bawaan XAMPP: user `root`, password kosong.
8. Buka `http://localhost/UJIAN_PPDB_NAMA_SISWA/`.
9. Buka `/admin/setup.php` untuk membuat akun administrator pertama. Gunakan kata sandi minimal 12 karakter; setelah akun pertama ada, halaman setup otomatis ditutup.
10. Masuk dari `/admin/login.php` untuk melihat, mencari, mengubah, dan menghapus data pendaftaran.

## 3. Struktur Folder
- `index.php` - halaman utama dan informasi jurusan.
- `daftar.php` - formulir pendaftaran dan modal konfirmasi.
- `proses.php` - validasi server, pemeriksaan NISN, dan INSERT.
- `hasil.php` - hasil pendaftaran dari database.
- `admin/` - halaman setup akun admin, login, dashboard, dan pengelolaan pendaftar.
- `config/koneksi.php` - koneksi PDO ke MySQL.
- `includes/` - header, footer, dan fungsi output aman.
- `includes/jurusan.php` - daftar kode, nama, ikon, dan deskripsi kompetensi keahlian.
- `assets/css/style.css` - desain responsif.
- `assets/images/jurusan-logos.svg` - kumpulan logo vektor orisinal untuk tiap jurusan.
- `assets/js/app.js` - interaksi dan lima event JavaScript.
- `database/db_ppdb.sql` - database dan tabel.
- `database/admin_setup.sql` - migrasi tabel akun admin untuk database yang sudah dibuat sebelumnya.
- `diagram/` - diagram Mermaid.

## 4. Event Handling
1. `onclick`: tombol setuju kirim pada modal.
2. `onchange`: perubahan pilihan jurusan.
3. `oninput`: umpan balik saat nama diketik dan pembatasan input nomor HP.
4. `onsubmit`: validasi form sebelum modal konfirmasi dibuka.
5. `onkeyup`: menghitung dan memeriksa panjang NISN saat tombol keyboard dilepas.

## 5. Validasi
- Seluruh field wajib diisi.
- NISN tepat 10 digit angka dan unik.
- Nomor HP 10-15 digit angka.
- Jenis kelamin hanya Laki-laki atau Perempuan.
- Pilihan jurusan dibatasi pada daftar kompetensi yang tersedia.
- Validasi dilakukan di JavaScript dan diulang di PHP.
- Penyimpanan memakai PDO prepared statement.

## 6. Pengujian Jobsheet
Centang hasil setelah mencoba setiap skenario:
- [ ] Halaman utama tampil.
- [ ] Formulir lengkap dapat diproses.
- [ ] Nama kosong ditolak.
- [ ] NISN selain 10 digit ditolak.
- [ ] Dropdown jurusan dapat digunakan.
- [ ] Modal konfirmasi tampil.
- [ ] Data valid tersimpan di MySQL.
- [ ] Halaman hasil menampilkan informasi pendaftar.
- [ ] NISN yang sama ditolak.

## 7. Catatan
- Diagram `.mmd` dapat dibuka atau dirender menggunakan Mermaid Live Editor.
- Ganti nama folder sesuai ketentuan pengumpulan: `UJIAN_PPDB_NAMA_SISWA`.
- Screenshot halaman utama, formulir, modal konfirmasi, dan hasil pendaftaran diambil setelah aplikasi dijalankan pada browser.
