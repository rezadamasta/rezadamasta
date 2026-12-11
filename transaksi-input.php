<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Transaksi</title>
    <link rel="stylesheet" href="input.css?v=2">
</head>
<body>
    <form action="transaksi-input-aksi.php" method="post">
        <table>
            <tr>
                <td>ID Transaksi</td>
                <td><input type="text" name="id_transaksi" required></td>
            </tr>
            <tr>
                <td>ID Barang</td>
                <td>
                    <select name="id_barang" id="id_barang" onchange="isiHarga()" required>
                        <option value="" data-harga="0">-- Pilih Barang --</option>
                        <?php
                        $barang = mysqli_query($koneksi, "SELECT * FROM barang");
                        while ($b = mysqli_fetch_assoc($barang)) {
                            $nama_b = isset($b['nama_barang']) ? ' - ' . $b['nama_barang'] : '';
                            $harga_b = isset($b['harga']) ? $b['harga'] : 0;
                            echo "<option value='{$b['id_barang']}' data-harga='{$harga_b}'>{$b['id_barang']}{$nama_b}</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Harga</td>
                <td><input type="number" name="harga" id="harga" oninput="hitungTotal()" required></td>
            </tr>
            <tr>
                <td>Jumlah</td>
                <td><input type="number" name="jumlah" id="jumlah" oninput="hitungTotal()" required></td>
            </tr>
            <tr>
                <td>Harga Total</td>
                <td><input type="number" name="harga_total" id="harga_total" readonly required></td>
            </tr>
            <tr>
                <td>NIP</td>
                <td>
                    <select name="nip" required>
                        <option value="">-- Pilih Pegawai --</option>
                        <?php
                        $pegawai = mysqli_query($koneksi, "SELECT * FROM pegawai");
                        while ($p = mysqli_fetch_assoc($pegawai)) {
                            $nama_p = isset($p['nama_pegawai']) ? ' - ' . $p['nama_pegawai'] : (isset($p['nama']) ? ' - ' . $p['nama'] : '');
                            echo "<option value='{$p['nip']}'>{$p['nip']}{$nama_p}</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <div class="aksi-form">
                        <a href="transaksi.php" class="btn-kembali">Kembali</a>
                        <input type="submit" value="Simpan">
                    </div>
                </td>
            </tr>
        </table>
    </form>

    <script>
        function isiHarga() {
            const select = document.getElementById('id_barang');
            const harga = select.options[select.selectedIndex].getAttribute('data-harga');
            document.getElementById('harga').value = harga;
            hitungTotal();
        }

        function hitungTotal() {
            const harga = parseFloat(document.getElementById('harga').value) || 0;
            const jumlah = parseFloat(document.getElementById('jumlah').value) || 0;
            document.getElementById('harga_total').value = harga * jumlah;
        }
    </script>
</body>
</html>
