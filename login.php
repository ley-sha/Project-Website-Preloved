<?php
session_start();
require_once "koneksi.php";

$pesan = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        header("Location: index.php");
        exit;
    } else {
        $pesan = "Email atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Preloved Store</title>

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
        }

        .container {
            background: white;
            width: 380px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px #e8b8ca;
        }

        h2 {
            text-align: center;
            color: #d94f83;
            margin-bottom: 10px;
        }

        p {
            text-align: center;
            color: #888;
            font-size: 14px;
        }

        label {
            display: block;
            margin-top: 18px;
            color: #713b52;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #f0b8ce;
            border-radius: 8px;
            outline: none;
        }

        input:focus {
            border-color: #df6d99;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 25px;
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
            margin-top: 20px;
            text-align: center;
        }

        a {
            color: #d94f83;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Preloved Store ♡</h2>
    <p>Selamat datang kembali! Silakan login.</p>

    <?php if ($pesan != "") { ?>
        <div class="pesan">
            <?php echo $pesan; ?>
        </div>
    <?php } ?>

    <form method="POST">

        <label>Email</label>
        <input type="email" name="email"
               placeholder="Masukkan email"
               required>

        <label>Password</label>
        <input type="password" name="password"
               placeholder="Masukkan password"
               required>

        <button type="submit" name="login">
            Login
        </button>

    </form>

    <div class="link">
        Belum punya akun?
        <a href="register.php">Daftar Sekarang</a>
    </div>

</div>

</body>
</html>
