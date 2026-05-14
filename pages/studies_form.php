<?php
require_once 'koneksi.php';
require_once 'model.php';

$obj = new Studies();
$levels = $obj->getLevel();

$id = isset($_GET['id']) ? $_GET['id'] : '';
$data = $id ? $obj->getById($id) : null;
$proses = $id ? 'ubah' : 'tambah';
$judul = $id ? 'Edit Riwayat Studi' : 'Tambah Riwayat Studi';
?>

<h3><?= $judul ?></h3>

<form method="POST" action="controller/studiesController.php" enctype="multipart/form-data">
    <input type="hidden" name="proses" value="<?= $proses ?>">
    <input type="hidden" name="id" value="<?= $id ?>">
    <input type="hidden" name="foto_lama" value="<?= $data ? $data['foto_sekolah'] : '' ?>">

    <div class="mb-3">
        <label class="form-label">Nama Sekolah</label>
        <input type="text" name="nama" class="form-control" 
               value="<?= $data ? $data['nama'] : '' ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Level</label>
        <select name="id_level" class="form-select" required>
            <option value="">-- Pilih Level --</option>
            <?php foreach ($levels as $lv) { ?>
                <option value="<?= $lv['id'] ?>" 
                    <?= ($data && $data['id_level'] == $lv['id']) ? 'selected' : '' ?>>
                    <?= $lv['nama_level'] ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Keterangan</label>
        <textarea name="keterangan" class="form-control" rows="3"><?= $data ? $data['keterangan'] : '' ?></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Tahun Lulus</label>
        <input type="text" name="tahun_lulus" class="form-control" 
               placeholder="cth: 2019 - 2022"
               value="<?= $data ? $data['tahun_lulus'] : '' ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Foto Sekolah</label>
        <?php if ($data && !empty($data['foto_sekolah'])) { ?>
            <div class="mb-2">
                <img src="img/<?= $data['foto_sekolah'] ?>" width="100px">
            </div>
        <?php } ?>
        <input type="file" name="foto_sekolah" class="form-control" accept="image/*">
    </div>

    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="index.php?page=studies" class="btn btn-secondary">Batal</a>
</form>