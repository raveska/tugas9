<?php
session_start();
require_once '../koneksi.php';
require_once '../model.php';

$obj = new Studies();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $proses = $_POST['proses'];
    $id = isset($_POST['id']) ? $_POST['id'] : '';

    // ======= HAPUS =======
    if ($proses == 'hapus') {
        $data = $obj->getById($id);
        if (!empty($data['foto_sekolah'])) {
            $file = '../img/' . $data['foto_sekolah'];
            if (file_exists($file)) unlink($file);
        }
        $obj->hapus($id);
        header('Location: ../index.php?page=studies');
        exit;
    }

    // ======= TAMBAH / UBAH =======
    $nama        = mysqli_real_escape_string($conn, $_POST['nama']);
    $id_level    = mysqli_real_escape_string($conn, $_POST['id_level']);
    $keterangan  = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $tahun_lulus = mysqli_real_escape_string($conn, $_POST['tahun_lulus']);

    // Handle upload foto
    $foto_sekolah = isset($_POST['foto_lama']) ? $_POST['foto_lama'] : '';
    if (!empty($_FILES['foto_sekolah']['name'])) {
        $ext = pathinfo($_FILES['foto_sekolah']['name'], PATHINFO_EXTENSION);
        $foto_sekolah = 'studies_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['foto_sekolah']['tmp_name'], '../img/' . $foto_sekolah);
    }

    if ($proses == 'tambah') {
        $obj->tambah($nama, $id_level, $keterangan, $tahun_lulus, $foto_sekolah);
        header('Location: ../index.php?page=studies');
        exit;
    }

    if ($proses == 'ubah') {
        $obj->ubah($id, $nama, $id_level, $keterangan, $tahun_lulus, $foto_sekolah);
        header('Location: ../index.php?page=studies');
        exit;
    }
}
?>