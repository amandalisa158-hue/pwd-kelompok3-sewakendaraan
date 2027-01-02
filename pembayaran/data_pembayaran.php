<?php
session_start();
require_once "../koneksi.php";
require_once "../auth.php";

// JOIN menampilkan pembayaran beserta nama pelanggan.
$sql = "SELECT b.*, p.id_penyewaan, pl.nama_pelanggan
        FROM pembayaran b
        JOIN penyewaan p ON b.id_penyewaan=p.id_penyewaan
        JOIN pelanggan pl ON p.id_pelanggan=pl.id_pelanggan
        ORDER BY b.id_pembayaran DESC";

$hasil = mysqli_query($koneksi, $sql);
$jumlah = mysqli_num_rows($hasil);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pembayaran</title>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse : collapse;
            padding : 10px;
        }
    </style>
</head>
<body>
    <h2>Data Pembayaran</h2>
    <p>Jumlah Data Pembayaran: <?php echo $jumlah; ?></p>
    <p><b>Keterangan</b>: Data pembayaran diurutkan berdasarkan ID pembayaran terbaru ke terlama.</p>
    <a href="tambah_pembayaran.php">
        <button type="button">Tambah Pembayaran</button>
    </a><br><br>
    <a href="../index.php">
        <button type="button">Kembali</button>
    </a><br><br>
    <table>
        <tr>
            <th>Nomor</th>
            <th>ID Bayar</th>
            <th>ID Penyewaan</th>
            <th>Nama Pelanggan</th>
            <th>Tanggal Bayar</th>
            <th>Metode</th>
            <th>Jumlah</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php $no = mysqli_num_rows($hasil); while ($baris = mysqli_fetch_assoc($hasil)) { ?>
            <tr>
                <td><?php echo $no--; ?></td>
                <td><?php echo htmlspecialchars($baris["id_pembayaran"]); ?></td>
                <td><?php echo htmlspecialchars($baris["id_penyewaan"]); ?></td>
                <td><?php echo htmlspecialchars($baris["nama_pelanggan"]); ?></td>
                <td><?php echo htmlspecialchars($baris["tanggal_bayar"] ?? "-"); ?></td>
                <td><?php echo htmlspecialchars($baris["metode_pembayaran"] ?? "-"); ?></td>
                <td>Rp <?php echo number_format($baris["jumlah_bayar"], 0, ',', '.'); ?></td>
                <td><?php echo htmlspecialchars($baris["status_pembayaran"]); ?></td>
                <td>
                    <a href="detail_pembayaran.php?id_pembayaran=<?= $baris['id_pembayaran']; ?>">
                        Detail
                    </a>
                    <a href="edit_pembayaran.php?id_pembayaran=<?= $baris['id_pembayaran']; ?>">
                        Edit
                    </a>
                    <form action="hapus_pembayaran.php" method="post" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                        <input type="hidden" name="id_pembayaran" value="<?= $baris['id_pembayaran']; ?>">
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
    <?php mysqli_free_result($hasil);?>
</body>
</html>