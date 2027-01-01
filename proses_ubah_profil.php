<?php 
session_start();
require_once 'koneksi.php';

if($_SERVER['REQUEST_METHOD'] != "POST") {
    header("Location: profil.php");
    exit;
}

if (isset($_POST['update'])) {
    $id_user = (int) $_SESSION['id_user'];

    $nama_lengkap = trim($_POST['nama_lengkap'] ?? "");
    $username= trim($_POST['username'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $no_hp = trim($_POST['no_hp'] ?? "");
    $alamat = trim($_POST['alamat'] ?? ""); 

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Format email tidak valid.");
    }

    $cek = mysqli_prepare($koneksi,
        "SELECT id_user FROM users WHERE (username = ? OR email = ?)
        AND id_user != ?"
    );

    mysqli_stmt_bind_param($cek, "ssi", $username, $email, $id_user);

    mysqli_stmt_execute($cek);
    $hasil = mysqli_stmt_get_result($cek);

    if (mysqli_num_rows($hasil) > 0) {
        die("Username atau email sudah digunakan!");
    }
    mysqli_stmt_close($cek);

    $query = "UPDATE users SET 
        nama_lengkap = ?,
        username = ?, 
        email = ?,
        no_hp = ?,
        alamat = ?
        WHERE id_user = ?";
    
    $stmt = mysqli_prepare($koneksi, $query);

    mysqli_stmt_bind_param(
        $stmt,
        "sssssi",
        $nama_lengkap,
        $username,
        $email,
        $no_hp,
        $alamat,
        $id_user
    );

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['nama'] = $nama_lengkap;
        echo "<script>
            alert('Profil berhasil diperbarui');
            window.location='profil.php?halaman=akun';
        </script>";
    } else {
        echo "Gagal memperbarui profil: " . mysqli_error($koneksi);
    }

    mysqli_stmt_close($stmt);
} else {
    header("Location: profil.php");
    exit;
}

$id_user = (int) $_SESSION['id_user'];
if (isset($_POST['update'])) 
?>