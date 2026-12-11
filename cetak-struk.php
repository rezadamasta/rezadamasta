<?php
date_default_timezone_set('Asia/Jakarta');
include 'koneksi.php';

$id_transaksi = isset($_GET['id']) ? mysqli_real_escape_string($koneksi, $_GET['id']) : '';

$query = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id_transaksi = '$id_transaksi'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data transaksi tidak ditemukan.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Transaksi - <?php echo htmlspecialchars($data['id_transaksi']); ?></title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 300px;
            margin: 0 auto;
            padding: 15px;
            font-size: 13px;
            color: #000;
        }
        .header, .footer {
            text-align: center;
        }
        .header h3 {
            margin: 0 0 5px 0;
            font-size: 16px;
        }
        .header p, .footer p {
            margin: 2px 0;
            font-size: 11px;
        }
        .garis {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            padding: 3px 0;
            vertical-align: top;
        }
        .kanan {
            text-align: right;
        }
        .total {
            font-weight: bold;
            font-size: 14px;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body onload="cetakStruk()">

    <div class="header">
        <h3>TOKO REZA</h3>
        <p>Jl. Sumberagung Selatan</p>
        <p>Telp: 088276542984</p>
    </div>

    <div class="garis"></div>

    <table>
        <tr>
            <td>No. Transaksi</td>
            <td class="kanan"><?php echo htmlspecialchars($data['id_transaksi']); ?></td>
        </tr>
        <tr>
            <td>Kasir (NIP)</td>
            <td class="kanan"><?php echo htmlspecialchars($data['nip']); ?></td>
        </tr>
        <tr>
            <td>Waktu Cetak</td>
            <td class="kanan" id="waktu-cetak"><?php echo date('d/m/Y H:i:s'); ?> WIB</td>
        </tr>
    </table>

    <div class="garis"></div>

    <table>
        <tr>
            <td colspan="2"><strong>ID Barang: <?php echo htmlspecialchars($data['id_barang']); ?></strong></td>
        </tr>
        <tr>
            <td><?php echo htmlspecialchars($data['jumlah']); ?> x Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?></td>
            <td class="kanan">Rp <?php echo number_format($data['harga_total'], 0, ',', '.'); ?></td>
        </tr>
    </table>

    <div class="garis"></div>

    <table>
        <tr class="total">
            <td>TOTAL BAYAR</td>
            <td class="kanan">Rp <?php echo number_format($data['harga_total'], 0, ',', '.'); ?></td>
        </tr>
    </table>

    <div class="garis"></div>

    <div class="footer">
        <p>Terima kasih atas kunjungan Anda!</p>
        <p>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.</p>
    </div>

    <br>
    <div style="text-align: center;" class="no-print">
        <button onclick="cetakStruk()" style="padding: 6px 12px; cursor: pointer;">Cetak Ulang</button>
        <a href="transaksi.php"><button type="button" style="padding: 6px 12px; cursor: pointer;">Kembali</button></a>
    </div>

    <script>
        function cetakStruk() {
            const sekarang = new Date();
            const formatter = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            });
            const hasil = formatter.format(sekarang).replace(/\./g, ':').replace(',', '');
            document.getElementById('waktu-cetak').textContent = hasil + ' WIB';
            window.print();
        }
    </script>

</body>
</html>
