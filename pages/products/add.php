<?php
$pageTitle = 'Tambah Produk';
$activePage = 'products';
$pageStyles = ['products-add.css'];
include '../../includes/header.php';
?>

<section class="form-panel">
    <div class="panel-header">
        <div><h2 class="panel-title">Form produk baru</h2></div>
    </div>

    <form action="<?= app_url('process/products_process.php'); ?>" method="post">
        <input type="hidden" name="action" value="add">
        <div class="form-grid">
            <div class="form-field">
                <label for="id_produk">Kode produk (angka)</label>
                <input class="form-control" id="id_produk" name="id_produk" type="number" min="1" required placeholder="4">
            </div>
            <div class="form-field">
                <label for="nama_produk">Nama produk</label>
                <input class="form-control" id="nama_produk" name="nama_produk" type="text" maxlength="30" required placeholder="Nama produk">
            </div>
            <div class="form-field">
                <label for="harga">Harga</label>
                <input class="form-control" id="harga" name="harga" type="number" min="0" required placeholder="0">
            </div>
            <div class="form-field">
                <label for="diskon">Diskon</label>
                <input class="form-control" id="diskon" name="diskon" type="text" maxlength="10" required placeholder="0">
            </div>
        </div>
        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Simpan produk</button>
            <a class="btn btn-muted" href="<?= app_url('pages/products/list.php'); ?>">Batal</a>
        </div>
    </form>
</section>

<?php include '../../includes/footer.php'; ?>
