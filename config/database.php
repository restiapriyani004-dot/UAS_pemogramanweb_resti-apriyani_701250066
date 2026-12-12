<?php

class Database {
    private $host = "localhost";
    private $user = "root";
    private $password = "";
    private $database = "db_tiket_bioskop";

    public function connect() {
        $koneksi = new mysqli(
            $this->host,
            $this->user,
            $this->password,
            $this->database
        );

        if ($koneksi->connect_error) {
            die("Koneksi gagal: " . $koneksi->connect_error);
        }

        return $koneksi;
    }
}

?>