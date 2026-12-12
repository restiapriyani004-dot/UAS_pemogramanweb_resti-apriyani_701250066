<?php

require_once 'classes/Tiket.php';

$tiket = new Tiket();
$data = $tiket->riwayatPemesanan();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pemesanan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #101522;
            color: white;
        }

        .table-box {
            background: #202a3c;
            padding: 25px;
            border-radius: 12px;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <h2 class="mb-4">Riwayat Pemesanan Tiket</h2>

    <div class="table-box">

        <div class="table-responsive">

            <table class="table table-dark table-striped">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Film</th>
                        <th>Jumlah Tiket</th>
                        <th>Total Harga</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>

                    <?php $no = 1; ?>

                    <?php foreach ($data as $row): ?>

                    <tr>
                        <td><?= $no++ ?></td>

                        <td>
                            <?= htmlspecialchars($row['nama_pelanggan']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['judul']) ?>
                        </td>

                        <td>
                            <?= $row['jumlah_tiket'] ?>
                        </td>

                        <td>
                            Rp <?= number_format($row['total_harga'], 0, ',', '.') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['tanggal_pesan']) ?>
                        </td>
                    </tr>

                    <?php endforeach; ?>

                    <?php if (count($data) == 0): ?>
                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada pemesanan.
                        </td>
                    </tr>
                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <a href="index.php" class="btn btn-warning">
            Kembali ke Beranda
        </a>

    </div>

</div>

</body>
</html>