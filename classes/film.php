<?php

require_once __DIR__ . '/../config/database.php';

class Film {

    private $koneksi;

    public function __construct() {
        $database = new Database();
        $this->koneksi = $database->connect();
    }

    // Mengambil semua data film
    public function tampilkanFilm() {
        $sql = "SELECT * FROM film ORDER BY id DESC";
        $hasil = $this->koneksi->query($sql);

        $dataFilm = [];

        while ($row = $hasil->fetch_assoc()) {
            $dataFilm[] = $row;
        }

        return $dataFilm;
    }

    // Menambahkan film
    public function tambahFilm($judul, $genre, $durasi, $harga, $jadwal) {

        $sql = "INSERT INTO film
        (judul, genre, durasi, harga, jadwal)
        VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->koneksi->prepare($sql);

        $stmt->bind_param(
            "ssiis",
            $judul,
            $genre,
            $durasi,
            $harga,
            $jadwal
        );

        return $stmt->execute();
    }
// Mengedit data film
    public function editFilm($id, $judul, $genre, $durasi, $harga, $jadwal) {

        $sql = "UPDATE film SET
                judul = ?,
                genre = ?,
                durasi = ?,
                harga = ?,
                jadwal = ?
                WHERE id = ?";

        $stmt = $this->koneksi->prepare($sql);

        $stmt->bind_param(
            "ssiisi",
            $judul,
            $genre,
            $durasi,
            $harga,
            $jadwal,
            $id
        );

        return $stmt->execute();
    }
    // Menghapus film
    public function hapusFilm($id) {
        $sql = "DELETE FROM film WHERE id = ?";
        $stmt = $this->koneksi->prepare($sql);
        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}

?>