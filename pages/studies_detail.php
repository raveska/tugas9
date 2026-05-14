<?php
require_once 'koneksi.php';
require_once 'model.php';

$obj = new Studies();
$id = isset($_GET['id']) ? $_GET['id'] : '';
$data = $obj->getById($id);
?>

<h3>Detail Riwayat Studi</h3>

<?php if ($data) { ?>
<table class="table table-bordered w-50">
    <tr>
        <th>Nama Sekolah</th>
        <td><?= $data['nama'] ?></td>
    </tr>
    <tr>
        <th>Level</th>
        <td><?= $data['level_name'] ?></td>
    </tr>
    <tr>
        <th>Keterangan</th>
        <td><?= $data['keterangan'] ?></td>
    </tr>
    <tr>
        <th>Tahun Lulus</th>
        <td><?= $data['tahun_lulus'] ?></td>
    </tr>
    <tr>
        <th>Foto Sekolah</th>
        <td>
            <?php if (!empty($data['foto_sekolah'])) { ?>
                <img src="img/<?= $data['foto_sekolah'] ?>" width="150px">
            <?php } else { ?>
                <i>Tidak ada foto</i>
            <?php } ?>
        </td>
    </tr>
</table>
<?php } else { ?>
    <div class="alert alert-danger">Data tidak ditemukan!</div>
<?php } ?>

<a href="index.php?page=studies" class="btn btn-secondary">Kembali</a>
<a href="index.php?page=studies_form&id=<?= $id ?>" class="btn btn-warning">Edit</a>