<?php
require_once "../koneksi.php";
require_once "../auth.php";

// Mengambil id
$id_pembayaran = $_POST['id_pembayaran'];

// Membuat query DELETE
$query = "DELETE FROM pembayaran WHERE id_pembayaran = ?";
// Menyiapkan prepared statement
$stmt = mysqli_prepare($koneksi, $query);
// Mengikat parameter
mysqli_stmt_bind_param($stmt, "i", $id_pembayaran);

// Menjalankan query DELETE
if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: data_pembayaran.php");
    exit;
} else {
    die("Gagal menghapus data: ". mysqli_stmt_error($stmt));
}
?>