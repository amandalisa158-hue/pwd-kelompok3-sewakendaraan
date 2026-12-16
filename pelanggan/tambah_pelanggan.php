<?php
require_once "../auth.php";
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
        <button type="button">Lihat Data Pelanggan</button>
    </a><br><br>

    <form action="proses_tambah_pelanggan.php" method="POST">
        <label for="nama_pelanggan">Nama Pelanggan</label>
        <input type="text" id="nama_pelanggan" name="nama_pelanggan" required>

        <label for="no_identitas">No. Identitas</label>
        <input type="text" id="no_identitas" name="no_identitas" required>

        <label for="no_telepon">No. Telepon</label>
        <input type="tel" id="no_telepon" name="no_telepon" required>

        <label for="alamat">Alamat</label>
        <textarea name="alamat" id="alamat" rows="4" required></textarea>

        <button type="submit">Simpan</button>
    </form>
    
</body>
</html>