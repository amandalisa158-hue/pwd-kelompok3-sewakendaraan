<?php
require_once "../auth.php";
require_once "../koneksi.php";
$status = isset($_GET["status"]) ? $_GET["status"] : "";

$query_pelanggan = "SELECT * FROM pelanggan ORDER BY nama_pelanggan ASC";
$pelanggan = mysqli_query($koneksi, $query_pelanggan);

$query_kendaraan = "SELECT * FROM kendaraan
                    WHERE status = 'Tersedia'
                    ORDER BY nama_kendaraan ASC";
$kendaraan = mysqli_query($koneksi, $query_kendaraan);

$data_kendaraan = [];
while ($baris = mysqli_fetch_assoc($kendaraan)) {
    $data_kendaraan[] = $baris;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penyewaan</title>
</head>
<body>

    <h1>Tambah Penyewaan</h1>

    <?php if ($status === "sukses") { ?>
        <p class = "sukses"> Data penyewaan berhasil disimpan.</p>
    <?php } ?>

    <a href="data_penyewaan.php">
        <button type="button">Kembali ke Data Penyewaan</button>
    </a><br><br>

    <h3>Data Penyewaan</h3>
    <form action="proses_tambah_penyewaan.php" method="POST">
        <label>Nama Pelanggan</label><br>
        <select name="id_pelanggan" required>
            <option value="">-- Pilih Pelanggan --</option>
            <?php while ($p = mysqli_fetch_assoc($pelanggan)) { ?>
                <option value="<?= $p['id_pelanggan']; ?>">
                    <?= htmlspecialchars($p['nama_pelanggan']); ?>
                </option>
            <?php } ?>
        </select> <br><br>

        <label>Tanggal Penyewaan</label><br>
        <input type="date" name="tanggal_penyewaan" required><br><br>

        <label>Tanggal Pengembalian</label><br>
        <input type="date" name="tanggal_pengembalian" required>

        <h3>Detail Kendaraan</h3>
        <?php for ($i = 1; $i <= 3; $i++) { ?>

            <label>Kendaraan <?= $i; ?></label><br>
            <select name="id_kendaraan[]">
                <option value="">-- Pilih Kendaraan --</option>
                <?php foreach ($data_kendaraan as $k) { ?>
                    <option value="<?= $k['id_kendaraan']; ?>">
                        <?php echo htmlspecialchars($k['nama_kendaraan']); ?>
                        <?php echo htmlspecialchars($k['nomor_polisi']); ?>
                    </option>
                <?php } ?>
            </select>

            <br><br>

        <?php } ?>
        <button type="submit">Simpan Penyewaan</button>

    </form>

</body>
</html>
