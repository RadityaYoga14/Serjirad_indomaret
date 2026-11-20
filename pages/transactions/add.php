<?php
include_once '../../config/config.php';
$cashiers = mysqli_query($conn, 'SELECT id_kasir, nama_kasir FROM tabel_kasir ORDER BY nama_kasir');
$products = mysqli_query($conn, 'SELECT id_produk, nama_produk, harga, diskon FROM tabel_produk ORDER BY nama_produk');
$donations = mysqli_query($conn, 'SELECT id_donasi, nama_donasi, harga_donasi FROM tabel_donasi ORDER BY id_donasi');
$hasOptions = $cashiers && mysqli_num_rows($cashiers) > 0 && $products && mysqli_num_rows($products) > 0 && $donations && mysqli_num_rows($donations) > 0;

$pageTitle = 'Tambah Transaksi';
$activePage = 'transactions';
$pageStyles = ['transactions-add.css'];
include '../../includes/header.php';
?>

<section class="form-panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Form transaksi</h2>
            <p class="panel-copy">Pilih data kasir, produk, dan donasi dari database.</p>
        </div>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <?php
        $errors = [
            'data' => 'Data kasir, produk, donasi, atau jumlah tidak valid.',
            'pembayaran' => 'Jumlah uang tunai tidak valid.',
            'kurang' => 'Uang tunai yang diterima belum mencukupi total pembayaran.',
            'database' => 'Transaksi gagal disimpan. Silakan periksa data database lalu coba lagi.',
        ];
        $errorMessage = $errors[$_GET['error']] ?? 'Transaksi gagal diproses.';
        ?>
        <p class="panel-copy" role="alert"><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <?php if (!$hasOptions): ?>
        <p class="panel-copy" role="alert">Transaksi belum bisa dibuat. Pastikan data kasir, produk, dan donasi sudah tersedia.</p>
    <?php else: ?>
        <form action="<?= app_url('process/transactions_process.php'); ?>" method="post">
            <div class="form-grid">
                <div class="form-field">
                    <label for="id_kasir">Kasir</label>
                    <select class="form-select" id="id_kasir" name="id_kasir" required>
                        <option value="">Pilih kasir</option>
                        <?php while ($cashier = mysqli_fetch_assoc($cashiers)): ?>
                            <option value="<?= (int) $cashier['id_kasir']; ?>"><?= htmlspecialchars($cashier['nama_kasir'], ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-field">
                    <label for="id_produk">Produk</label>
                    <select class="form-select" id="id_produk" name="id_produk" required>
                        <option value="">Pilih produk</option>
                        <?php while ($product = mysqli_fetch_assoc($products)): ?>
                            <option value="<?= (int) $product['id_produk']; ?>">
                                <?= htmlspecialchars($product['nama_produk'], ENT_QUOTES, 'UTF-8'); ?> — Rp <?= number_format((int) $product['harga'], 0, ',', '.'); ?> (diskon <?= htmlspecialchars($product['diskon'], ENT_QUOTES, 'UTF-8'); ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-field">
                    <label for="kuantitas">Jumlah</label>
                    <input class="form-control" id="kuantitas" name="kuantitas" type="number" min="1" required value="1">
                </div>
                <div class="form-field">
                    <label for="id_donasi">Donasi</label>
                    <select class="form-select" id="id_donasi" name="id_donasi" required>
                        <option value="">Pilih donasi</option>
                        <?php while ($donation = mysqli_fetch_assoc($donations)): ?>
                            <option value="<?= (int) $donation['id_donasi']; ?>">
                                <?= htmlspecialchars($donation['nama_donasi'], ENT_QUOTES, 'UTF-8'); ?> — Rp <?= number_format((int) $donation['harga_donasi'], 0, ',', '.'); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-field">
                    <label for="metode_pembayaran">Metode pembayaran</label>
                    <select class="form-select" id="metode_pembayaran" name="metode_pembayaran" required>
                        <option value="tunai">Tunai</option>
                        <option value="qris">QRIS</option>
                    </select>
                </div>
                <div class="form-field">
                    <label for="tunai">Uang tunai diterima</label>
                    <input class="form-control" id="tunai" name="tunai" type="number" min="0" value="0">
                    <small class="panel-copy">Isi jumlah uang yang diterima jika memilih pembayaran tunai.</small>
                </div>
            </div>
            <div class="form-actions">
                <button class="btn btn-primary" type="submit">Simpan transaksi</button>
                <a class="btn btn-muted" href="<?= app_url('pages/transactions/list.php'); ?>">Batal</a>
            </div>
        </form>
    <?php endif; ?>
</section>

<?php include '../../includes/footer.php'; ?>
