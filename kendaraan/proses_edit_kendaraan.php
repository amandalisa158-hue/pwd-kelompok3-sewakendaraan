<?php
require_once "../auth.php";
require_once "../koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data_kendaraan.php");
    exit;
}

$id = isset($_POST["id_kendaraan"]) ? $_POST["id_kendaraan"] : "";

$nama_kendaraan = isset($_POST["nama_kendaraan"]) ? trim($_POST["nama_kendaraan"]) : "";
$jenis = isset($_POST["jenis"]) ? trim($_POST["jenis"]) : "";
$nomor_polisi = isset($_POST["nomor_polisi"]) ? trim($_POST["nomor_polisi"]) : "";
$harga_sewa = isset($_POST["harga_sewa"]) ? trim($_POST["harga_sewa"]) : "";
$status = isset($_POST["status"]) ? trim($_POST["status"]) : "";

if (
    $id === "" || !ctype_digit($id) ||
    empty($nama_kendaraan) ||
    !in_array($jenis, array("Motor", "Mobil")) ||
    empty($nomor_polisi) ||
    !is_numeric($harga_sewa) || $harga_sewa <= 0 ||
    !in_array($status, array("Tersedia", "Disewa"))
) {
    die("Data kendaraan tidak valid.");
}

$query = "UPDATE kendaraan SET
          nama_kendaraan = ?,
          jenis = ?,
          nomor_polisi = ?,
          harga_sewa = ?,
          status = ?
          WHERE id_kendaraan = ?";

$stmt = mysqli_prepare($koneksi, $query);

mysqli_stmt_bind_param(
    $stmt,
    "sssdsi",
    $nama_kendaraan,
    $jenis,
    $nomor_polisi,
    $harga_sewa,
    $status,
    $id
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);

    header("Location: data_kendaraan.php?status=update");
    exit;
} else {
    die("Gagal mengupdate data: " . mysqli_stmt_error($stmt));
}
?>