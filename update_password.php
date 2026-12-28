
<?php
require_once "koneksi.php";

$username = "kukuh";
$password = "owner123";

$hash = password_hash($password, PASSWORD_DEFAULT);

$query = "UPDATE users SET password = ? WHERE username = ?";
$stmt = mysqli_prepare($koneksi, $query);

mysqli_stmt_bind_param($stmt, "ss", $hash, $username);

if (mysqli_stmt_execute($stmt)) {
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        echo "Password akun kukuh berhasil diperbarui.";
    } else {
        echo "Username tidak ditemukan atau password tidak berubah.";
    }
} else {
    echo "Gagal memperbarui password.";
}

mysqli_stmt_close($stmt);
?>
