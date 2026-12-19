<?php
require_once "../koneksi.php";
require_once "../auth.php";

$id_pelanggan = $_POST["id_pelanggan"];
$nama_pelanggan = $_POST["nama_pelanggan"];
$no_identitas = $_POST["no_identitas"];
$no_telepon = $_POST["no_telepon"];
$alamat = $_POST["alamat"];

$query = "UPDATE pelanggan SET
            nama_pelanggan = ?,
            no_identitas = ?,
            no_telepon = ?,
            alamat = ?
            WHERE id_pelanggan = ?";

$stmt = mysqli_prepare($koneksi, $query);

mysqli_stmt_bind_param(
    $stmt,
    "ssssi",
    $nama_pelanggan,
    $no_identitas,
    $no_telepon,
    $alamat,
    $id_pelanggan
);

if (mysqli_stmt_execute($stmt)) {
    header("Location: data_pelanggan.php?status=update");
    exit;
} else {
    die("Gagal memperbarui data: " . mysqli_stmt_error($stmt));
}

?>
