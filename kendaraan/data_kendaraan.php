<?php
session_start();

require_once "../koneksi.php";
require_once "../auth.php";

$sql = "SELECT * FROM kendaraan ORDER BY id_kendaraan DESC";
$hasil = mysqli_query($koneksi, $sql);
if (!$hasil) {
    die("Query gagal: " . mysqli_error($koneksi));
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kendaraan</title>
    <style>
        table, th, td {border: 1px solid black;
            border-collapse : collapse;
            padding: 10px;}
    </style>
</head>
<body>
    <h2>Selamat Datang, <?= $_SESSION['nama_lengkap']?> </h2>
    <h2>Data Kendaraan</h2>

        <a href="tambah_kendaraan.php">
            <button type="button">Tambah Kendaraan</button>
        </a><br><br>

    <table>
        <tr>
            <th>Nomor</th>
            <th>Nama Kendaraan</th>
            <th>Jenis</th>
            <th>No. Polisi</th>
            <th>Harga Sewa</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($baris["nama_kendaraan"]); ?></td>
            <td><?php echo htmlspecialchars($baris["jenis"]); ?></td>
            <td><?php echo htmlspecialchars($baris["nomor_polisi"]); ?></td>
            <td><?php echo number_format($baris["harga_sewa"], 0, ',', '.'); ?></td>
            <td><?php echo htmlspecialchars($baris["status"]); ?></td>
            <td>
                <a href="edit_kendaraan.php?id=<?=$baris["id_kendaraan"]; ?>">
                    Edit
                </a>

                <form action="hapus_kendaraan.php" method="post" style="display:inline;"
                    onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?');">
                    <input type="hidden" name="id" value="<?=$baris["id_kendaraan"]; ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>    
    <?php } ?>
    </table>
    <?php mysqli_free_result($hasil); ?> <br>

    <form action="../logout.php" method="POST" style="display:inline;"
    onsubmit="return confirm('Yakin ingin logout');">
        <button type=submit>Logout</button>
    </form>

</body>
</html>
