<?php

require_once __DIR__ . '/../config/database.php';

class Tiket {

    private $koneksi;

    public function __construct() {
        $database = new Database();
        $this->koneksi = $database->connect();
    }

    // Menghitung total pembayaran
    public function hitungTotal($harga, $jumlah) {
        return $harga * $jumlah;
    }

    // Memproses pemesanan tiket
    public function pesanTiket($nama, $film_id, $jumlah, $harga) {

        if ($nama == "" || $jumlah <= 0) {
            return false;
        }

        $total = $this->hitungTotal($harga, $jumlah);

        $sql = "INSERT INTO pemesanan
        (nama_pelanggan, film_id, jumlah_tiket, total_harga)
        VALUES (?, ?, ?, ?)";

        $stmt = $this->koneksi->prepare($sql);

        $stmt->bind_param(
            "siii",
            $nama,
            $film_id,
            $jumlah,
            $total
        );

        return $stmt->execute();
    }

    // Menampilkan riwayat pemesanan
    public function riwayatPemesanan() {

        $sql = "SELECT pemesanan.*, film.judul
                FROM pemesanan
                JOIN film ON pemesanan.film_id = film.id
                ORDER BY pemesanan.id DESC";

        $hasil = $this->koneksi->query($sql);

        $data = [];

        while ($row = $hasil->fetch_assoc()) {
            $data[] = $row;
        }

        return $data;
    }
}

?>