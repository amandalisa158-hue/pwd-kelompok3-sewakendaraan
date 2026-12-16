<?php
session_start();

require_once "../koneksi.php";
require_once "../auth.php";

$sql = "SELECT * FROM pelanggan ORDER BY id_pelanggan DESC";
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
    <title>Data Pelanggan</title>
    <style>
        table, th, td {border: 1px solid black;
            border-collapse : collapse;
            padding: 10px;}
    </style>
</head>
<body>
    <h2>Selamat Datang <?= $_SESSION['nama_lengkap']?> </h2>
    <h2>Data Pelanggan</h2>

        <a href="tambah_pelanggan.php">
            <button type="button">Tambah Pelanggan</button>
        </a><br><br>

    <table>
        <tr>
            <th>Nomor</th>
            <th>Nama Pelanggan</th>
            <th>No. Identitas</th>
            <th>No. Telepon</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($baris["nama_pelanggan"]); ?></td>
            <td><?php echo htmlspecialchars($baris["no_identitas"]); ?></td>
            <td><?php echo htmlspecialchars($baris["no_telepon"]); ?></td>
            <td><?php echo htmlspecialchars($baris["alamat"]); ?></td>
            <td>
                <a href="edit_pelanggan.php?id=<?=$baris["id_pelanggan"]; ?>">
                    Edit
                </a>

                <form action="hapus_pelanggan.php" method="post" style="display:inline;"
                    onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?');">
                    <input type="hidden" name="id" value="<?=$baris["id_pelanggan"]; ?>">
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
