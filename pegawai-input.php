<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Pegawai</title>
    <link rel="stylesheet" href="input.css?v=2">
</head>
<body>

    <h2>TAMBAH PEGAWAI</h2>
    <a href="pegawai.php">&lt; Kembali</a>

    <form action="pegawai-input-aksi.php" method="post">
        <table>
            <tr>
                <td>NIP</td>
                <td><input type="text" name="nip"></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama"></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type="text" name="alamat"></td>
            </tr>
            <tr>
                <td>Username</td>
                <td><input type="text" name="username"></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="password" name="password"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan"></td>
            </tr>
        </table>
    </form>

</body>
</html>
