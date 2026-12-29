<?php
require_once "../auth.php";
require_once "../koneksi.php";

// Mengambil ID penyewaan
$id = $_GET["id"];

// Mengambil data penyewaan
$query = "SELECT * FROM penyewaan WHERE id_penyewaan = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$penyewaan = mysqli_fetch_assoc($hasil);
mysqli_stmt_close($stmt);

if (!$penyewaan || $penyewaan["status_penyewaan"] != "Berjalan") {
    die("Penyewaan tidak ditemukan atau tidak dapat diedit.");
}

// Mengambil detail kendaraan yang disewa
$query = "SELECT id_kendaraan FROM detail_penyewaan
          WHERE id_penyewaan = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$kendaraan_lama = [];

while ($baris = mysqli_fetch_assoc($hasil)) {
    $kendaraan_lama[] = $baris["id_kendaraan"];
}
mysqli_stmt_close($stmt);

// Mengambil data pelanggan
$pelanggan = mysqli_query(
    $koneksi,
    "SELECT * FROM pelanggan ORDER BY nama_pelanggan ASC"
);

// Mengambil kendaraan tersedia dan kendaraan yang sedang disewa pada transaksi ini
$query = "SELECT * FROM kendaraan
          WHERE status = 'Tersedia'";

foreach ($kendaraan_lama as $id_kendaraan) {
    $query .= " OR id_kendaraan = " . (int)$id_kendaraan;
}

$query .= " ORDER BY nama_kendaraan ASC";

$kendaraan = mysqli_query($koneksi, $query);
$data_kendaraan = [];

while ($baris = mysqli_fetch_assoc($kendaraan)) {
    $data_kendaraan[] = $baris;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Penyewaan</title>
</head>
<body>

    <h1>Edit Penyewaan</h1>

    <a href="data_penyewaan.php">Kembali</a>

    <form action="proses_edit_penyewaan.php" method="POST">

        <input type="hidden" name="id_penyewaan"
               value="<?= $penyewaan['id_penyewaan']; ?>">

        <h3>Data Penyewaan</h3>

        <label>Nama Pelanggan</label><br>
        <select name="id_pelanggan" required>
            <?php while ($p = mysqli_fetch_assoc($pelanggan)) { ?>
                <option value="<?= $p['id_pelanggan']; ?>"
                    <?= $p['id_pelanggan'] == $penyewaan['id_pelanggan'] ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($p['nama_pelanggan']); ?>
                </option>
            <?php } ?>
        </select>

        <br><br>

        <label>Tanggal Penyewaan</label><br>
        <input type="date" name="tanggal_penyewaan"
               value="<?= $penyewaan['tanggal_penyewaan']; ?>" required>

        <br><br>

        <label>Tanggal Pengembalian</label><br>
        <input type="date" name="tanggal_pengembalian"
               value="<?= $penyewaan['tanggal_pengembalian']; ?>" required>

        <h3>Detail Kendaraan</h3>

        <?php for ($i = 0; $i < 3; $i++) { ?>

            <label>Kendaraan <?= $i + 1; ?></label><br>

            <select name="id_kendaraan[]">
                <option value="">-- Pilih Kendaraan --</option>

                <?php foreach ($data_kendaraan as $k) { ?>
                    <option value="<?= $k['id_kendaraan']; ?>"
                        <?= isset($kendaraan_lama[$i]) && $kendaraan_lama[$i] == $k['id_kendaraan'] ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($k['nama_kendaraan']); ?>
                        - <?= htmlspecialchars($k['nomor_polisi']); ?>
                    </option>
                <?php } ?>

            </select>

            <br><br>

        <?php } ?>

        <button type="submit">Simpan Perubahan</button>

    </form>

</body>
</html>
