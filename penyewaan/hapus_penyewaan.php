<?php
require_once "../koneksi.php";
require_once "../auth.php";

// Mengambil ID penyewaan
$id = $_POST['id_penyewaan'];

// Menghapus data pembayaran
$query = "DELETE FROM pembayaran WHERE id_penyewaan = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);

    // Menghapus detail penyewaan
    $query = "DELETE FROM detail_penyewaan WHERE id_penyewaan = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);

        // Menghapus data penyewaan
        $query = "DELETE FROM penyewaan WHERE id_penyewaan = ?";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_commit($koneksi);
            header("Location: data_penyewaan.php");
            exit;
        } else {
            die("Gagal menghapus penyewaan: " . mysqli_stmt_error($stmt));
        }

    } else {
        die("Gagal menghapus detail penyewaan: " . mysqli_stmt_error($stmt));
    }

} else {
    die("Gagal menghapus pembayaran: " . mysqli_stmt_error($stmt));
}
?>
