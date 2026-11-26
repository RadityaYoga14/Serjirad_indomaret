<?php
include_once '../../config/config.php';
$result = mysqli_query($conn, 'SELECT id_kasir, nama_kasir, no_telp, alamat FROM tabel_kasir ORDER BY id_kasir DESC');
$pageTitle = 'Data Kasir';
$activePage = 'cashiers';
$pageStyles = ['cashiers-list.css'];
include '../../includes/header.php';
?>

<section class="table-panel">
    <div class="table-toolbar">
        <div>
            <h2 class="panel-title">Daftar kasir</h2>
            <p class="panel-copy">Data kasir dari database.</p>
        </div>
        <div class="action-row">
            <input class="form-control search-box" type="search" placeholder="Cari kasir">
            <a class="btn btn-primary" href="<?= app_url('pages/cashiers/add.php'); ?>">Tambah kasir</a>
        </div>
    </div>

    <?php if (isset($_GET['status'])): ?>
        <?php
        $messages = [
            'added' => 'Data kasir berhasil ditambahkan.',
            'updated' => 'Data kasir berhasil diperbarui.',
            'deleted' => 'Data kasir berhasil dihapus.',
            'not_found' => 'Data kasir tidak ditemukan.',
            'invalid' => 'Mohon isi semua data sesuai batas karakter.',
            'in_use' => 'Kasir tidak dapat dihapus karena sudah tercatat pada transaksi.',
            'error' => 'Data kasir gagal diproses. Silakan coba lagi.',
        ];
        $message = $messages[$_GET['status']] ?? '';
        ?>
        <?php if ($message !== ''): ?>
            <p class="panel-copy" role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
    <?php endif; ?>

    <div class="table-wrap">
        <table class="table table-hover align-middle mb-0 data-table">
            <thead>
                <tr><th>ID</th><th>Nama</th><th>No. HP</th><th>Alamat</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <th scope="row"><?= (int) $row['id_kasir']; ?></th>
                            <td><?= htmlspecialchars($row['nama_kasir'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['no_telp'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['alamat'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><span class="badge badge-green">Aktif</span></td>
                            <td class="action-row">
                                <a class="btn btn-muted" href="<?= app_url('pages/cashiers/edit.php?id=' . (int) $row['id_kasir']); ?>">Edit</a>
                                <form action="<?= app_url('process/cashiers_process.php'); ?>" method="post" onsubmit="return confirm('Hapus data kasir ini?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id_kasir" value="<?= (int) $row['id_kasir']; ?>">
                                    <button class="btn btn-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6">Belum ada data kasir.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include '../../includes/footer.php'; ?>
