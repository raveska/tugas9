<?php
require_once 'koneksi.php';
require_once 'model.php';

$obj = new Studies();
$rs = $obj->index();
?>

<h3>Riwayat Studi</h3>

<table class="table table-striped">
    <tr>
        <th>Nama Sekolah</th>
        <th>Level</th>
        <th>Tahun Lulus</th>
        <th>Aksi</th>
    </tr>
    <?php foreach ($rs as $studies) { ?>
    <tr>
        <td><?= $studies['nama'] ?></td>
        <td><?= $studies['level_name'] ?></td>
        <td><?= $studies['tahun_lulus'] ?></td>
        <td>
            <!-- Tombol Detail -->
            <a href="index.php?page=studies_detail&id=<?= $studies['id'] ?>" 
               class="btn btn-info btn-sm" title="Detail">
                <i class="fas fa-eye"></i>
            </a>
            <!-- Tombol Edit -->
            <a href="index.php?page=studies_form&id=<?= $studies['id'] ?>" 
               class="btn btn-warning btn-sm" title="Edit">
                <i class="fas fa-pencil-alt"></i>
            </a>
            <!-- Tombol Hapus -->
            <form method="POST" action="controller/studiesController.php" style="display:inline">
                <input type="hidden" name="proses" value="hapus">
                <input type="hidden" name="id" value="<?= $studies['id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm" title="Hapus"
                    onclick="return confirm('Yakin ingin hapus data ini?')">
                    <i class="fas fa-trash"></i>
                </button>
            </form>
        </td>
    </tr>
    <?php } ?>
</table>