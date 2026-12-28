<?php
require_once "../auth.php";
$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kendaraan</title>
</head>
<body>
    <h1>Tambah Kendaraan</h1>

    <?php if ($status === "sukses") { ?>
        <p class = "sukses"> Data kendaraan berhasil disimpan.</p>
    <?php } ?>

    <a href="data_kendaraan.php">
        <button type="button">Lihat Data Kendaraan</button>
    </a><br><br>

    <form action="proses_tambah_kendaraan.php" method="POST">
        <label for="nama_kendaraan">Nama Kendaraan</label><br>
        <input type="text" id="nama_kendaraan" name="nama_kendaraan" required><br><br>

        <label for="jenis">Jenis Kendaraan</label><br>
        <select name="jenis" id="jenis" required>
            <option value="">-- Pilih Jenis Kendaraan --</option>
            <option value="mobil">Mobil</option>
            <option value="motor">Motor</option>
        </select><br><br>

        <label for="nomor_polisi">Nomor Polisi</label><br>
        <input type="text" id="nomor_polisi" name="nomor_polisi" required><br><br>

        <label for="harga_sewa">Harga Sewa</label><br>
        <input type="number" id="harga_sewa" name="harga_sewa" required><br><br>

        <label for="status">Status</label><br>
        <select id="status" name="status" required>
            <option value="Tersedia">Tersedia</option>
            <option value="Disewa">DiSewa</option>
        </select><br><br>

        <button type="submit">Simpan</button>
    </form>
    
</body>
</html>