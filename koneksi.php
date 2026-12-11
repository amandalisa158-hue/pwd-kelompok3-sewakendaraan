<?php
//koneksi.php - Menghubungkan PHP dengan database MySQL (MySQLi procedural)

mysqli_report(MYSQLI_REPORT_OFF); // Menonaktifkan laporan kesalahan MySQLi

//parameter koneksi database
$host = "localhost"; // Nama host database
$username = "root"; // Nama pengguna database
$password = ""; // Kata sandi database
$database = "db_sewakendaraan"; // Nama database

//Membuat koneksi
$koneksi = mysqli_connect($host, $username, $password, $database);

//Memeriksa koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

//Mengatur karakter agar huruf dan simbol tersimpan dengan benar
mysqli_set_charset($koneksi, "utf8mb4");
?>