<?php
require_once 'config/database.php';
require_once 'classes/Tiket.php';

$database = new Database();
$koneksi = $database->connect();

$tiket = new Tiket();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$query = $koneksi->prepare("SELECT * FROM film WHERE id = ?");
$query->bind_param("i", $id);
$query->execute();

$hasil = $query->get_result();
$film = $hasil->fetch_assoc();

if (!$film) {
    die("Film tidak ditemukan.");
}

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_pelanggan']);
    $jumlah = (int) $_POST['jumlah_tiket'];

    if ($nama !== "" && $jumlah > 0) {
        $berhasil = $tiket->pesanTiket(
            $nama,
            $id,
            $jumlah,
            (int) $film['harga']
        );

        if ($berhasil) {
            header("Location: riwayat.php");
            exit;
        } else {
            $pesan = "Pemesanan gagal. Silakan coba lagi.";
        }
    } else {
        $pesan = "Nama dan jumlah tiket harus diisi.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pesan Tiket Bioskop</title>
<style>
body {
    background: #101827;
    color: white;
    font-family: Arial;
    padding: 30px;
}
.kotak {
    background: #263b59;
    max-width: 500px;
    margin: 40px auto;
    padding: 30px;
    border-radius: 12px;
}
input {
    width: 95%;
    padding: 12px;
    margin: 10px 0 20px;
    border-radius: 6px;
    border: none;
}
button {
    background: orange;
    padding: 12px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}
a {
    color: white;
}
</style>
</head>
<body>

<div class="kotak">
    <h2>Form Pemesanan Tiket</h2>

    <h3><?= htmlspecialchars($film['judul']) ?></h3>

    <p>Harga: Rp <?= number_format($film['harga'], 0, ',', '.') ?></p>

    <?php if ($pesan != ""): ?>
        <p><?= htmlspecialchars($pesan) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Nama Pelanggan</label>
        <input type="text"
               name="nama_pelanggan"
               placeholder="Masukkan nama kamu"
               required>

        <label>Jumlah Tiket</label>
        <input type="number"
               name="jumlah_tiket"
               min="1"
               placeholder="Masukkan jumlah tiket"
               required>

        <button type="submit">
            Konfirmasi Pemesanan
        </button>

    </form>

    <br><br>
    <a href="index.php">Kembali ke Beranda</a>
</div>

</body>
</html>