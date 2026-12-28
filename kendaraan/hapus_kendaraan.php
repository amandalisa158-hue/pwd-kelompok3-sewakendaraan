<?php
require_once "../auth.php";
require_once "../koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data_kendaraan.php");
    exit;
}

$id = isset($_POST["id"]) ? $_POST["id"] : "";

if ($id === "" || !ctype_digit($id)) {
    header("Location: data_kendaraan.php");
    exit;
}

$query = "DELETE FROM kendaraan WHERE id_kendaraan = ?";

$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);

    header("Location: data_kendaraan.php");
    exit;
} else {
    die("Gagal menghapus data: " . mysqli_stmt_error($stmt));
}
?>