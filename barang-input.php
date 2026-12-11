<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Barang</title>
    <link rel="stylesheet" href="input.css?v=2">
</head>
<body>

    <h2>TAMBAH BARANG</h2>
    <a href="barang.php">&lt; Kembali</a>

    <form action="barang-input-aksi.php" method="post">
        <table>
            <tr>
                <td>ID Barang</td>
                <td><input type="text" name="id_barang"></td>
            </tr>
            <tr>
                <td>Nama Barang</td>
                <td><input type="text" name="nama_barang"></td>
            </tr>
            <tr>
                <td>Harga Barang</td>
                <td><input type="text" name="harga"></td>
            </tr>
            <tr>
                <td>Stok Barang</td>
                <td><input type="text" name="stok"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan"></td>
            </tr>
        </table>
    </form>

</body>
</html>
