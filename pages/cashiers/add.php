<?php
$pageTitle = 'Tambah Kasir';
$activePage = 'cashiers';
$pageStyles = ['cashiers-add.css'];
include '../../includes/header.php';
?>

<section class="form-panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Form kasir baru</h2>
        </div>
    </div>

    <form action="<?= app_url('process/cashiers_process.php'); ?>" method="post">
        <div class="form-grid">
            <input type="hidden" name="action" value="add">
            <div class="form-field">
                <label for="nama_kasir">Nama kasir</label>
                <input class="form-control" id="nama_kasir" name="nama_kasir" type="text" maxlength="10" required placeholder="Nama kasir">
            </div>
            <div class="form-field">
                <label for="no_telp">No. HP</label>
                <input class="form-control" id="no_telp" name="no_telp" type="tel" maxlength="15" required placeholder="08xx-xxxx-xxxx">
            </div>
            <div class="form-field full">
                <label for="alamat">Alamat</label>
                <textarea class="form-control" id="alamat" name="alamat" maxlength="50" required placeholder="Alamat kasir"></textarea>
            </div>
        </div>
        <div class="form-actions">
            <input type="submit" value="Submit" class="btn btn_success">
            <a class="btn btn-muted" href="<?= app_url('pages/cashiers/list.php'); ?>">Batal</a>
        </div>
    </form>
</section>

<?php include '../../includes/footer.php'; ?>
