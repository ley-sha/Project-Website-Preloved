<?php
require_once "koneksi.php";

$pesan = "";

if (isset($_POST['register'])) {
    $nama = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];

    if (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter!";
    } else {
        // Cek email
        $cek = mysqli_prepare(
            $koneksi,
            "SELECT id_user FROM users WHERE email = ?"
        );

        mysqli_stmt_bind_param($cek, "s", $email);
        mysqli_stmt_execute($cek);

        $hasil = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($hasil) > 0) {
            $pesan = "Email sudah terdaftar!";
        } else {
            // Mengamankan password
            $password_hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $sql = "INSERT INTO users
                    (nama_lengkap, username, email, password, no_hp, alamat)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($koneksi, $sql);

            if (!$stmt) {
                die("Query gagal: " . mysqli_error($koneksi));
            }

            mysqli_stmt_bind_param(
                $stmt,
                "ssssss",
                $nama,
                $username,
                $email,
                $password_hash,
                $no_hp,
                $alamat
            );

            if (mysqli_stmt_execute($stmt)) {
                header("Location: login.php");
                exit;
            } else {
                $pesan = "Pendaftaran gagal!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Preloved Store</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #fff1f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            background: white;
            width: 420px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px #e8b8ca;
        }

        h2 {
            text-align: center;
            color: #d94f83;
        }

        p {
            text-align: center;
            color: #888;
            font-size: 14px;
        }

        label {
            display: block;
            margin-top: 13px;
            color: #713b52;
        }

        input, textarea {
            width: 100%;
            padding: 11px;
            margin-top: 6px;
            border: 1px solid #f0b8ce;
            border-radius: 8px;
            outline: none;
        }

        input:focus, textarea:focus {
            border-color: #df6d99;
        }

        textarea {
            resize: vertical;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 22px;
            background: #e875a0;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #d94f83;
        }

        .pesan {
            color: red;
            text-align: center;
        }

        .link {
            text-align: center;
            margin-top: 18px;
        }

        a {
            color: #d94f83;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Daftar Akun ♡</h2>
    <p>Buat akun dan mulai belanja di Sealoved Store.</p>

    <?php if ($pesan != "") { ?>
        <div class="pesan">
            <?php echo htmlspecialchars($pesan); ?>
        </div>
    <?php } ?>

    <form method="POST">

        <label>Nama Lengkap</label>
        <input type="text" name="nama_lengkap"
               placeholder="Masukkan nama lengkap"
               required>

        <label>Username</label>
        <input type="text" name="username"
               placeholder="Masukkan username"
               required>
        

        <label>Email</label>
        <input type="email" name="email"
               placeholder="Masukkan email"
               required>

        <label>Password</label>
        <input type="password" name="password"
               placeholder="Minimal 8 karakter"
               minlength="8"
               required>

        <label>Nomor HP</label>
        <input type="text" name="no_hp"
               placeholder="Masukkan nomor HP"
               required>

        <label>Alamat</label>
        <textarea name="alamat" rows="3"
                  placeholder="Masukkan alamat lengkap"
                  required></textarea>

        <button type="submit" name="register">
            Daftar Sekarang
        </button>

    </form>

    <div class="link">
        Sudah punya akun?
        <a href="login.php">Login</a>
    </div>

</div>

</body>
</html>
