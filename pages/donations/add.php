<?php
$pageTitle = 'Tambah Donasi';
$activePage = 'donations';
$pageStyles = ['donations-add.css'];
include '../../includes/header.php';
?>

<section class="form-panel">
    <div class="panel-header">
        <div><h2 class="panel-title">Form donasi</h2></div>
    </div>

    <form action="<?= app_url('process/donations_process.php'); ?>" method="post">
        <input type="hidden" name="action" value="add">
        <div class="form-grid">
            <div class="form-field">
                <label for="id_donasi">Kode donasi (angka)</label>
                <input class="form-control" id="id_donasi" name="id_donasi" type="number" min="1" required placeholder="3">
            </div>
            <div class="form-field">
                <label for="nama_donasi">Nama pelanggan</label>
                <input class="form-control" id="nama_donasi" name="nama_donasi" type="text" maxlength="20" required placeholder="Pelanggan Umum">
            </div>
            <div class="form-field">
                <label for="harga_donasi">Nominal</label>
                <input class="form-control" id="harga_donasi" name="harga_donasi" type="number" min="0" required placeholder="0">
            </div>
        </div>
        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Simpan donasi</button>
            <a class="btn btn-muted" href="<?= app_url('pages/donations/list.php'); ?>">Batal</a>
        </div>
    </form>
</section>

<?php include '../../includes/footer.php'; ?>
