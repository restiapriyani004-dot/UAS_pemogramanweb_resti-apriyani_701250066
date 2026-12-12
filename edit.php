<?php
require_once __DIR__ . '/config/database.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare('SELECT * FROM films WHERE id = ?');
$stmt->execute([$id]);
$film = $stmt->fetch();
if (!$film) { http_response_code(404); exit('Film tidak ditemukan. <a href="index.php">Kembali</a>'); }
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $genre = trim($_POST['genre'] ?? '');
    $durasi = filter_var($_POST['durasi'] ?? '', FILTER_VALIDATE_INT);
    $harga = filter_var($_POST['harga'] ?? '', FILTER_VALIDATE_INT);
    $jadwal = $_POST['jadwal'] ?? '';
    if ($judul === '' || $genre === '' || !$durasi || $durasi < 1 || $harga === false || $harga < 0 || $jadwal === '') $errors[] = 'Lengkapi semua data dengan benar.';
    if (!$errors) {
        $update = $pdo->prepare('UPDATE films SET judul=?, genre=?, durasi=?, harga=?, jadwal=? WHERE id=?');
        $update->execute([$judul, $genre, $durasi, $harga, $jadwal, $id]);
        header('Location: index.php?status=edit'); exit;
    }
    $film = array_merge($film, compact('judul', 'genre', 'durasi', 'harga', 'jadwal'));
}
$pageTitle = 'Edit Film';
require __DIR__ . '/templates/form.php';
