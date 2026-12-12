<?php
$host = 'localhost';
$dbname = 'db_daftar_film';
$username = 'root';
$password = ''; // Sesuaikan jika MySQL kamu memakai password.

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    exit('Koneksi database gagal. Pastikan MySQL aktif dan database db_daftar_film sudah dibuat.');
}
