<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang</title>
    <link rel="stylesheet" href="input.css?v=3">
</head>
<body>

    <h2>EDIT BARANG</h2>

    <?php
    include "koneksi.php";
    $id = $_GET['id'];
    $query_mysql = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang='$id'");
    while($data = mysqli_fetch_array($query_mysql)){
    ?>
    <form action="barang-edit-aksi.php" method="post">
        <table>
            <tr>
                <td>Nama Barang</td>
                <td>
                    <input type="hidden" name="id_barang" value="<?php echo $data['id_barang']; ?>">
                    <input type="text" name="nama_barang" value="<?php echo $data['nama_barang']; ?>">
                </td>
            </tr>
            <tr>
                <td>Harga Barang</td>
                <td><input type="text" name="harga" value="<?php echo $data['harga']; ?>"></td>
            </tr>
            <tr>
                <td>Stok Barang</td>
                <td><input type="text" name="stok" value="<?php echo $data['stok']; ?>"></td>
            </tr>
            <tr>
                <td colspan="2">
                    <div class="aksi-form">
                        <a href="barang.php" class="btn-kembali">Kembali</a>
                        <input type="submit" value="Simpan">
                    </div>
                </td>
            </tr>
        </table>
    </form>
    <?php } ?>

</body>
</html>
