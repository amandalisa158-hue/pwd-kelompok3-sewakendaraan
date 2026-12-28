<?php
require_once "../auth.php";
require_once "../koneksi.php";

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pelanggan</title>
</head>
<body>
    <h1>Tambah Pelanggan</h1>
    
    <?php if ($status === "sukses") { ?>
        <p class = "sukses"> Data pelanggan berhasil disimpan.</p>
    <?php } ?>

    <a href="data_pelanggan.php">
        <button type="button">Kembali ke Data Pelanggan</button>
    </a><br><br>

    <form action="proses_tambah_pelanggan.php" method="POST">
        <label for="nama_pelanggan">Nama Pelanggan</label><br>
        <input type="text" id="nama_pelanggan" name="nama_pelanggan" required><br><br>

        <label for="no_identitas">No. Identitas</label><br>
        <input type="text" id="no_identitas" name="no_identitas" required><br><br>

        <label for="no_telepon">No. Telepon</label><br>
        <input type="tel" id="no_telepon" name="no_telepon" required><br><br>

        <label for="alamat">Alamat</label><br>
        <textarea name="alamat" id="alamat" rows="4" required></textarea><br><br>

        <button type="submit">Simpan</button>
    </form>
    
</body>
</html>