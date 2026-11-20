<?php
include '../config/config.php';

function redirect_transaction_form($error)
{
    header('Location: ../pages/transactions/add.php?error=' . urlencode($error));
    exit;
}

function get_transaction_discount($rawDiscount, $price)
{
    $rawDiscount = trim((string) $rawDiscount);
    $isPercent = substr($rawDiscount, -1) === '%';
    $amount = (int) preg_replace('/[^0-9]/', '', $rawDiscount);
    $amount = max(0, $amount);

    if ($isPercent) {
        $amount = min(100, $amount);
        $discountValue = (int) round($price * $amount / 100);
    } else {
        $discountValue = min($price, $amount);
    }

    return [$discountValue, max(0, $price - $discountValue)];
}

$idKasir = filter_input(INPUT_POST, 'id_kasir', FILTER_VALIDATE_INT);
$idProduk = filter_input(INPUT_POST, 'id_produk', FILTER_VALIDATE_INT);
$idDonasi = filter_input(INPUT_POST, 'id_donasi', FILTER_VALIDATE_INT);
$kuantitas = filter_input(INPUT_POST, 'kuantitas', FILTER_VALIDATE_INT);
$metodePembayaran = $_POST['metode_pembayaran'] ?? '';
$tunaiDiterima = filter_input(INPUT_POST, 'tunai', FILTER_VALIDATE_INT);

if (!$idKasir || !$idProduk || !$idDonasi || !$kuantitas || $kuantitas < 1 || !in_array($metodePembayaran, ['tunai', 'qris'], true)) {
    redirect_transaction_form('data');
}
if ($metodePembayaran === 'tunai' && ($tunaiDiterima === false || $tunaiDiterima < 0)) {
    redirect_transaction_form('pembayaran');
}

mysqli_begin_transaction($conn);

$productStmt = mysqli_prepare($conn, 'SELECT nama_produk, harga, diskon FROM tabel_produk WHERE id_produk = ? FOR UPDATE');
$cashierStmt = mysqli_prepare($conn, 'SELECT id_kasir FROM tabel_kasir WHERE id_kasir = ?');
$donationStmt = mysqli_prepare($conn, 'SELECT harga_donasi FROM tabel_donasi WHERE id_donasi = ?');
if (!$productStmt || !$cashierStmt || !$donationStmt) {
    mysqli_rollback($conn);
    redirect_transaction_form('database');
}

mysqli_stmt_bind_param($productStmt, 'i', $idProduk);
mysqli_stmt_execute($productStmt);
$productResult = mysqli_stmt_get_result($productStmt);
$product = mysqli_fetch_assoc($productResult);

mysqli_stmt_bind_param($cashierStmt, 'i', $idKasir);
mysqli_stmt_execute($cashierStmt);
$cashierExists = mysqli_stmt_get_result($cashierStmt);

mysqli_stmt_bind_param($donationStmt, 'i', $idDonasi);
mysqli_stmt_execute($donationStmt);
$donation = mysqli_fetch_assoc(mysqli_stmt_get_result($donationStmt));

if (!$product || !mysqli_num_rows($cashierExists) || !$donation) {
    mysqli_rollback($conn);
    redirect_transaction_form('data');
}

$harga = (int) $product['harga'];
[$diskon, $hargaJual] = get_transaction_discount($product['diskon'], $harga);
$totalProduk = $hargaJual * $kuantitas;
$nilaiDonasi = (int) $donation['harga_donasi'];
$total = $totalProduk + $nilaiDonasi;

if ($metodePembayaran === 'tunai') {
    if ($tunaiDiterima < $total) {
        mysqli_rollback($conn);
        redirect_transaction_form('kurang');
    }
    $qris = 0;
    $tunai = $tunaiDiterima;
    $kembalian = $tunaiDiterima - $total;
} else {
    $qris = $total;
    $tunai = 0;
    $kembalian = 0;
}

$orderResult = mysqli_query($conn, 'SELECT COALESCE(MAX(no_order), 0) + 1 AS no_order FROM tabel_transaksi');
$orderRow = $orderResult ? mysqli_fetch_assoc($orderResult) : null;
if (!$orderRow) {
    mysqli_rollback($conn);
    redirect_transaction_form('database');
}
$noOrder = (int) $orderRow['no_order'];
$kodeTransaksi = 'TRX-' . date('Ymd') . '-' . str_pad((string) $noOrder, 4, '0', STR_PAD_LEFT) . '-' . strtoupper(bin2hex(random_bytes(2)));
$tanggalTransaksi = date('Y-m-d H:i:s');

$transactionStmt = mysqli_prepare($conn, 'INSERT INTO tabel_transaksi (kode_transaksi, tanggal_transaksi, no_order, total, QRIS, tunai, kembalian, id_donasi) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
$detailStmt = mysqli_prepare($conn, 'INSERT INTO tabel_detail_transaksi (kode_transaksi, id_produk, id_kasir, harga, kuantitas, diskon, harga_jual) VALUES (?, ?, ?, ?, ?, ?, ?)');
if (!$transactionStmt || !$detailStmt) {
    mysqli_rollback($conn);
    redirect_transaction_form('database');
}

mysqli_stmt_bind_param($transactionStmt, 'ssidiiii', $kodeTransaksi, $tanggalTransaksi, $noOrder, $total, $qris, $tunai, $kembalian, $idDonasi);
mysqli_stmt_bind_param($detailStmt, 'siiiiii', $kodeTransaksi, $idProduk, $idKasir, $harga, $kuantitas, $diskon, $hargaJual);

if (!mysqli_stmt_execute($transactionStmt) || !mysqli_stmt_execute($detailStmt)) {
    mysqli_rollback($conn);
    redirect_transaction_form('database');
}

mysqli_commit($conn);
header('Location: ../pages/transactions/transaction_details.php?kode=' . urlencode($kodeTransaksi));
exit;
