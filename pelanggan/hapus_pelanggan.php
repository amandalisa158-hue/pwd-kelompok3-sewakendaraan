<?php
require_once "../koneksi.php";
require_once "../auth.php";

//Mengambil ID Anggota
$id = $_POST['id_pelanggan'];

//Mmebuat query DELETE
$query = "DELETE FROM pelanggan WHERE id_pelanggan = ?";
//Menyiapkan prepared statement
$stmt = mysqli_prepare($koneksi, $query);
//Mengikat parameter
mysqli_stmt_bind_param($stmt, "i", $id);

//Menjalankan query DELETE
if (mysqli_stmt_execute($stmt)){
    mysqli_stmt_close($stmt);
    header("Location: data_pelanggan.php");
    exit; 
} else {
    die("Gagal menghapus data: " . mysqli_stmt_error($stmt));
}

?>