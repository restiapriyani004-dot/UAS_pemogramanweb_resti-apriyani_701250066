<?php

require_once 'classes/Film.php';

$film = new Film();
$pesan = "";

// Proses tambah film
if (isset($_POST['tambah'])) {

    $judul = trim($_POST['judul']);
    $genre = $_POST['genre'];
    $durasi = (int) $_POST['durasi'];
    $harga = (int) $_POST['harga'];
    $jadwal = $_POST['jadwal'];

    if ($judul == "" || $genre == "") {
        $pesan = "Judul dan genre wajib diisi!";
    } elseif ($durasi <= 0 || $harga <= 0) {
        $pesan = "Durasi dan harga harus lebih dari 0!";
    } else {

        if ($film->tambahFilm(
            $judul,
            $genre,
            $durasi,
            $harga,
            $jadwal
        )) {
            $pesan = "Film berhasil ditambahkan!";
        } else {
            $pesan = "Gagal menambahkan film!";
        }
    }
}

// Proses hapus film
if (isset($_POST['hapus'])) {

    $id = (int) $_POST['id'];

    if ($film->hapusFilm($id)) {
        $pesan = "Film berhasil dihapus!";
    } else {
        $pesan = "Film tidak dapat dihapus karena mungkin sudah memiliki transaksi.";
    }
}

$dataFilm = $film->tampilkanFilm();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Pengelolaan Film Bioskop</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #101522;
            color: white;
        }

        .kotak {
            background: #202a3c;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .form-control, .form-select {
            background: white;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <h2 class="mb-4">Pengelolaan Film Bioskop</h2>

    <?php if ($pesan != ""): ?>
        <div class="alert alert-info">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <div class="kotak">

        <h4 class="mb-4">Tambah Film Baru</h4>

        <form method="POST">

            <div class="mb-3">
                <label>Judul Film</label>
                <input type="text" name="judul"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Genre</label>

                <select name="genre" class="form-select" required>
                    <option value="">Pilih Genre</option>
                    <option value="Action">Action</option>
                    <option value="Horror">Horror</option>
                    <option value="Drama">Drama</option>
                    <option value="Comedy">Comedy</option>
                    <option value="Romance">Romance</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Durasi (menit)</label>
                <input type="number" name="durasi"
                       class="form-control" min="1" required>
            </div>

            <div class="mb-3">
                <label>Harga Tiket</label>
                <input type="number" name="harga"
                       class="form-control" min="1" required>
            </div>

            <div class="mb-3">
                <label>Jadwal Film</label>
                <input type="time" name="jadwal"
                       class="form-control" required>
            </div>
            <a href="edit_film.php?id=<?= $f['id'] ?>"
   class="btn btn-warning btn-sm">
    Edit
</a>
            <button type="submit" name="tambah"
                    class="btn btn-warning">
                Tambahkan Film
            </button>

        </form>

    </div>

    <div class="kotak">

        <h4 class="mb-4">Daftar Film</h4>

        <div class="table-responsive">

            <table class="table table-dark table-striped">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Genre</th>
                        <th>Durasi</th>
                        <th>Harga</th>
                        <th>Jadwal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php $no = 1; ?>

                    <?php foreach ($dataFilm as $f): ?>

                    <tr>
                        <td><?= $no++ ?></td>

                        <td>
                            <?= htmlspecialchars($f['judul']) ?>
                        </td>

                        <td>
                            <?php
                            switch ($f['genre']) {
                                case 'Action':
                                    echo 'Action';
                                    break;

                                case 'Horror':
                                    echo 'Horror';
                                    break;

                                case 'Drama':
                                    echo 'Drama';
                                    break;

                                default:
                                    echo htmlspecialchars($f['genre']);
                            }
                            ?>
                        </td>

                        <td><?= $f['durasi'] ?> menit</td>

                        <td>
                            Rp <?= number_format($f['harga'], 0, ',', '.') ?>
                        </td>

                        <td><?= htmlspecialchars($f['jadwal']) ?></td>

                        <td>
                            <form method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus film ini?')">

                                <input type="hidden"
                                       name="id"
                                       value="<?= $f['id'] ?>">
<a href="edit_film.php?id=<?= $f['id'] ?>"
   class="btn btn-warning btn-sm">
    Edit
</a>

<button type="submit"
        name="hapus"
        class="btn btn-danger btn-sm">
    Hapus
</button>
                               
   

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

    <a href="index.php" class="btn btn-outline-light">
        Kembali ke Beranda
    </a>

</div>

</body>
</html>