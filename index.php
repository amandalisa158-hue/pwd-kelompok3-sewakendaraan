<?php
require_once "auth.php";
require_once "koneksi.php";

// Menghitung jumlah kendaraan, pelanggan, dan transaksi.
$q1 = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM kendaraan");
$j_kendaraan = mysqli_fetch_assoc($q1)["jumlah"];

$q2 = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM pelanggan");
$j_pelanggan = mysqli_fetch_assoc($q2)["jumlah"];

$q3 = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM penyewaan");
$j_penyewaan = mysqli_fetch_assoc($q3)["jumlah"];
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Dashboard Rental</title></head>
<body>
    <h1>Sistem Informasi Penyewaan Kendaraan</h1>
    <p>Selamat datang, <?php echo htmlspecialchars($_SESSION["nama_lengkap"]); ?></p>

    <p>Jumlah kendaraan: <?php echo $j_kendaraan; ?></p>
    <p>Jumlah pelanggan: <?php echo $j_pelanggan; ?></p>
    <p>Jumlah penyewaan: <?php echo $j_penyewaan; ?></p>

    <ul>
        <li><a href="kendaraan/data_kendaraan.php">Data Kendaraan</a></li>
        <li><a href="pelanggan/data_pelanggan.php">Data Pelanggan</a></li>
        <li><a href="penyewaan/data_penyewaan.php">Data Penyewaan</a></li>
        <li><a href="pembayaran/data_pembayaran.php">Data Pembayaran</a></li>
        <li><a href="pembayaran/laporan.php">Laporan</a></li>
    </ul>

    <form action="logout.php" method="post"
          onsubmit="return confirm('Yakin ingin logout?')">
        <button type="submit">Logout</button>
    </form>
</body>
</html>
