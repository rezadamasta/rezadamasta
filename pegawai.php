<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Pegawai</title>
    <link rel="stylesheet" href="tabel.css?v=2">
</head>
<body>

    <h2>Tabel Pegawai</h2>

    <div class="button-container">
        <a href="pegawai-input.php" class="btn">+ Tambah Pegawai</a>
        <a href="dashboard.html" class="btn btn-kembali">Kembali</a>
    </div>
    
    <table> 
        <thead>
            <tr>
                <th>Nip</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Username</th>
                <th>Password</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include 'koneksi.php';
            $data = mysqli_query($koneksi, "SELECT * FROM pegawai");
            while($tampil = mysqli_fetch_array($data)){
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($tampil['nip']); ?></td>
                    <td><?php echo htmlspecialchars($tampil['nama']); ?></td>
                    <td><?php echo htmlspecialchars($tampil['alamat']); ?></td>
                    <td><?php echo htmlspecialchars($tampil['username']); ?></td>
                    <td><?php echo htmlspecialchars($tampil['password']); ?></td>
                </tr>
                <?php 
            }
            ?>
        </tbody>
    </table>

</body>
</html>
