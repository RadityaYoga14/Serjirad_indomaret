<?php
include_once '../../config/config.php';
$kodeTransaksi = trim($_GET['kode'] ?? '');
if ($kodeTransaksi === '') {
    header('Location: ../../pages/transactions/list.php?status=not_found');
    exit;
}

$transactionStmt = mysqli_prepare($conn, "
    SELECT t.kode_transaksi, t.tanggal_transaksi, t.no_order, t.total, t.QRIS, t.tunai, t.kembalian,
           d.nama_donasi, d.harga_donasi,
           GROUP_CONCAT(DISTINCT k.nama_kasir ORDER BY k.nama_kasir SEPARATOR ', ') AS nama_kasir,
           COALESCE(SUM(td.harga_jual * td.kuantitas), 0) AS total_produk
    FROM tabel_transaksi t
    LEFT JOIN tabel_donasi d ON d.id_donasi = t.id_donasi
    LEFT JOIN tabel_detail_transaksi td ON td.kode_transaksi = t.kode_transaksi
    LEFT JOIN tabel_kasir k ON k.id_kasir = td.id_kasir
    WHERE t.kode_transaksi = ?
    GROUP BY t.kode_transaksi, t.tanggal_transaksi, t.no_order, t.total, t.QRIS, t.tunai, t.kembalian, d.nama_donasi, d.harga_donasi
");
if (!$transactionStmt) {
    header('Location: ../../pages/transactions/list.php?status=not_found');
    exit;
}
mysqli_stmt_bind_param($transactionStmt, 's', $kodeTransaksi);
mysqli_stmt_execute($transactionStmt);
$transaction = mysqli_fetch_assoc(mysqli_stmt_get_result($transactionStmt));
if (!$transaction) {
    header('Location: ../../pages/transactions/list.php?status=not_found');
    exit;
}

$itemsStmt = mysqli_prepare($conn, '
    SELECT p.nama_produk, td.harga, td.kuantitas, td.diskon, td.harga_jual, k.nama_kasir
    FROM tabel_detail_transaksi td
    LEFT JOIN tabel_produk p ON p.id_produk = td.id_produk
    LEFT JOIN tabel_kasir k ON k.id_kasir = td.id_kasir
    WHERE td.kode_transaksi = ?
    ORDER BY p.nama_produk
');
mysqli_stmt_bind_param($itemsStmt, 's', $kodeTransaksi);
mysqli_stmt_execute($itemsStmt);
$items = mysqli_stmt_get_result($itemsStmt);

$pageTitle = 'Detail Transaksi';
$activePage = 'transactions';
$pageStyles = ['transactions-detail.css'];
include '../../includes/header.php';
?>

<div class="content-stack">
    <section class="section-panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Nota <?= htmlspecialchars($transaction['kode_transaksi'], ENT_QUOTES, 'UTF-8'); ?></h2>
                <p class="panel-copy">
                    Kasir: <?= htmlspecialchars($transaction['nama_kasir'] ?: '—', ENT_QUOTES, 'UTF-8'); ?> ·
                    <?= htmlspecialchars(date('d/m/Y H:i', strtotime($transaction['tanggal_transaksi'])), ENT_QUOTES, 'UTF-8'); ?> ·
                    Order #<?= (int) $transaction['no_order']; ?>
                </p>
            </div>
            <a class="btn btn-muted" href="<?= app_url('pages/transactions/list.php'); ?>">Kembali</a>
        </div>

        <div class="metric-grid">
            <article class="metric-card">
                <div class="metric-icon">B</div>
                <div><strong>Rp <?= number_format((float) $transaction['total_produk'], 0, ',', '.'); ?></strong><span>Total barang</span></div>
            </article>
            <article class="metric-card">
                <div class="metric-icon">D</div>
                <div><strong>Rp <?= number_format((int) $transaction['harga_donasi'], 0, ',', '.'); ?></strong><span>Donasi · <?= htmlspecialchars($transaction['nama_donasi'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span></div>
            </article>
            <article class="metric-card">
                <div class="metric-icon">T</div>
                <div><strong>Rp <?= number_format((float) $transaction['total'], 0, ',', '.'); ?></strong><span>Total dibayar</span></div>
            </article>
            <article class="metric-card">
                <div class="metric-icon">P</div>
                <div><strong><?= (float) $transaction['QRIS'] > 0 ? 'QRIS' : 'Tunai'; ?></strong><span>
                    <?php if ((float) $transaction['QRIS'] > 0): ?>Rp <?= number_format((float) $transaction['QRIS'], 0, ',', '.'); ?>
                    <?php else: ?>Tunai Rp <?= number_format((int) $transaction['tunai'], 0, ',', '.'); ?> · Kembali Rp <?= number_format((int) $transaction['kembalian'], 0, ',', '.'); ?><?php endif; ?>
                </span></div>
            </article>
        </div>
    </section>

    <section class="table-panel">
        <div class="table-toolbar">
            <div>
                <h2 class="panel-title">Item pembelian</h2>
                <p class="panel-copy">Rincian produk pada transaksi ini.</p>
            </div>
        </div>
        <div class="table-wrap">
            <table class="table table-hover align-middle mb-0 data-table">
                <thead><tr><th>Produk</th><th>Harga</th><th>Diskon</th><th>Jumlah</th><th>Harga jual</th><th>Subtotal</th></tr></thead>
                <tbody>
                    <?php if ($items && mysqli_num_rows($items) > 0): ?>
                        <?php while ($item = mysqli_fetch_assoc($items)): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['nama_produk'] ?? 'Produk dihapus', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>Rp <?= number_format((int) $item['harga'], 0, ',', '.'); ?></td>
                                <td>Rp <?= number_format((int) $item['diskon'], 0, ',', '.'); ?></td>
                                <td><?= (int) $item['kuantitas']; ?></td>
                                <td>Rp <?= number_format((int) $item['harga_jual'], 0, ',', '.'); ?></td>
                                <td>Rp <?= number_format((int) $item['harga_jual'] * (int) $item['kuantitas'], 0, ',', '.'); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6">Tidak ada rincian produk untuk transaksi ini.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<?php include '../../includes/footer.php'; ?>
