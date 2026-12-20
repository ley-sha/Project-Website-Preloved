<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori</title>
    <link rel="stylesheet" href="css/kategori.css">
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

    <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">☰</button>
    <nav class="nav" id="navMenu">
        <a href="index.php">Beranda</a>
        <a href="produk.php">Produk</a>
        <a class="active" href="kategori.php">Kategori</a>
        <a href="tentang.php">Tentang</a>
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
                <a class="user-link" href="akun.php" aria-label="Akun">♙</a>
            <?php else: ?>
                <a class="user-link" href="login.php" aria-label="Login">
                    <img src="img/user.png" alt="Login">
                </a>
        <?php endif; ?>
    </div>
 </header> 
</body>
</html>