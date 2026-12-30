<?php
require_once "../koneksi.php";
require_once "../auth.php";

// Mengambil ID penyewaan
$id_penyewaan = $_POST["id_penyewaan"];

// Memeriksa status penyewaan
$query = "SELECT status_penyewaan FROM penyewaan
          WHERE id_penyewaan = ?";

$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id_penyewaan);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($hasil);

mysqli_stmt_close($stmt);

if (!$data || $data["status_penyewaan"] !== "Berjalan") {
    die("Data penyewaan tidak ditemukan atau sudah selesai.");
}

mysqli_begin_transaction($koneksi);

$query = "UPDATE penyewaan
          SET status_penyewaan = 'Selesai'
          WHERE id_penyewaan = ?";

$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id_penyewaan);

if (mysqli_stmt_execute($stmt)) {
    $query = "SELECT id_kendaraan FROM detail_penyewaan
              WHERE id_penyewaan = ?";

    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id_penyewaan);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);

    while ($baris = mysqli_fetch_assoc($hasil)) {
        $query_update = "UPDATE kendaraan
                         SET status = 'Tersedia'
                         WHERE id_kendaraan = ?";
        $stmt_update = mysqli_prepare($koneksi, $query_update);
        mysqli_stmt_bind_param(
            $stmt_update,
            "i",
            $baris["id_kendaraan"]
        );
        if (!mysqli_stmt_execute($stmt_update)) {
            mysqli_stmt_close($stmt_update);
            mysqli_stmt_close($stmt);
            mysqli_rollback($koneksi);
            die("Gagal mengubah status kendaraan.");
        }
        mysqli_stmt_close($stmt_update);
    }

    mysqli_stmt_close($stmt);

    mysqli_commit($koneksi);

    header("Location: data_penyewaan.php?status=pengembalian");
    exit;

} else {

    mysqli_rollback($koneksi);
    die("Gagal memperbarui status penyewaan.");
}
?>
