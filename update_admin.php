
<?php
require_once "koneksi.php";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$query = "UPDATE users SET password = ? WHERE username = ?";

$stmt = mysqli_prepare($koneksi, $query);

$username = "admin";

mysqli_stmt_bind_param($stmt, "ss", $password, $username);

if (mysqli_stmt_execute($stmt)) {
    echo "Password admin berhasil diperbarui!";
} else {
    echo "Gagal memperbarui password admin.";
}

mysqli_stmt_close($stmt);
?>
