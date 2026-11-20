<?php
include_once '../../config/config.php';
$result = mysqli_query($conn, 'SELECT id_produk, nama_produk, harga, diskon FROM tabel_produk ORDER BY id_produk DESC');
$pageTitle = 'Data Produk';
$activePage = 'products';
$pageStyles = ['products-list.css'];
include '../../includes/header.php';
?>

<section class="table-panel">
    <div class="table-toolbar">
        <div>
            <h2 class="panel-title">Daftar produk</h2>
            <p class="panel-copy">Data produk dari database.</p>
        </div>
        <div class="action-row">
            <input class="form-control search-box" type="search" placeholder="Cari produk">
            <a class="btn btn-primary" href="<?= app_url('pages/products/add.php'); ?>">Tambah produk</a>
        </div>
    </div>

    <?php if (isset($_GET['status'])): ?>
        <p class="panel-copy" role="status">
            <?php
            $messages = [
                'added' => 'Produk berhasil ditambahkan.',
                'updated' => 'Produk berhasil diperbarui.',
                'deleted' => 'Produk berhasil dihapus.',
                'not_found' => 'Data produk tidak ditemukan.',
                'error' => 'Produk gagal diproses. Periksa kembali data yang dimasukkan.',
            ];
            echo htmlspecialchars($messages[$_GET['status']] ?? '', ENT_QUOTES, 'UTF-8');
            ?>
        </p>
    <?php endif; ?>

    <div class="table-wrap">
        <table class="table table-hover align-middle mb-0 data-table">
            <thead>
                <tr><th>Kode</th><th>Nama produk</th><th>Harga</th><th>Diskon</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id_produk'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['nama_produk'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>Rp <?= number_format((int) $row['harga'], 0, ',', '.'); ?></td>
                            <td><?= htmlspecialchars($row['diskon'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="action-row">
                                <a class="btn btn-muted" href="<?= app_url('pages/products/edit.php?id=' . urlencode($row['id_produk'])); ?>">Edit</a>
                                <form action="<?= app_url('process/products_process.php'); ?>" method="post" onsubmit="return confirm('Hapus produk ini?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id_produk" value="<?= htmlspecialchars($row['id_produk'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <button class="btn btn-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5">Belum ada data produk.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include '../../includes/footer.php'; ?>
