<?php
require_once "../koneksi.php";
require_once "../auth.php";

$id_pembayaran = isset($_GET['id_pembayaran']) ? trim($_GET['id_pembayaran']) : "";
$pembayaran = null;

if ($id_pembayaran !== "" && ctype_digit($id_pembayaran)) {
    $id_angka = (int) $id_pembayaran;

    $sql = "SELECT b.id_pembayaran, 
                b.id_penyewaan, 
                b.tanggal_bayar, 
                b.metode_pembayaran, 
                b.jumlah_bayar, 
                b.status_pembayaran,
                p.total_biaya 
            FROM pembayaran b 
            JOIN penyewaan p ON b.id_penyewaan = p.id_penyewaan
            WHERE b.id_pembayaran = ?";
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id_angka);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        $pembayaran = mysqli_fetch_assoc($hasil);
        mysqli_stmt_close($stmt);
    }
}
mysqli_close($koneksi);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pembayaran</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #1f3864; }
        td { padding: 4px 16px 4px 0; vertical-align: top; }
        .gagal { background: #fdecea; border-left: 5px solid #c0392b; padding: 10px; }
    </style>
</head>
<body>
    <h1>Detail Pembayaran</h1>
    <?php if ($pembayaran) { ?>
        <table>
            <tr>
                <td>ID Bayar</td>
                <td>: <?php echo htmlspecialchars($pembayaran["id_pembayaran"]); ?></td>
            </tr>
            <tr>
                <td>ID Penyewaan</td>
                <td>: <?php echo htmlspecialchars($pembayaran["id_penyewaan"]); ?></td>
            </tr>
            <tr>
                <td>Total Biaya</td>
                <td>: Rp <?php echo number_format($pembayaran["total_biaya"], 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td>Tanggal Bayar</td>
                <td>: <?php echo htmlspecialchars($pembayaran["tanggal_bayar"] ?? "-"); ?></td>
            </tr>
            <tr>
                <td>Metode Pembayaran</td>
                <td>: <?php echo htmlspecialchars($pembayaran["metode_pembayaran"] ?? "-"); ?></td>
            </tr>
            <tr>
                <td>Jumlah Bayar</td>
                <td>: Rp <?php echo number_format($pembayaran["jumlah_bayar"], 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td>Status Pembayaran</td>
                <td>: <?php echo htmlspecialchars($pembayaran["status_pembayaran"]); ?></td>
            </tr>
        </table><br>
    <?php } else { ?>
        <p class="gagal">Data pembayaran tidak ditemukan.</p>
    <?php } ?>

    <a href="data_pembayaran.php">
        <button type="button">Kembali ke data pembayaran</button>
    </a>
</body>
</html>