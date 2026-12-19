<?php
require_once "../auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: tambah_kendaraan.php");
    exit;
}

// Mengambil data dari form
$nama_kendaraan = isset($_POST["nama_kendaraan"]) ? trim($_POST["nama_kendaraan"]) : "";
$jenis          = isset($_POST["jenis"]) ? trim($_POST["jenis"]) : "";
$nomor_polisi   = isset($_POST["nomor_polisi"]) ? trim($_POST["nomor_polisi"]) : "";
$harga_sewa     = isset($_POST["harga_sewa"]) ? trim($_POST["harga_sewa"]) : "";
$status         = isset($_POST["status"]) ? trim($_POST["status"]) : "";

$errors = array();

// Validasi nama kendaraan
if (empty($nama_kendaraan)) {
    $errors[] = "Nama kendaraan tidak boleh kosong.";
}
// Validasi jenis kendaraan
if (empty($jenis)) {
    $errors[] = "Jenis kendaraan tidak boleh kosong.";
}
// Validasi nomor polisi
if (empty($nomor_polisi)) {
    $errors[] = "Nomor polisi tidak boleh kosong.";
}       
// Validasi harga sewa
if (empty($harga_sewa)) {
    $errors[] = "Harga sewa tidak boleh kosong.";
}
elseif (!ctype_digit($harga_sewa)) {
    $errors[] = "Harga sewa hanya boleh berisi angka.";
}

$berhasil = false;
$pesan_db = "";

// Proses menyimpan data jika tidak ada kesalahan
if (empty($errors)) {
    require_once "../koneksi.php";

    $sql = "INSERT INTO kendaraan
            (nama_kendaraan, jenis, nomor_polisi, harga_sewa, status)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param(
            $stmt,
            "sssss",
            $nama_kendaraan,
            $jenis,
            $nomor_polisi,
            $harga_sewa,
            $status 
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
        header("Location: tambah_kendaraan.php?status=sukses");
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
