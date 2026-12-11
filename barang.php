<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Barang</title>
    <link rel="stylesheet" href="tabel.css">
</head>
<body>
    <h2>TABEL BARANG</h2>
    <br>
    <table border="1">
        <tr>
            <th>Id Barang</th>
            <th>Nama Barang</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php
        include "koneksi.php";
        
        $data = mysqli_query($koneksi, "SELECT * FROM barang");
        
        while ($tampil = mysqli_fetch_array($data)) {
        ?>
        <tr>
            <td><?php echo $tampil['id_barang']; ?></td>
            <td><?php echo $tampil['nama_barang']; ?></td>
            <td><?php echo $tampil['harga']; ?></td>
            <td><?php echo $tampil['stok']; ?></td>

            <td><a href="barang-edit.php?id=<?php echo $tampil['id_barang']; ?>">Edit</a></td>
        </tr>
        <?php
        }
        ?>
    </table>
    
    <div class="button-container">
        <a href="barang-input.php" class="btn btn-tambah">+ Tambah Barang</a>
        <a href="dashboard.html" class="btn btn-kembali">Kembali</a>
        <a href="transaksi.php" class="btn btn-transaksi">Transaksi</a>
    </div>
</body>
</html>