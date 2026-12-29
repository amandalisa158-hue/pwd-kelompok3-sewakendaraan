<?php
require_once "../auth.php";
require_once "../koneksi.php";

// Mengambil data penyewaan dan nama pelanggan.
$sql = "SELECT 
            p.*,
            pl.nama_pelanggan,
            (SELECT COUNT(*) 
             FROM detail_penyewaan d 
             WHERE d.id_penyewaan = p.id_penyewaan) AS jumlah_kendaraan
        FROM penyewaan p
        LEFT JOIN pelanggan pl 
            ON p.id_pelanggan = pl.id_pelanggan
        ORDER BY p.id_penyewaan DESC";

$hasil = mysqli_query($koneksi, $sql);
if (!$hasil) {
    die("Query gagal: " . mysqli_error($koneksi));
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penyewaan</title>
</head>
<body>
    <h1>Data Penyewaan</h1>
    <?php if (isset($_GET["status"]) && $_GET["status"] === "pengembalian") { ?>
        <p>Kendaraan berhasil dikembalikan.</p>
    <?php } ?>

    <a href="tambah_penyewaan.php">
        <button type="button">Tambah Penyewaan</button>
    </a>
    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama Pelanggan</th>
            <th>Tanggal Penyewaan</th>
            <th>Tanggal Pengembalian</th>
            <th>Jumlah Kendaraan</th>
            <th>Total Biaya</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($baris["nama_pelanggan"]); ?></td>
            <td><?php echo htmlspecialchars($baris["tanggal_penyewaan"]); ?></td>
            <td><?php echo htmlspecialchars($baris["tanggal_pengembalian"]); ?></td>
            <td><?php echo $baris["jumlah_kendaraan"]; ?></td>
            <td>Rp <?php echo number_format($baris["total_biaya"], 0, ',', '.'); ?></td>
            <td><?php echo htmlspecialchars($baris["status_penyewaan"]); ?></td>
            <td>
                <a href="detail_penyewaan.php?id=<?= $baris["id_penyewaan"]; ?>">
                    Detail
                </a>
                <a href="edit_penyewaan.php?id=<?= $baris["id_penyewaan"]; ?>">
                    Edit
                </a>

                <form action="hapus_penyewaan.php" method="POST" style="display:inline;"
                    onsubmit="return confirm('Yakin ingin menghapus penyewaan ini?');">
                    <input type="hidden" name="id_penyewaan" value="<?= $baris["id_penyewaan"]; ?>">
                    <button type="submit">Hapus</button>
                </form>

                <?php if ($baris["status_penyewaan"] === "Berjalan") { ?>
                <form action="proses_pengembalian.php" method="POST" style="display:inline;"
                    onsubmit="return confirm('Yakin ingin menyelesaikan penyewaan ini?');">
                    <input type="hidden" name="id_penyewaan" value="<?= $baris["id_penyewaan"]; ?>">
                    <button type="submit">Kembalikan</button>
                </form>
                <?php } ?>
            </td>
        </tr>
    <?php } ?>
    </table>
    <?php mysqli_free_result($hasil); ?> <br>


</body>
</html>
