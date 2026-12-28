<?php
require_once "../auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: tambah_pelanggan.php");
    exit;
}

// Mengambil data dari form
$nama_pelanggan = isset($_POST["nama_pelanggan"]) ? trim($_POST["nama_pelanggan"]) : "";
$no_identitas   = isset($_POST["no_identitas"]) ? trim($_POST["no_identitas"]) : "";
$no_telepon     = isset($_POST["no_telepon"]) ? trim($_POST["no_telepon"]) : "";
$alamat         = isset($_POST["alamat"]) ? trim($_POST["alamat"]) : "";

$errors = array();

// Validasi nama pelanggan
if (empty($nama_pelanggan)) {
    $errors[] = "Nama pelanggan tidak boleh kosong.";
}
// Validasi nomor identitas
if (empty($no_identitas)) {
    $errors[] = "Nomor identitas tidak boleh kosong.";
}
// Validasi nomor telepon
if (empty($no_telepon)) {
    $errors[] = "Nomor telepon tidak boleh kosong.";
} elseif (!ctype_digit($no_telepon)) {
    $errors[] = "Nomor telepon hanya boleh berisi angka.";
} elseif (strlen($no_telepon) < 10 || strlen($no_telepon) > 13) {
    $errors[] = "Nomor telepon harus terdiri dari 10 sampai 13 digit.";
}
// Validasi alamat
if (empty($alamat)) {
    $errors[] = "Alamat tidak boleh kosong.";
}

$berhasil = false;
$pesan_db = "";

// Proses menyimpan data jika tidak ada kesalahan
if (empty($errors)) {
    require_once "../koneksi.php";

    $sql = "INSERT INTO pelanggan
            (nama_pelanggan, no_identitas, no_telepon, alamat)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param(
            $stmt,
            "ssss",
            $nama_pelanggan,
            $no_identitas,
            $no_telepon,
            $alamat
        );

        if (mysqli_stmt_execute($stmt)) {
            $berhasil = true;
        } else {
            $pesan_db = mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    } else {
        $pesan_db = mysqli_error($koneksi);
    }

    mysqli_close($koneksi);

    if ($berhasil) {
        header("Location: tambah_pelanggan.php?status=sukses");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Penyimpanan Pelanggan</title>
</head>
<body>
    <?php if (!empty($errors)) { ?>
        <h1>Data Tidak Valid</h1>
        <p class="gagal">Data belum dapat disimpan. Perbaiki kesalahan:</p>
        <ul>
            <?php foreach ($errors as $pesan) { ?>
                <li><?php echo htmlspecialchars($pesan); ?></li>
            <?php } ?>
        </ul>
    <?php } else { ?>
        <h1>Data Gagal Disimpan</h1>
        <p class="gagal">Terjadi kesalahan saat menyimpan data ke database.</p>
        <p>Pesan dari MySQL:<?php echo htmlspecialchars($pesan_db); ?></p>
    <?php } ?>

    <p>
        <a href="javascript:history.back()">Kembali dan perbaiki data</a>
    </p>

</body>
</html>
