<?php
include_once '../../config/config.php';
$result = mysqli_query($conn, 'SELECT id_donasi, nama_donasi, harga_donasi FROM tabel_donasi ORDER BY id_donasi DESC');
$pageTitle = 'Data Donasi';
$activePage = 'donations';
$pageStyles = ['donations-list.css'];
include '../../includes/header.php';
?>

<section class="table-panel">
    <div class="table-toolbar">
        <div>
            <h2 class="panel-title">Daftar donasi</h2>
            <p class="panel-copy">Catatan donasi pelanggan dari database.</p>
        </div>
        <div class="action-row">
            <input class="form-control search-box" type="search" placeholder="Cari donasi">
            <a class="btn btn-primary" href="<?= app_url('pages/donations/add.php'); ?>">Catat donasi</a>
        </div>
    </div>

    <?php if (isset($_GET['status'])): ?>
        <p class="panel-copy" role="status">
            <?php
            $messages = [
                'added' => 'Donasi berhasil ditambahkan.',
                'updated' => 'Donasi berhasil diperbarui.',
                'deleted' => 'Donasi berhasil dihapus.',
                'not_found' => 'Data donasi tidak ditemukan.',
                'error' => 'Donasi gagal diproses. Periksa kembali data yang dimasukkan.',
            ];
            echo htmlspecialchars($messages[$_GET['status']] ?? '', ENT_QUOTES, 'UTF-8');
            ?>
        </p>
    <?php endif; ?>

    <div class="table-wrap">
        <table class="table table-hover align-middle mb-0 data-table">
            <thead>
                <tr><th>Kode</th><th>Nama pelanggan</th><th>Nominal</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id_donasi'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['nama_donasi'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>Rp <?= number_format((int) $row['harga_donasi'], 0, ',', '.'); ?></td>
                            <td><span class="badge badge-green">Masuk</span></td>
                            <td class="action-row">
                                <a class="btn btn-muted" href="<?= app_url('pages/donations/edit.php?id=' . urlencode($row['id_donasi'])); ?>">Edit</a>
                                <form action="<?= app_url('process/donations_process.php'); ?>" method="post" onsubmit="return confirm('Hapus catatan donasi ini?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id_donasi" value="<?= htmlspecialchars($row['id_donasi'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <button class="btn btn-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5">Belum ada data donasi.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include '../../includes/footer.php'; ?>
