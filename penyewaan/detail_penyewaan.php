<?php
require_once "../koneksi.php";
require_once "../auth.php";

// Mengambil ID penyewaan
$id_penyewaan = $_GET["id"];

// Mengambil data penyewaan dan pelanggan
$query = "SELECT
            penyewaan.*,
            pelanggan.nama_pelanggan
          FROM penyewaan
          JOIN pelanggan
          ON penyewaan.id_pelanggan = pelanggan.id_pelanggan
          WHERE penyewaan.id_penyewaan = ?";

$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id_penyewaan);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($hasil);

mysqli_stmt_close($stmt);

if (!$data) {
    die("Data penyewaan tidak ditemukan.");
}

// Mengambil detail kendaraan yang disewa
$query = "SELECT
            detail_penyewaan.*,
            kendaraan.nama_kendaraan,
            kendaraan.nomor_polisi
          FROM detail_penyewaan
          JOIN kendaraan
          ON detail_penyewaan.id_kendaraan = kendaraan.id_kendaraan
          WHERE detail_penyewaan.id_penyewaan = ?";

$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id_penyewaan);
mysqli_stmt_execute($stmt);

$hasil_detail = mysqli_stmt_get_result($stmt);
mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Penyewaan</title>
</head>
<body>

    <h1>Detail Penyewaan</h1>
    <a href="data_penyewaan.php">Kembali ke Data Penyewaan</a>

    <h3>Informasi Penyewaan</h3>

    <table cellpadding="8">
        <tr>
            <td>Nama Pelanggan</td>
            <td>: <?php echo htmlspecialchars($data["nama_pelanggan"]); ?></td>
        </tr>
        <tr>
            <td>Tanggal Penyewaan</td>
            <td>: <?php echo htmlspecialchars($data["tanggal_penyewaan"]); ?></td>
        </tr>
        <tr>
            <td>Tanggal Pengembalian</td>
            <td>: <?php echo htmlspecialchars($data["tanggal_pengembalian"]); ?></td>
        </tr>
        <tr>
            <td>Status Penyewaan</td>
            <td>: <?php echo htmlspecialchars($data["status_penyewaan"]); ?></td>
        </tr>
    </table>

    <h3>Daftar Kendaraan</h3>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama Kendaraan</th>
            <th>Nomor Polisi</th>
            <th>Lama Sewa</th>
            <th>Harga Per Hari</th>
            <th>Subtotal</th>
        </tr>

        <?php $no = 1; if (mysqli_num_rows($hasil_detail) > 0) {
            while ($baris = mysqli_fetch_assoc($hasil_detail)) {
        ?>
            <tr>
                <td><?php $no++; ?></td>
                <td><?php echo htmlspecialchars($baris["nama_kendaraan"]); ?></td>
                <td><?php echo htmlspecialchars($baris["nomor_polisi"]); ?></td>
                <td><?php echo $baris["lama_sewa"]; ?> hari</td>
                <td>Rp <?php echo number_format($baris["harga_per_hari"], 0, ',', '.'); ?></td>
                <td>Rp <?php echo number_format($baris["subtotal"], 0, ',', '.'); ?></td>
            </tr>
        <?php
            }
        } else {
        ?>
            <tr>
                <td colspan="6">Belum ada kendaraan yang disewa.</td>
            </tr>
        <?php } ?>

    </table>

    <h3>
        Total Biaya:
        Rp <?php echo number_format($data["total_biaya"], 0, ',', '.'); ?>
    </h3>

</body>
</html>