<?php
require_once "../koneksi.php";
require_once "../auth.php";

$id_pembayaran = $_GET['id_pembayaran'];

$query = "SELECT b.*, 
            p.id_penyewaan, 
            pl.nama_pelanggan,
            p.tanggal_penyewaan,
            p.tanggal_pengembalian,
            p.total_biaya
            FROM pembayaran b
            JOIN penyewaan p ON b.id_penyewaan=p.id_penyewaan
            JOIN pelanggan pl ON p.id_pelanggan=pl.id_pelanggan
            WHERE b.id_pembayaran = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id_pembayaran);

mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

$baris = mysqli_fetch_assoc($hasil);

if (!$baris) {
    die("Data pembayaran tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pembayaran</title>
</head>
<body>
    <h2>Edit Data Pembayaran</h2>
    <a href="data_pembayaran.php">
        <button type="button">Kembali ke data pembayaran</button>
    </a><br><br>

    <form action="proses_update_pembayaran.php" method="post">
        <input type="hidden" name="id_pembayaran"
            value="<?= $baris['id_pembayaran']; ?>">

        <label for="id_penyewaan">ID Penyewaan :</label>
        <input type="text" id="id_penyewaan"
            value="<?= htmlspecialchars($baris['id_penyewaan'] . ' . ' . $baris['nama_pelanggan'] . ' ' . $baris['tanggal_penyewaan'] . ' / ' . $baris['tanggal_pengembalian'] . '  Rp. ' . $baris['total_biaya']); ?>" 
            size="50" readonly><br><br>

        <label for="tanggal_bayar">Tanggal Bayar :</label>
        <input type="date" id="tanggal_bayar" name="tanggal_bayar" 
            value="<?= htmlspecialchars($baris['tanggal_bayar']); ?>" 
            required><br><br>

        <label for="metode_pembayaran">Metode Pembayaran :</label>
        <select name="metode_pembayaran" id="metode_pembayaran">    
            <option value="Tunai"
                <?= $baris['metode_pembayaran'] == "Tunai" ? "selected" : ""; ?>>
                Tunai
            </option>
            <option value="Transfer Bank"
                <?= $baris['metode_pembayaran'] == "Transfer Bank" ? "selected" : ""; ?>>
                Transfer Bank
            </option>
            <option value="QRIS"
                <?= $baris['metode_pembayaran'] == "QRIS" ? "selected" : ""; ?>>
                QRIS
            </option>
        </select><br><br>

        <label for="jumlah_bayar">Jumlah Bayar :</label>
        <input type="number" id="jumlah_bayar" name="jumlah_bayar"
            value="<?= htmlspecialchars($baris['jumlah_bayar']); ?>" 
            required><br><br>

        <label for="status_pembayaran">Status Pembayaran :</label>
        <select name="status_pembayaran" id="status_pembayaran" required>
            <option value="Lunas" 
                <?= $baris['status_pembayaran'] == "Lunas" ? "selected" : ""; ?>>
                Lunas
            </option>
            <option value="Belum Lunas"
                <?= $baris['status_pembayaran'] == "Belum Lunas" ? "selected" : ""; ?>>
                Belum Lunas
            </option>
        </select><br><br>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>