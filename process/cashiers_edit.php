<?php

include '../config/config.php';
echo $id_kasir   = $_POST["id_kasir"];
echo $nama_kasir = $_POST["nama_kasir"];
echo $no_telp    = $_POST["no_telp"];
echo $alamat     = $_POST["alamat"];

$hasil = mysqli_query($conn, "UPDATE tabel_kasir SET nama_kasir = '$nama_kasir', no_telp = '$no_telp', alamat =  '$alamat' WHERE id_kasir = '$id_kasir'");
var_dump($hasil);
if(!$hasil){
    echo "<script>alert('Gagal menambahkan data kasir: " . mysqli_error($conn) . "');</script>";
} else {
    echo "<script>alert('Data kasir berhasil ditambahkan.'); window.location.href='../pages/cashiers/list.php'; </script>";
}

