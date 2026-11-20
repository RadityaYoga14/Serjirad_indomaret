<?php
include_once '../../config/config.php';
$result = mysqli_query($conn, "
    SELECT t.kode_transaksi, t.tanggal_transaksi, t.total, d.harga_donasi,
           GROUP_CONCAT(DISTINCT k.nama_kasir ORDER BY k.nama_kasir SEPARATOR ', ') AS nama_kasir
    FROM tabel_transaksi t
    LEFT JOIN tabel_donasi d ON d.id_donasi = t.id_donasi
    LEFT JOIN tabel_detail_transaksi td ON td.kode_transaksi = t.kode_transaksi
    LEFT JOIN tabel_kasir k ON k.id_kasir = td.id_kasir
    GROUP BY t.kode_transaksi, t.tanggal_transaksi, t.total, d.harga_donasi
    ORDER BY t.tanggal_transaksi DESC
");
$pageTitle = 'Data Transaksi';
$activePage = 'transactions';
$pageStyles = ['transactions-list.css'];
include '../../includes/header.php';
?>

<section class="table-panel">
    <div class="table-toolbar">
        <div>
            <h2 class="panel-title">Daftar transaksi</h2>
            <p class="panel-copy">Riwayat transaksi dari database.</p>
        </div>
        <div class="action-row">
            <input class="form-control search-box" type="search" placeholder="Cari transaksi">
            <a class="btn btn-primary" href="<?= app_url('pages/transactions/add.php'); ?>">Buat transaksi</a>
        </div>
    </div>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'created'): ?>
        <p class="panel-copy" role="status">Transaksi berhasil disimpan.</p>
    <?php endif; ?>

    <div class="table-wrap">
        <table class="table table-hover align-middle mb-0 data-table">
            <thead>
                <tr><th>No. nota</th><th>Kasir</th><th>Total</th><th>Donasi</th><th>Tanggal</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['kode_transaksi'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($row['nama_kasir'] ?: '—', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>Rp <?= number_format((float) $row['total'], 0, ',', '.'); ?></td>
                            <td>Rp <?= number_format((int) $row['harga_donasi'], 0, ',', '.'); ?></td>
                            <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($row['tanggal_transaksi'])), ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="action-row">
                                <a class="btn btn-muted" href="<?= app_url('pages/transactions/transaction_details.php?kode=' . urlencode($row['kode_transaksi'])); ?>">Detail</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6">Belum ada data transaksi.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include '../../includes/footer.php'; ?>
