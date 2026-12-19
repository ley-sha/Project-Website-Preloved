<?php

include 'koneksi.php';

// Data admin
$nama_lengkap = "Administrator";
$username = "admin";
$email = "admin@gmail.com";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$no_hp = "081234567890";
$alamat = "Alamat Administrator";
$role = "admin";
$tanggal_daftar = date("Y-m-d");

// Cek apakah username sudah ada
$cek = mysqli_query(
    $koneksi,
    "SELECT * FROM users WHERE username='$username'"
);

if (mysqli_num_rows($cek) > 0) {

    echo "Akun admin sudah tersedia!";

} else {

    $query = "INSERT INTO users
    (nama_lengkap, username, email, password, no_hp, alamat, role, tanggal_daftar)
    VALUES
    ('$nama_lengkap', '$username', '$email', '$password',
    '$no_hp', '$alamat', '$role', '$tanggal_daftar')";

    if (mysqli_query($koneksi, $query)) {

        echo "Admin berhasil dibuat!";

    } else {

        echo "Gagal membuat admin: " . mysqli_error($koneksi);

    }

}

?>