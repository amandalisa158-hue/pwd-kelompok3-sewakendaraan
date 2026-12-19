<?php 
require_once "koneksi.php";

$users = [
    [
        "username" => "amanda",
        "password" => "anggota1",
        "nama_lengkap" => "Amanda Lisa Asriningsih",
        "role" => "admin"
    ],
    [
        "username" => "mei",
        "password" => "anggota2",
        "nama_lengkap" => "Mei Andriani",
        "role" => "admin"
    ],
    [
        "username" => "queen",
        "password" => "anggota3",
        "nama_lengkap" => "Queen Freshtyana",
        "role" => "admin"
    ],
    [
        "username" => "kukuh",
        "password" => "owner123",
        "nama_lengkap" => "Kukuh Muhammad",
        "role" => "owner"
    ]

];

$query = "INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)";

$stmt = mysqli_prepare($koneksi, $query);

foreach ($users as $user) {
    $username = $user["username"];
    $hash = password_hash($user["password"], PASSWORD_DEFAULT);
    $nama_lengkap = $user["nama_lengkap"];
    $role = $user["role"];
mysqli_stmt_bind_param($stmt, "ssss", $username, $password, $nama_lengkap, $role);

if (mysqli_stmt_execute($stmt)){
    echo "User " . htmlspecialchars($username) . " berhasil dibuat.<br>";
} else {
    echo "Gagal membuat user " . htmlspecialchars($username) . ": " . htmlspecialchars(mysqli_stmt_error($stmt)) . "<br>";
}
}

mysqli_stmt_close($stmt);

?>