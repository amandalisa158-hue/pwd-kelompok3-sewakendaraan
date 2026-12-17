<?php
session_start();
require_once "../koneksi.php";
require_once "../auth.php";

$versi_server = mysqli_get_server_info($koneksi);

// JOIN menampilkan pembayaran beserta nama pelanggan.
$sql = "SELECT b.*, p.id_penyewaan, pl.nama_pelanggan
        FROM pembayaran b
        JOIN penyewaan p ON b.id_penyewaan=p.id_penyewaan
        JOIN pelanggan pl ON p.id_pelanggan=pl.id_pelanggan
        ORDER BY b.id_pembayaran DESC";

$hasil = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pembayaran</title>
</head>
<body>
    <h1>Data Pembayaran</h1>
    <a href="tambah_pembayaran.php">Tambah Pembayaran</a> |
    <a href="index.php">Dashboard</a>
    <table border="1" cellspacing="0">
        <tr>
            <th>ID Bayar</th>
            <th>ID Penyewaan</th>
            <th>Pelanggan</th>
            <th>Tanggal Bayar</th>
            <th>Metode</th>
            <th>Jumlah</th>
            <th>Status</th>
        </tr>
        <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $baris["id_pembayaran"]; ?></td>
                <td><?php echo $baris["id_penyewaan"]; ?></td>
                <td><?php echo htmlspecialchars($baris["nama_pelanggan"]); ?></td>
                <td><?php echo $baris["tanggal_bayar"]; ?></td>
                <td><?php echo htmlspecialchars($baris["metode_pembayaran"]); ?></td>
                <td><?php echo $baris["jumlah_bayar"]; ?></td>
                <td><?php echo htmlspecialchars($baris["status_pembayaran"]); ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
