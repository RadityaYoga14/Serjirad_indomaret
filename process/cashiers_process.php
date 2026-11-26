<?php
include '../config/config.php';

function redirect_cashiers($status)
{
    header('Location: ../pages/cashiers/list.php?status=' . urlencode($status));
    exit;
}

function cashier_field_length($value)
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_cashiers('error');
}

$action = $_POST['action'] ?? '';

if ($action === 'add' || $action === 'update') {
    $namaKasir = trim($_POST['nama_kasir'] ?? '');
    $noTelp = trim($_POST['no_telp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    if ($namaKasir === '' || $noTelp === '' || $alamat === '' || cashier_field_length($namaKasir) > 10 || cashier_field_length($noTelp) > 15 || cashier_field_length($alamat) > 50) {
        redirect_cashiers('invalid');
    }

    if ($action === 'add') {
        $stmt = mysqli_prepare($conn, 'INSERT INTO tabel_kasir (nama_kasir, no_telp, alamat) VALUES (?, ?, ?)');
        if (!$stmt) {
            redirect_cashiers('error');
        }
        mysqli_stmt_bind_param($stmt, 'sss', $namaKasir, $noTelp, $alamat);
    } else {
        $idKasir = filter_input(INPUT_POST, 'id_kasir', FILTER_VALIDATE_INT);
        if (!$idKasir || $idKasir < 1) {
            redirect_cashiers('not_found');
        }
        $stmt = mysqli_prepare($conn, 'UPDATE tabel_kasir SET nama_kasir = ?, no_telp = ?, alamat = ? WHERE id_kasir = ?');
        if (!$stmt) {
            redirect_cashiers('error');
        }
        mysqli_stmt_bind_param($stmt, 'sssi', $namaKasir, $noTelp, $alamat, $idKasir);
    }

    if (!mysqli_stmt_execute($stmt)) {
        redirect_cashiers('error');
    }
    redirect_cashiers($action === 'add' ? 'added' : 'updated');
}

if ($action === 'delete') {
    $idKasir = filter_input(INPUT_POST, 'id_kasir', FILTER_VALIDATE_INT);
    if (!$idKasir || $idKasir < 1) {
        redirect_cashiers('not_found');
    }

    $stmt = mysqli_prepare($conn, 'DELETE FROM tabel_kasir WHERE id_kasir = ?');
    if (!$stmt) {
        redirect_cashiers('error');
    }
    mysqli_stmt_bind_param($stmt, 'i', $idKasir);
    if (!mysqli_stmt_execute($stmt)) {
        redirect_cashiers(mysqli_stmt_errno($stmt) === 1451 ? 'in_use' : 'error');
    }
    redirect_cashiers(mysqli_stmt_affected_rows($stmt) > 0 ? 'deleted' : 'not_found');
}

redirect_cashiers('error');
