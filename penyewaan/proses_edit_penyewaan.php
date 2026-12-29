<?php
require_once "../koneksi.php";
require_once "../auth.php";

// Mengambil data dari form
$id = $_POST["id_penyewaan"];
$id_pelanggan = $_POST["id_pelanggan"];
$tanggal_penyewaan = $_POST["tanggal_penyewaan"];
$tanggal_pengembalian = $_POST["tanggal_pengembalian"];
$id_kendaraan = array_filter($_POST["id_kendaraan"]);

// Memeriksa tanggal
$tgl_mulai = new DateTime($tanggal_penyewaan);
$tgl_kembali = new DateTime($tanggal_pengembalian);

if ($tgl_kembali < $tgl_mulai) {
    die("Tanggal pengembalian tidak boleh sebelum tanggal penyewaan.");
}

// Menghitung lama penyewaan
$lama_sewa = $tgl_mulai->diff($tgl_kembali)->days + 1;

// Memeriksa kendaraan yang dipilih
if (empty($id_kendaraan)) {
    die("Pilih minimal satu kendaraan.");
}

// Memeriksa pilihan kendaraan yang sama
if (count($id_kendaraan) != count(array_unique($id_kendaraan))) {
    die("Kendaraan tidak boleh dipilih lebih dari satu kali.");
}

// Memeriksa status penyewaan
$query = "SELECT status_penyewaan FROM penyewaan
          WHERE id_penyewaan = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($hasil);
mysqli_stmt_close($stmt);

if (!$data || $data["status_penyewaan"] != "Berjalan") {
    die("Penyewaan tidak ditemukan atau tidak dapat diedit.");
}

// Mengambil kendaraan lama
$query = "SELECT id_kendaraan FROM detail_penyewaan
          WHERE id_penyewaan = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$kendaraan_lama = [];

while ($baris = mysqli_fetch_assoc($hasil)) {
    $kendaraan_lama[] = $baris["id_kendaraan"];
}
mysqli_stmt_close($stmt);

// Mengembalikan status kendaraan lama
$query = "UPDATE kendaraan SET status = 'Tersedia'
          WHERE id_kendaraan = ?";

$stmt = mysqli_prepare($koneksi, $query);

foreach ($kendaraan_lama as $id_lama) {
    mysqli_stmt_bind_param($stmt, "i", $id_lama);

    if (!mysqli_stmt_execute($stmt)) {
        die("Gagal memperbarui status kendaraan.");
    }
}

mysqli_stmt_close($stmt);

// Menghapus detail penyewaan lama
$query = "DELETE FROM detail_penyewaan WHERE id_penyewaan = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);

if (!mysqli_stmt_execute($stmt)) {
    die("Gagal menghapus detail penyewaan.");
}

mysqli_stmt_close($stmt);

$total_biaya = 0;

// Menyimpan detail kendaraan yang baru
foreach ($id_kendaraan as $id_k) {

    // Mengambil harga kendaraan yang tersedia
    $query = "SELECT harga_sewa FROM kendaraan
              WHERE id_kendaraan = ? AND status = 'Tersedia'";

    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id_k);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($stmt);

    if (!$data) {
        die("Kendaraan tidak tersedia.");
    }

    $harga_per_hari = $data["harga_sewa"];
    $subtotal = $lama_sewa * $harga_per_hari;

    // Menyimpan detail penyewaan
    $query = "INSERT INTO detail_penyewaan
              (id_penyewaan, id_kendaraan, lama_sewa, harga_per_hari, subtotal)
              VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($koneksi, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "iiidd",
        $id,
        $id_k,
        $lama_sewa,
        $harga_per_hari,
        $subtotal
    );

    if (!mysqli_stmt_execute($stmt)) {
        die("Gagal menyimpan detail kendaraan.");
    }

    mysqli_stmt_close($stmt);

    // Mengubah status kendaraan menjadi Disewa
    $query = "UPDATE kendaraan SET status = 'Disewa'
              WHERE id_kendaraan = ?";

    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id_k);

    if (!mysqli_stmt_execute($stmt)) {
        die("Gagal memperbarui status kendaraan.");
    }
    mysqli_stmt_close($stmt);

    $total_biaya += $subtotal;
}

// Memperbarui data penyewaan
$query = "UPDATE penyewaan SET
          id_pelanggan = ?,
          tanggal_penyewaan = ?,
          tanggal_pengembalian = ?,
          total_biaya = ?
          WHERE id_penyewaan = ?";

$stmt = mysqli_prepare($koneksi, $query);

mysqli_stmt_bind_param(
    $stmt,
    "issdi",
    $id_pelanggan,
    $tanggal_penyewaan,
    $tanggal_pengembalian,
    $total_biaya,
    $id
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_commit($koneksi);
    header("Location: data_penyewaan.php?status=update");
    exit;
} else {
    die("Gagal memperbarui penyewaan: " . mysqli_stmt_error($stmt));
}
?>
