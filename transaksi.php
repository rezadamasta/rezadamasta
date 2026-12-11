<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Transaksi</title>
    <link rel="stylesheet" href="tabel.css?v=2">
</head>
<body>

    <h2>Tabel Transaksi</h2>
    
    <div class="button-container">
        <a href="transaksi-input.php" class="btn">+ Tambah Transaksi</a>
        <a href="dashboard.html" class="btn btn-kembali">Kembali</a>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>ID Transaksi</th>
                <th>ID Barang</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Harga Total</th>
                <th>NIP</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include 'koneksi.php';
            $data = mysqli_query($koneksi, "SELECT * FROM transaksi");
            while($tampil = mysqli_fetch_array($data)){
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($tampil['id_transaksi']); ?></td>
                    <td><?php echo htmlspecialchars($tampil['id_barang']); ?></td>
                    <td>Rp <?php echo number_format($tampil['harga'], 0, ',', '.'); ?></td>
                    <td><?php echo htmlspecialchars($tampil['jumlah']); ?></td>
                    <td>Rp <?php echo number_format($tampil['harga_total'], 0, ',', '.'); ?></td>
                    <td><?php echo htmlspecialchars($tampil['nip']); ?></td>
                    <td>
                        <a href="cetak-struk.php?id=<?php echo urlencode($tampil['id_transaksi']); ?>" target="_blank" class="btn">Cetak Struk</a>
                    </td>
                </tr>
                <?php 
            } 
            ?>
        </tbody>
    </table>

</body>
</html>
