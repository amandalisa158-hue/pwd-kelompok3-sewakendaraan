<?php
require_once "../auth.php";

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: tambah_pembayaran.php");
    exit;
}

// Mengambil data dan bersihkan spasi di awal/akhir
$id_penyewaan = isset($_POST["id_penyewaan"]) ? trim($_POST["id_penyewaan"]) : "";
$tanggal_bayar = isset($_POST["tanggal_bayar"]) ? trim($_POST["tanggal_bayar"]) : "";
$metode_pembayaran = isset($_POST["metode_pembayaran"]) ? trim($_POST["metode_pembayaran"]) : "";
$jumlah_bayar = isset($_POST["jumlah_bayar"]) ? trim($_POST["jumlah_bayar"]) : "";
$status_pembayaran = isset($_POST["status_pembayaran"]) ? trim($_POST["status_pembayaran"]) : "";

// Validasi di sisi server
$daftar_metode = array('Tunai', 'Transfer Bank', 'QRIS');
$daftar_status = array('Lunas', 'Belum Lunas');
$errors = array();

if (empty($id_penyewaan)) {
    $errors[] = "ID Penyewaan tidak boleh kosong.";
}

if (empty($tanggal_bayar)) {
    $errors[] = "Tanggal bayar tidak boleh kosong.";
}

if (empty($metode_pembayaran)) {
    $errors[] = "Metode pembayaran tidak boleh kosong.";
} elseif (!in_array($metode_pembayaran, $daftar_metode, true)) {
    $errors[] = "Metode pembayaran tidak valid.";
}

if (empty($jumlah_bayar)) {
    $errors[] = "Jumlah bayar tidak boleh kosong.";
} elseif (!ctype_digit($jumlah_bayar)) {
    $errors[] = "Jumlah bayar harus berisi angka.";
}

if (empty($status_pembayaran)) {
    $errors[] = "Status pembayaran tidak boleh kosong.";
} elseif (!in_array($status_pembayaran, $daftar_status, true)) {
    $errors[] = "Status pembayaran tidak valid.";
}

// Bila semua data valid, simpan ke database
$berhasil = false;
$pesan_db = '';

if (empty($errors)) {
    require_once "../koneksi.php";

    $sql = "INSERT INTO pembayaran (id_penyewaan, tanggal_bayar, metode_pembayaran, jumlah_bayar, status_pembayaran)"
        . "VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param(
            $stmt, "issds", $id_penyewaan, $tanggal_bayar, $metode_pembayaran, $jumlah_bayar, $status_pembayaran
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

    // Bila berhasil, kembali ke form dengan notifikasi
    if ($berhasil) {
        header("Location: tambah_pembayaran.php?status=sukses");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Penyimpanan Data Pembayaran</title>
</head>
<body>
    <?php if (!empty($errors)) { ?>

        <h1>Data Tidak Valid</h1>
        <p class="gagal">Data pembayaran belum dapat disimpan. Perbaiki kesalahan:</p>
        <ul>
            <?php foreach ($errors as $pesan) { ?>
                <li><?php echo htmlspecialchars($pesan); ?></li>
            <?php } ?>
        </ul>

    <?php } else { ?>

        <h1>Data Pembayaran Gagal Disimpan</h1>
        <p class="gagal">Terjadi kesalahan saat menyimpan data ke database.</p>
        <p>Pesan dari MySQL: <?php echo htmlspecialchars($pesan_db); ?></p>

    <?php } ?>

    <p><a href="javascript:history.back()">Kembali dan perbaiki data</a></p>
</body>
</html>