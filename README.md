# Aplikasi Daftar Film — PHP & MySQL

Aplikasi CRUD sederhana untuk mengelola daftar film: melihat, menambah, mengedit, dan menghapus data.

## Persyaratan
- XAMPP (Apache dan MySQL)
- PHP 7.4+ dengan PDO MySQL
- Browser

## Cara menjalankan
1. Ekstrak folder `daftar_film_php_mysql` ke `C:\xampp\htdocs\`.
2. Buka XAMPP Control Panel, jalankan **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih tab **Import**, pilih file `database/daftar_film.sql`, lalu klik **Import/Go**.
5. Buka `http://localhost/daftar_film_php_mysql/`.

Jika username/password MySQL berbeda, ubah pengaturan di `config/database.php`.

## Fitur
- Daftar film dengan judul, genre, durasi, harga, dan jadwal.
- Tambah film dengan validasi sederhana.
- Edit data film.
- Hapus film dengan konfirmasi.
- Query menggunakan PDO prepared statements.

## Rencana 5 commit Git
Jalankan perintah berikut dari folder proyek di Git Bash. Jika ingin memakai nama/email sendiri, atur `git config` terlebih dahulu.

```bash
git init
git add README.md database/daftar_film.sql
git commit -m "1. Tambahkan struktur database dan dokumentasi"
git add config/database.php
git commit -m "2. Tambahkan koneksi PHP ke MySQL"
git add index.php assets/style.css
git commit -m "3. Buat halaman daftar film dan tampilan"
git add tambah.php templates/form.php
git commit -m "4. Tambahkan fitur tambah film"
git add edit.php hapus.php
git commit -m "5. Tambahkan fitur edit dan hapus film"
```

Untuk menghubungkan ke repository GitHub yang sudah dibuat:

```bash
git branch -M main
git remote add origin https://github.com/USERNAME/NAMA-REPOSITORY.git
git push -u origin main
```

Ganti URL remote dengan URL repository milik sendiri. Jika remote `origin` sudah ada, jangan jalankan perintah `git remote add` lagi.
