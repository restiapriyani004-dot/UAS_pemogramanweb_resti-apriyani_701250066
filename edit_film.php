<?php

require_once 'classes/Film.php';
require_once 'config/database.php';

$film = new Film();

$database = new Database();
$koneksi = $database->connect();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    die("ID film tidak valid.");
}
$stmt = $koneksi->prepare("SELECT * FROM film WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    die("Film tidak ditemukan!");
}

$pesan = "";

if (isset($_POST['update'])) {

    $judul = trim($_POST['judul']);
    $genre = $_POST['genre'];
    $durasi = (int) $_POST['durasi'];
    $harga = (int) $_POST['harga'];
    $jadwal = $_POST['jadwal'];

    if ($judul == "" || $genre == "" || $durasi <= 0 || $harga <= 0) {
        $pesan = "Data film tidak valid!";
    } else {

        if ($film->editFilm(
            $id, $judul, $genre, $durasi, $harga, $jadwal
        )) {
            header("Location: film.php");
            exit;
        } else {
            $pesan = "Gagal mengubah film!";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Film</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #101522;
            color: white;
        }

        .kotak {
            background: #202a3c;
            padding: 30px;
            border-radius: 15px;
            margin-top: 50px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="col-md-6 mx-auto kotak">

        <h2 class="mb-4">Edit Data Film</h2>

        <?php if ($pesan != ""): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <label>Judul Film</label>
            <input type="text" name="judul"
                class="form-control mb-3"
                value="<?= htmlspecialchars($data['judul']) ?>"
                required>

            <label>Genre</label>
            <select name="genre" class="form-select mb-3">
                <?php
                $genres = ['Action', 'Horror', 'Drama', 'Comedy', 'Romance'];
                foreach ($genres as $g):
                ?>
                    <option value="<?= $g ?>"
                        <?= $data['genre'] == $g ? 'selected' : '' ?>>
                        <?= $g ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Durasi</label>
            <input type="number" name="durasi"
                class="form-control mb-3"
                value="<?= $data['durasi'] ?>" min="1" required>

            <label>Harga</label>
            <input type="number" name="harga"
                class="form-control mb-3"
                value="<?= $data['harga'] ?>" min="1" required>

            <label>Jadwal</label>
            <input type="time" name="jadwal"
                class="form-control mb-3"
                value="<?= htmlspecialchars($data['jadwal']) ?>" required>

            <button type="submit" name="update"
                class="btn btn-warning w-100">
                Simpan Perubahan
            </button>

            <a href="film.php"
                class="btn btn-outline-light w-100 mt-2">
                Kembali
            </a>

        </form>

    </div>

</div>

</body>
</html>