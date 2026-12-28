<?php
require_once "../auth.php";
require_once "../koneksi.php";

$id = isset($_GET["id"]) ? $_GET["id"] : "";

if ($id === "" || !ctype_digit($id)) {
    header("Location: data_kendaraan.php");
    exit;
}

$query = "SELECT * FROM kendaraan WHERE id_kendaraan = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$data) {
    mysqli_close($koneksi);
    die("Data kendaraan tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kendaraan</title>
</head>
<body>
    <h2>Edit Data Kendaraan</h2>

    <form action="proses_edit_kendaraan.php" method="POST">
        <input type="hidden" name="id_kendaraan"
            value="<?= $data['id_kendaraan']; ?>">

        <label for="nama_kendaraan">Nama Kendaraan:</label><br>
        <input type="text" id="nama_kendaraan" name="nama_kendaraan"
            value="<?= htmlspecialchars($data['nama_kendaraan']); ?>" required>
        <br><br>

        <label for="jenis">Jenis Kendaraan:</label><br>
        <select id="jenis" name="jenis" required>
            <option value="Motor" <?= $data['jenis'] === 'Motor' ? 'selected' : ''; ?>>Motor</option>
            <option value="Mobil" <?= $data['jenis'] === 'Mobil' ? 'selected' : ''; ?>>Mobil</option>
        </select>
        <br><br>

        <label for="nomor_polisi">Nomor Polisi:</label><br>
        <input type="text" id="nomor_polisi" name="nomor_polisi"
            value="<?= htmlspecialchars($data['nomor_polisi']); ?>" required>
        <br><br>

        <label for="harga_sewa">Harga Sewa:</label><br>
        <input type="number" id="harga_sewa" name="harga_sewa"
            value="<?= htmlspecialchars($data['harga_sewa']); ?>" min="1" required>
        <br><br>

        <label for="status">Status:</label><br>
        <select id="status" name="status" required>
            <option value="Tersedia" <?= $data['status'] === 'Tersedia' ? 'selected' : ''; ?>>Tersedia</option>
            <option value="Disewa" <?= $data['status'] === 'Disewa' ? 'selected' : ''; ?>>Disewa</option>
        </select>
        <br><br>

        <button type="submit">Simpan Perubahan</button>
    </form>

    <br>
    <a href="data_kendaraan.php">Kembali</a>
</body>
</html>