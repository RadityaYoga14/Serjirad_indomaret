<?php
$pageTitle = 'Edit Kasir';
$activePage = 'cashiers';
$pageStyles = ['cashiers-edit.css'];
include '../../includes/header.php';
?>

<section class="form-panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Ubah data kasir</h2>
            <p class="panel-copy">Contoh form edit petugas kasir.</p>
        </div>
    </div>

    <form action="#" method="post">
        <div class="form-grid">
            <div class="form-field">
                <label for="id_kasir">Id Kasir</label>
                <input class="form-control" id="id_kasir" name="id_kasir" type="text" placeholder="Nama lengkap">
            </div>
            <div class="form-field">
                <label for="nama_kasir">Nama kasir</label>
                <input class="form-control" id="nama_kasir" name="nama_kasir" type="text" placeholder="Nama lengkap">
            </div>
            <div class="form-field">
                <label for="no_telp">No. HP</label>
                <input class="form-control" id="no_telp" name="no_telp" type="tel" placeholder="08xx-xxxx-xxxx">
            </div>
            <div class="form-field full">
                <label for="alamat">Alamat</label>
                <textarea class="form-control" id="alamat" name="alamat" placeholder="Alamat kasir"></textarea>
            </div>
        </div>
        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Simpan perubahan</button>
            <a class="btn btn-muted" href="<?= app_url('pages/cashiers/list.php'); ?>">Batal</a>
        </div>
    </form>
</section>

<?php include '../../includes/footer.php'; ?>
