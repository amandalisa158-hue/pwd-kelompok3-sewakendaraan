<?php
require_once "../koneksi.php";
require_once "../auth.php";

$id_pembayaran = $_POST['id_pembayaran'];
$tanggal_bayar = $_POST['tanggal_bayar'];
$metode_pembayaran = $_POST['metode_pembayaran'];
$jumlah_bayar = $_POST['jumlah_bayar'];
$status_pembayaran = $_POST['status_pembayaran'];

// Query untuk mengupdate data
$query = "UPDATE pembayaran SET 
            tanggal_bayar = ?,
            metode_pembayaran = ?,
            jumlah_bayar = ?,
            status_pembayaran = ?
            WHERE id_pembayaran = ?";

// Menyiapkan statement
$stmt = mysqli_prepare($koneksi, $query);

// Menghubungkan parameter
mysqli_stmt_bind_param(
    $stmt,
    "ssdsi",
    $tanggal_bayar,
    $metode_pembayaran,
    $jumlah_bayar,
    $status_pembayaran,
    $id_pembayaran
);

// menjalankan query
if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);

    header("Location: data_pembayaran.php");
    exit;
} else {
    die("Gagal mengupdate data: " . mysqli_stmt_error($stmt));
}
?>