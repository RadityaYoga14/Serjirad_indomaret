<?php
include_once '../../config/config.php';

$idKasir = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$idKasir || $idKasir < 1) {
    header('Location: ../../pages/cashiers/list.php?status=not_found');
    exit;
}

$stmt = mysqli_prepare($conn, 'SELECT id_kasir, nama_kasir, no_telp, alamat FROM tabel_kasir WHERE id_kasir = ?');
if (!$stmt) {
    header('Location: ../../pages/cashiers/list.php?status=error');
    exit;
}
mysqli_stmt_bind_param($stmt, 'i', $idKasir);
mysqli_stmt_execute($stmt);
$cashier = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$cashier) {
    header('Location: ../../pages/cashiers/list.php?status=not_found');
    exit;
}

$pageTitle = 'Edit Kasir';
$activePage = 'cashiers';
$pageStyles = ['cashiers-edit.css'];
include '../../includes/header.php';
?>

<section class="form-panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Ubah data kasir</h2>
        </div>
    </div>

    <form action="<?= app_url('process/cashiers_process.php'); ?>" method="post">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id_kasir" value="<?= (int) $cashier['id_kasir']; ?>">
        <div class="form-grid">
            <div class="form-field">
                <label for="nama_kasir">Nama kasir</label>
                <input class="form-control" id="nama_kasir" name="nama_kasir" type="text" maxlength="10" required value="<?= htmlspecialchars($cashier['nama_kasir'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="form-field">
                <label for="no_telp">No. HP</label>
                <input class="form-control" id="no_telp" name="no_telp" type="tel" maxlength="15" required value="<?= htmlspecialchars($cashier['no_telp'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="form-field full">
                <label for="alamat">Alamat</label>
                <textarea class="form-control" id="alamat" name="alamat" maxlength="50" required><?= htmlspecialchars($cashier['alamat'], ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>
        </div>
        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Simpan perubahan</button>
            <a class="btn btn-muted" href="<?= app_url('pages/cashiers/list.php'); ?>">Batal</a>
        </div>
    </form>
</section>

<?php include '../../includes/footer.php'; ?>
