<?php
require_once "../koneksi.php";
require_once "../auth.php";

$id = isset($_GET["id"]) ? $_GET["id"] : "";

if ($id === "" || !ctype_digit((string)$id)) {
    header("Location: data_pelanggan.php");
    exit;
}

$query = "SELECT * FROM pelanggan WHERE id_pelanggan = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data pelanggan tidak ditemukan.");
}

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pelanggan</title>
    
</head>
<body>

    <h1>Edit Data Pelanggan</h1>

    <a href="data_pelanggan.php">
        <button type="button">Lihat Data Pelanggan</button>
    </a>

    <form action="proses_edit_pelanggan.php" method="POST">

        <input type="hidden" name="id_pelanggan"
            value="<?= htmlspecialchars($data["id_pelanggan"]); ?>">

        <label for="nama_pelanggan">Nama Pelanggan</label>
        <input type="text" id="nama_pelanggan" name="nama_pelanggan"
            value="<?= htmlspecialchars($data["nama_pelanggan"]); ?>" required>

        <label for="no_identitas">No. Identitas</label>
        <input type="text" id="no_identitas" name="no_identitas"
            value="<?= htmlspecialchars($data["no_identitas"]); ?>" required>

        <label for="no_telepon">No. Telepon</label>
        <input type="text" id="no_telepon" name="no_telepon"
            value="<?= htmlspecialchars($data["no_telepon"]); ?>"
            maxlength="13" required>

        <label for="alamat">Alamat</label>
        <textarea name="alamat" id="alamat" rows="4" required><?= htmlspecialchars($data["alamat"]); ?></textarea>

        <button type="submit">Simpan</button>

    </form>

</body>
</html>
