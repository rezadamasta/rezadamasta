<?php
include 'koneksi.php';
$id_transaksi = $_POST['id_transaksi'];
$id_barang = $_POST['id_barang'];
$harga = $_POST['harga'];
$jumlah = $_POST['jumlah'];
$harga_total = $_POST['harga_total'];
$nip = $_POST['nip'];
mysqli_query($koneksi, "insert into transaksi values('$id_transaksi', '$id_barang','$harga', '$jumlah', '$harga_total', '$nip')");
header("location:transaksi.php?pesan=input");
?>