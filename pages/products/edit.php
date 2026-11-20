<?php
include_once '../../config/config.php';

$idProduk = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$idProduk || $idProduk < 1) {
    header('Location: ../../pages/products/list.php?status=not_found');
    exit;
}
$stmt = mysqli_prepare($conn, 'SELECT id_produk, nama_produk, harga, diskon FROM tabel_produk WHERE id_produk = ?');
if (!$stmt) {
    header('Location: ../../pages/products/list.php?status=error');
    exit;
}
mysqli_stmt_bind_param($stmt, 'i', $idProduk);
mysqli_stmt_execute($stmt);
$produk = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$produk) {
    header('Location: ../../pages/products/list.php?status=not_found');
    exit;
}

$pageTitle = 'Edit Produk';
$activePage = 'products';
$pageStyles = ['products-edit.css'];
include '../../includes/header.php';
?>

<section class="form-panel">
    <div class="panel-header">
        <div><h2 class="panel-title">Ubah data produk</h2></div>
    </div>

    <form action="<?= app_url('process/products_process.php'); ?>" method="post">
        <input type="hidden" name="action" value="update">
        <div class="form-grid">
            <div class="form-field">
                <label for="id_produk">Kode produk</label>
                <input class="form-control" id="id_produk" name="id_produk" type="number" min="1" required value="<?= htmlspecialchars($produk['id_produk'], ENT_QUOTES, 'UTF-8'); ?>" readonly>
            </div>
            <div class="form-field">
                <label for="nama_produk">Nama produk</label>
                <input class="form-control" id="nama_produk" name="nama_produk" type="text" maxlength="30" required value="<?= htmlspecialchars($produk['nama_produk'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="form-field">
                <label for="harga">Harga</label>
                <input class="form-control" id="harga" name="harga" type="number" min="0" required value="<?= htmlspecialchars($produk['harga'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="form-field">
                <label for="diskon">Diskon</label>
                <input class="form-control" id="diskon" name="diskon" type="text" maxlength="10" required value="<?= htmlspecialchars($produk['diskon'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
        </div>
        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Simpan perubahan</button>
            <a class="btn btn-muted" href="<?= app_url('pages/products/list.php'); ?>">Batal</a>
        </div>
    </form>
</section>

<?php include '../../includes/footer.php'; ?>
