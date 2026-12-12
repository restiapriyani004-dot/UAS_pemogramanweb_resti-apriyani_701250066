<?php
require_once __DIR__ . '/config/database.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $genre = trim($_POST['genre'] ?? '');
    $durasi = filter_var($_POST['durasi'] ?? '', FILTER_VALIDATE_INT);
    $harga = filter_var($_POST['harga'] ?? '', FILTER_VALIDATE_INT);
    $jadwal = $_POST['jadwal'] ?? '';
    if ($judul === '' || $genre === '' || !$durasi || $durasi < 1 || $harga === false || $harga < 0 || $jadwal === '') $errors[] = 'Lengkapi semua data dengan benar.';
    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO films (judul, genre, durasi, harga, jadwal) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$judul, $genre, $durasi, $harga, $jadwal]);
        header('Location: index.php?status=tambah'); exit;
    }
}
$pageTitle = 'Tambah Film';
require __DIR__ . '/templates/form.php';
