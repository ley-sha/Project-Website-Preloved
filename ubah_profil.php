<?php 
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}


$id_user = (int) $_SESSION['id_user'];
$pesan = "";
$jenis_pesan = "";

$query = "SELECT * FROM users WHERE id_user = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    die("Data user tidak ditemukan.");
}

$data = mysqli_fetch_assoc($result);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Profil</title>
    <link rel="stylesheet" href="css/ubah_profil.css">
</head>
<body>

<div class="container">
    <h2>Ubah Profil Saya</h2>

    <form action="proses_ubah_profil.php" method="POST">
        <input type="hidden" name="id_user" value="<?= $data['id_user'] ?>">

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap"
                value="<?= htmlspecialchars($data['nama_lengkap']); ?>"
                required>
        </div>

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username"
                value="<?= htmlspecialchars($data['username']); ?>"
                required>
        </div>  

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email"
                value="<?= htmlspecialchars($data['email']); ?>"
                required>
        </div>

        <div class="form-group">
            <label>No. HP</label>
            <input type="text" name="no_hp"
                value="<?= htmlspecialchars($data['no_hp']); ?>"
                required>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" rows="4" cols="40"
                    required><?= htmlspecialchars($data['alamat']); ?>
            </textarea>
        </div>

        <div class="btn-group">
            <button type="submit" name="update">
                Perbarui Profil
            </button>
       
            <a href="profil.php" class="btn-back">
                Batal
            </a>
         </div>
    </form>
</div>
</body>
</html>