<?php

require_once 'classes/Film.php';

$film = new Film();
$dataFilm = $film->tampilkanFilm();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Website pemesanan tiket bioskop online">
    <title>Bioskop XXI - Pemesanan Tiket</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #101522;
            color: white;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #080c16;
        }

        .hero {
            padding: 60px 20px;
            background: linear-gradient(135deg, #252e4b, #111827);
            text-align: center;
        }

        .hero h1 {
            font-size: 38px;
            font-weight: bold;
        }

        .film-card {
            background: #202a3c;
            border: none;
            color: white;
            border-radius: 12px;
            height: 100%;
            transition: 0.3s;
        }

        .film-card:hover {
            transform: translateY(-5px);
        }

        .film-poster {
            height: 180px;
            background: linear-gradient(135deg, #493c8c, #172b4d);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 55px;
            border-radius: 12px 12px 0 0;
        }

        .btn-pesan {
            background: #f0ad4e;
            color: #111;
            font-weight: bold;
        }

        .btn-pesan:hover {
            background: #ffc107;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            BIOSKOP XXI
        </a>

        <div>
            <a href="index.php" class="btn btn-outline-light btn-sm">
                Beranda
            </a>

            <a href="riwayat.php" class="btn btn-outline-light btn-sm">
                Riwayat
                <a href="film.php" class="btn btn-warning btn-sm">
    Kelola Film
</a>
            </a>
        </div>
    </div>
</nav>

<section class="hero">
    <h1>SELAMAT DATANG DI BIOSKOP XXI</h1>

    <p class="mt-3">
        Pesan tiket film favoritmu sekarang!
    </p>
</section>

<div class="container py-5">

    <h2 class="mb-4">Daftar Film Terbaru</h2>

    <div class="row g-4">

        <?php if (count($dataFilm) > 0): ?>

            <?php foreach ($dataFilm as $f): ?>

                <div class="col-md-3">

                    <div class="card film-card">

                        <div class="film-poster">
                            🎬
                        </div>

                        <div class="card-body">

                            <h5 class="fw-bold">
                                <?= htmlspecialchars($f['judul']) ?>
                            </h5>

                            <p class="mb-1">
                                Genre: <?= htmlspecialchars($f['genre']) ?>
                            </p>

                            <p class="mb-1">
                                Durasi: <?= $f['durasi'] ?> menit
                            </p>

                            <p class="mb-1">
                                Jadwal: <?= htmlspecialchars($f['jadwal']) ?>
                            </p>

                            <p class="text-warning fw-bold">
                                Rp <?= number_format($f['harga'], 0, ',', '.') ?>
                            </p>

                            <a href="pesan.php?id=<?= $f['id'] ?>"
                               class="btn btn-pesan w-100">
                                Pesan Tiket
                            </a>

                        </div>
                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>Belum ada film tersedia.</p>

        <?php endif; ?>

    </div>
</div>

<footer class="text-center py-4">
    <p>© 2026 Sistem Tiket Bioskop | UAS Pemrograman Web 2</p>
</footer>

</body>
</html>