<?php
require_once "../koneksi.php";
require_once "../auth.php";

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pembayaran</title>
</head>
<body>
    <h1>Tambah Pembayaran</h1>
    <a href="data_pembayaran.php">
        <button type="button">Kembali ke data pembayaran</button>
    </a><br><br>

    <?php if ($status === "sukses") {?>
        <p class = "sukses">Data Pembayaran berhasil disimpan.</p><br>
    <?php } ?>

    <form action="proses_tambah_pembayaran.php" method="post">
        <label for="id_penyewaan">ID Penyewaan :</label>
        <select name="id_penyewaan" id="id_penyewaan" required>
            <option value="">-- Pilih ID Penyewaan --</option>
            <?php 
            $query = mysqli_query($koneksi,"SELECT p.id_penyewaan,
                                            pl.nama_pelanggan,
                                            p.tanggal_penyewaan,
                                            p.tanggal_pengembalian,
                                            p.total_biaya 
                                            FROM penyewaan p
                                            JOIN pelanggan pl ON p.id_pelanggan=pl.id_pelanggan
                                            LEFT JOIN pembayaran b ON p.id_penyewaan=b.id_penyewaan
                                            WHERE b.id_pembayaran IS NULL
                                            ORDER BY p.id_penyewaan DESC") or die (mysqli_error($koneksi));
            while ($baris = mysqli_fetch_array($query)) {
                echo "<option value=$baris[id_penyewaan]> $baris[id_penyewaan] . $baris[nama_pelanggan] $baris[tanggal_penyewaan] / $baris[tanggal_pengembalian] Rp. $baris[total_biaya]</option>";
            }
            ?>
        </select><br><br>

        <label for="tanggal_bayar">Tanggal Bayar :</label>
        <input type="date" id="tanggal_bayar" name="tanggal_bayar" required><br><br>

        <label for="metode_pembayaran">Metode Pembayaran :</label>
        <select name="metode_pembayaran" id="metode_pembayaran">
            <option value="">-- Pilih metode pembayaran --</option>
            <option value="Tunai">Tunai</option>
            <option value="Transfer Bank">Transfer Bank</option>
            <option value="QRIS">QRIS</option>
        </select><br><br>

        <label for="jumlah_bayar">Jumlah Bayar :</label>
        <input type="number" id="jumlah_bayar" name="jumlah_bayar" required><br><br>

        <label for="status_pembayaran">Status Pembayaran :</label>
        <select name="status_pembayaran" id="status_pembayaran">
            <option value="">-- Pilih status pembayaran --</option>
            <option value="Lunas">Lunas</option>
            <option value="Belum Lunas">Belum Lunas</option>
        </select><br><br>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>