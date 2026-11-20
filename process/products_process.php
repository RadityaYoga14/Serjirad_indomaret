<?php
include '../config/config.php';

function redirect_products($status)
{
    header('Location: ../pages/products/list.php?status=' . urlencode($status));
    exit;
}

$action = $_POST['action'] ?? '';
$idProduk = filter_input(INPUT_POST, 'id_produk', FILTER_VALIDATE_INT);

if (!$idProduk || $idProduk < 1) {
    redirect_products('error');
}

if ($action === 'add' || $action === 'update') {
    $namaProduk = trim($_POST['nama_produk'] ?? '');
    $harga = filter_input(INPUT_POST, 'harga', FILTER_VALIDATE_INT);
    $diskon = trim($_POST['diskon'] ?? '');

    if ($namaProduk === '' || mb_strlen($namaProduk) > 30 || $harga === false || $harga < 0 || mb_strlen($diskon) > 10) {
        redirect_products('error');
    }

    if ($action === 'add') {
        $stmt = mysqli_prepare($conn, 'INSERT INTO tabel_produk (id_produk, nama_produk, harga, diskon) VALUES (?, ?, ?, ?)');
        if (!$stmt) {
            redirect_products('error');
        }
        mysqli_stmt_bind_param($stmt, 'isis', $idProduk, $namaProduk, $harga, $diskon);
    } else {
        $stmt = mysqli_prepare($conn, 'UPDATE tabel_produk SET nama_produk = ?, harga = ?, diskon = ? WHERE id_produk = ?');
        if (!$stmt) {
            redirect_products('error');
        }
        mysqli_stmt_bind_param($stmt, 'sisi', $namaProduk, $harga, $diskon, $idProduk);
    }

    if (!mysqli_stmt_execute($stmt)) {
        redirect_products('error');
    }

    redirect_products($action === 'add' ? 'added' : 'updated');
}

if ($action === 'delete') {
    $stmt = mysqli_prepare($conn, 'DELETE FROM tabel_produk WHERE id_produk = ?');
    if (!$stmt) {
        redirect_products('error');
    }
    mysqli_stmt_bind_param($stmt, 'i', $idProduk);
    if (!mysqli_stmt_execute($stmt)) {
        redirect_products('error');
    }
    redirect_products(mysqli_stmt_affected_rows($stmt) > 0 ? 'deleted' : 'not_found');
}

redirect_products('error');
