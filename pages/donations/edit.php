<?php
include_once '../../config/config.php';

$idDonasi = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$idDonasi || $idDonasi < 1) {
    header('Location: ../../pages/donations/list.php?status=not_found');
    exit;
}
$stmt = mysqli_prepare($conn, 'SELECT id_donasi, nama_donasi, harga_donasi FROM tabel_donasi WHERE id_donasi = ?');
if (!$stmt) {
    header('Location: ../../pages/donations/list.php?status=error');
    exit;
}
mysqli_stmt_bind_param($stmt, 'i', $idDonasi);
mysqli_stmt_execute($stmt);
$donasi = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$donasi) {
    header('Location: ../../pages/donations/list.php?status=not_found');
    exit;
}

$pageTitle = 'Edit Donasi';
$activePage = 'donations';
$pageStyles = ['donations-edit.css'];
include '../../includes/header.php';
?>

<section class="form-panel">
    <div class="panel-header">
        <div><h2 class="panel-title">Ubah data donasi</h2></div>
    </div>

    <form action="<?= app_url('process/donations_process.php'); ?>" method="post">
        <input type="hidden" name="action" value="update">
        <div class="form-grid">
            <div class="form-field">
                <label for="id_donasi">Kode donasi</label>
                <input class="form-control" id="id_donasi" name="id_donasi" type="number" min="1" required value="<?= htmlspecialchars($donasi['id_donasi'], ENT_QUOTES, 'UTF-8'); ?>" readonly>
            </div>
            <div class="form-field">
                <label for="nama_donasi">Nama pelanggan</label>
                <input class="form-control" id="nama_donasi" name="nama_donasi" type="text" maxlength="20" required value="<?= htmlspecialchars($donasi['nama_donasi'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="form-field">
                <label for="harga_donasi">Nominal</label>
                <input class="form-control" id="harga_donasi" name="harga_donasi" type="number" min="0" required value="<?= htmlspecialchars($donasi['harga_donasi'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
        </div>
        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Simpan perubahan</button>
            <a class="btn btn-muted" href="<?= app_url('pages/donations/list.php'); ?>">Batal</a>
        </div>
    </form>
</section>

<?php include '../../includes/footer.php'; ?>
