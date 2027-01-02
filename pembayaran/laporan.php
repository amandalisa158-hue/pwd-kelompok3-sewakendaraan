<?php
session_start();
require_once "../koneksi.php";
require_once "../auth.php";

$sql = "SELECT pl.nama_pelanggan,
            p.tanggal_penyewaan,
            p.tanggal_pengembalian,
            p.total_biaya
        FROM penyewaan p
        JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
        ORDER BY p.id_penyewaan DESC";

$hasil = mysqli_query($koneksi, $sql);
$jumlah = mysqli_num_rows($hasil);
$q_pendapatan = mysqli_query($koneksi, "SELECT SUM(jumlah_bayar) AS pendapatan FROM pembayaran WHERE status_pembayaran = 'Lunas'");
$pendapatan = mysqli_fetch_assoc($q_pendapatan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penyewaan</title>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse : collapse;
            padding : 10px;
        }
    </style>
</head>
<body>
    <h1>Laporan Penyewaan</h1>
    <p>Total pendapatan masuk: Rp <?php echo number_format($pendapatan["pendapatan"], 0, ',', '.'); ?></p>
    <p><b>Keterangan</b>: Pendapatan dari pembayaran berstatus "Lunas"</p>
    <a href="../index.php">
        <button type="button">Kembali</button>
    </a><br><br>
    <table>
        <tr>
            <th>Nomor</th>
            <th>Nama Pelanggan</th>
            <th>Tanggal Penyewaan</th>
            <th>Tanggal Pengembalian</th>
            <th>Total biaya</th>
        </tr>
        <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($baris["nama_pelanggan"]); ?></td>
                <td><?php echo htmlspecialchars($baris["tanggal_penyewaan"]); ?></td>
                <td><?php echo htmlspecialchars($baris["tanggal_pengembalian"]); ?></td>
                <td>Rp <?php echo number_format($baris["total_biaya"], 0, ',', '.'); ?></td>
            </tr>
        <?php } ?>
    </table>
    <?php mysqli_free_result($hasil);?>
</body>
</html>