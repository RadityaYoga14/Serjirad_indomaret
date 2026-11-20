<?php
include '../config/config.php';

function redirect_donations($status)
{
    header('Location: ../pages/donations/list.php?status=' . urlencode($status));
    exit;
}

$action = $_POST['action'] ?? '';
$idDonasi = filter_input(INPUT_POST, 'id_donasi', FILTER_VALIDATE_INT);

if (!$idDonasi || $idDonasi < 1) {
    redirect_donations('error');
}

if ($action === 'add' || $action === 'update') {
    $namaDonasi = trim($_POST['nama_donasi'] ?? '');
    $hargaDonasi = filter_input(INPUT_POST, 'harga_donasi', FILTER_VALIDATE_INT);

    if ($namaDonasi === '' || mb_strlen($namaDonasi) > 20 || $hargaDonasi === false || $hargaDonasi < 0) {
        redirect_donations('error');
    }

    if ($action === 'add') {
        $stmt = mysqli_prepare($conn, 'INSERT INTO tabel_donasi (id_donasi, nama_donasi, harga_donasi) VALUES (?, ?, ?)');
        if (!$stmt) {
            redirect_donations('error');
        }
        mysqli_stmt_bind_param($stmt, 'isi', $idDonasi, $namaDonasi, $hargaDonasi);
    } else {
        $stmt = mysqli_prepare($conn, 'UPDATE tabel_donasi SET nama_donasi = ?, harga_donasi = ? WHERE id_donasi = ?');
        if (!$stmt) {
            redirect_donations('error');
        }
        mysqli_stmt_bind_param($stmt, 'sii', $namaDonasi, $hargaDonasi, $idDonasi);
    }

    if (!mysqli_stmt_execute($stmt)) {
        redirect_donations('error');
    }

    redirect_donations($action === 'add' ? 'added' : 'updated');
}

if ($action === 'delete') {
    $stmt = mysqli_prepare($conn, 'DELETE FROM tabel_donasi WHERE id_donasi = ?');
    if (!$stmt) {
        redirect_donations('error');
    }
    mysqli_stmt_bind_param($stmt, 'i', $idDonasi);
    if (!mysqli_stmt_execute($stmt)) {
        redirect_donations('error');
    }
    redirect_donations(mysqli_stmt_affected_rows($stmt) > 0 ? 'deleted' : 'not_found');
}

redirect_donations('error');
