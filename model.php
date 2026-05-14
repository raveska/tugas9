<?php
require_once 'koneksi.php';

class Studies {
    private $conn;

    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }

    // Ambil semua data studies
    public function index() {
        $sql = "SELECT s.*, l.nama_level as level_name 
                FROM studies s 
                LEFT JOIN level l ON s.id_level = l.id 
                ORDER BY s.id ASC";
        $result = mysqli_query($this->conn, $sql);
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        return $data;
    }

    // Ambil satu data by ID
    public function getById($id) {
        $id = mysqli_real_escape_string($this->conn, $id);
        $sql = "SELECT s.*, l.nama_level as level_name 
                FROM studies s 
                LEFT JOIN level l ON s.id_level = l.id 
                WHERE s.id = '$id'";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_assoc($result);
    }

    // Ambil semua level
    public function getLevel() {
        $sql = "SELECT * FROM level ORDER BY id ASC";
        $result = mysqli_query($this->conn, $sql);
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        return $data;
    }

    // Tambah data
    public function tambah($nama, $id_level, $keterangan, $tahun_lulus, $foto_sekolah) {
        $sql = "INSERT INTO studies (nama, id_level, keterangan, tahun_lulus, foto_sekolah) 
                VALUES ('$nama', '$id_level', '$keterangan', '$tahun_lulus', '$foto_sekolah')";
        return mysqli_query($this->conn, $sql);
    }

    // Update data
    public function ubah($id, $nama, $id_level, $keterangan, $tahun_lulus, $foto_sekolah) {
        $sql = "UPDATE studies SET 
                    nama='$nama', 
                    id_level='$id_level', 
                    keterangan='$keterangan', 
                    tahun_lulus='$tahun_lulus', 
                    foto_sekolah='$foto_sekolah' 
                WHERE id='$id'";
        return mysqli_query($this->conn, $sql);
    }

    // Hapus data
    public function hapus($id) {
        $sql = "DELETE FROM studies WHERE id='$id'";
        return mysqli_query($this->conn, $sql);
    }
}
?>