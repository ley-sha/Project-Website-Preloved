<?php
session_start();
include 'koneksi.php';

// Menghitung jumlah barang di keranjang
$jumlah_keranjang = 0;

if (isset($_SESSION['keranjang'])) {
    $jumlah_keranjang = array_sum($_SESSION['keranjang']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Sealoved Store</title>

    <style>
       * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        }

        :root {
            --pink: #e76591;
            --pink-dark: #cf4f7c;
            --pink-soft: #fde8ef;
            --pink-pale: #fff5f8;
            --text: #56323d;
            --muted: #8a7078;
            --white: #fff;
            --shadow: 0 5px 18px rgba(194, 104, 135, .10);
        }

        html {scroll-behavior: smooth;}
        body {
            font-family: 'DM Sans', Arial, sans-serif;
            color: var(--text);
            background: #fff;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .promo-bar {
            min-height: 35px;
            padding: 8px 15px;
            text-align: center;
            color: white;
            font-size: 13px;
            font-weight: 600;
            background: linear-gradient(90deg, #ed83a5, #e96b96, #ed83a5);
        }

        .header {
            min-height: 78px;
            padding: 15px 30px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 25px;
            background: #fff;
            border-bottom: 1px solid #f9e7ed;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 205px;
            color: var(--pink);
            flex-shrink: 0;
        }
        .brand-icon {
            width: 54px;
            height: 48px;
            border: 3px solid var(--pink);
            border-radius: 50% 50% 12px 12px;
            display: grid; 
            place-items: center;
            font-size: 27px;
            line-height: 1;
        }
        .brand-name {
            font-family: 'Playfair Display', Georgia, serif;
            font-style: italic;
            font-size: 25px;
            line-height: 1;
        }
        .brand-name > span {
            font-family: Arial; 
            font-size: 15px;
        }
        .brand-name small {
            display: block;
            text-align: center;
            font: 700 9px 'DM Sans', sans-serif;
            letter-spacing: 4px;
            margin-top: 5px;
        }

        .nav {
            display: flex;
            align-items: center;
            gap: 28px;
            flex-shrink: 0;
        }
        .nav a {
            font-size: 14px;
            font-weight: 700;
            padding: 10px 0;
            transition: .2s;
        }
        .nav a:hover, .nav a.active {
            color: var(--pink-dark);
        }
        .nav a.active {
            border-bottom: 2px solid var(--pink);
        }

        .search-form {
            width: 220px;
            height: 38px;
            display: flex;
            align-items: center;
            background: #fff0f5;
            border-radius: 25px;
            padding: 0 13px;
            margin-left: auto;
            flex-shrink: 0;
        }

        .search-form input {
            min-width: 0;
            width: 100%;
            border: 0;
            outline: 0;
            background: transparent;
            color: var(--text);
            font: inherit;
            font-size: 14px;
        }
        .search-form button {
            border: 0;
            background: transparent;
            color: var(--pink);
            font-size: 24px;
            cursor: pointer;
        }
        .header-actions {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .cart-link,.user-link {
            font-size: 26px;
            position: relative;
            color: var(--text);
        }

        .container {
            max-width: 900px;
            margin: 60px auto;
            padding: 40px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 3px 10px #ead5dd;
        }

        h1 {
            text-align: center;
            color: #b45c7e;
            margin-bottom: 25px;
        }

        p {
            line-height: 1.8;
            text-align: justify;
            margin-bottom: 15px;
        }

        .info {
            background-color: #fff0f5;
            padding: 20px;
            border-radius: 10px;
            margin-top: 25px;
        }

        footer {
            background-color: #f5c6d6;
            text-align: center;
            padding: 18px;
            color: #71334c;
        }
        </style>
</head>


<body>
    
<div class="promo-bar">
    Preloved treasures, new memories. Shop now and give items a second chance!
</div>

<header class="header">
    <a href="index.php" class="brand">
        <span class="brand-icon">♡</span>
        <span class="brand-name">Sealoved Store</span>
    </a>

    <nav class="nav" id="navMenu">
        <a href="index.php">Beranda</a>
        <a href="produk.php">Produk</a>
        <a href="kategori.php">Kategori</a>
        <a class="active" href="tentang.php">Tentang</a>
        <a href="logout.php"
        onclick="return confirm('Yakin ingin logout dari Sealoved Store?')">Logout</a>
    </nav>

    <form class=search-form action="produk.php" method="get">
        <input type="search" name="search" placeholder="Cari produk . . .">
        <button type="submit" aria-label="Search">⌕</button>
    </form>

    <div class="header-actions">
        <a class="cart-link" href="keranjang.php" aria-label="Keranjang">🛒
            <span class="cart-count"><?= $jumlah_keranjang ?></span> 
        </a>
        <?php if (isset($_SESSION['id_user'])): ?>
                <a class="user-link" href="profil.php" aria-label="Akun">
                    <img src="img/user.png" alt="Profil"></a>
            <?php else: ?>
                <a class="user-link" href="login.php" aria-label="Login">
                    <img src="img/user.png" alt="Login">
                </a>
        <?php endif; ?>
    </div>
 </header>  
    
    <div class="container">
        <h1> Tentang Sealoved Store</h1>

        <p>
            Selamat datang di Sealoved Store!
            Kami merupakan toko online yang menyediakan 
            berbagai pilihan barang preloved berkualitas 
            dengan harga yang terjangkau.
        </p>

        <p>
            Sealoved Store hadir untuk memberikan kesempatan 
            kepada barang-barang yang masih layak pakai agar 
            dapat digunakan kemabli oleh pemilik baru.
            Dengan berbelanja preloved, pelanggan dapat 
            menemukan produk menarik sekaligus mendukung 
            gaya hidup yang lebih ramah lingkungan.
        </p>

        <p>
            Kami berusaha memberikan pengalaman berbelanja 
            yang mudah, nyaman, dan menyenangkan bagi setiap pelanggan.
        </p>

        <div class="info">
            <h3>Visi Kami</h3>
            <p>
                Menjadi toko preloved online yang terpercaya 
                dan memberikan pilihan produk berkualitas 
                dengan harga terjangkau.
            </p>

            <h3>Misi Kami</h3>
            <p>
                Menyediakan produk preloved yang layak pakai,
                memberikan pelayanan terbaik, serta mendukung 
                penggunaan kembali barang agar lebih bermanfaat. 
            </p>
        </div>
    </div>

    <footer>
        &copy; 2026 Sealoved Store. All Rights Reserved.
    </footer>

    
</body>
</html>