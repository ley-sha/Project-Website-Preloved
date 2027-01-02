<?php 
session_start();
require_once "koneksi.php";

$kategori = mysqli_query($koneksi, "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC");

$produk = mysqli_query(
    $koneksi,
    "SELECT p.id_produk, p.nama_produk, p.deskripsi, p.ukuran, p.kondisi, p.harga, p.stok, 
    p.foto_produk, p.status_produk, k.id_kategori
    FROM produk p
    LEFT JOIN kategori k ON p.id_kategori = k.id_kategori
    WHERE p.stok > 0
    ORDER BY p.id_produk DESC"
);

$jumlah_keranjang = 0;
if (isset($_SESSION['id_user'])) {
    $id_user = (int) $_SESSION['id_user'];
    $q_keranjang = mysqli_query(
        $koneksi,
        "SELECT COALESCE(SUM(jumlah), 0) AS total FROM keranjang WHERE id_user = $id_user"
    );
    if ($q_keranjang) {
        $data_keranjang = mysqli_fetch_assoc($q_keranjang);
        $jumlah_keranjang = (int) $data_keranjang['total'];
    }
}

function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk Sealoved</title>
    <link rel="stylesheet" href="css/produk.css">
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
        <a class="active" href="produk.php">Produk</a>
        <a href="kategori.php">Kategori</a>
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
                <a class="user-link" href="profil.php" aria-label="Akun">
                    <img src="img/user.png" alt="Profil">
                </a>
            <?php else: ?>
                <a class="user-link" href="login.php" aria-label="Login">
                    <img src="img/user.png" alt="Login">
                </a>
        <?php endif; ?>
    </div>
 </header> 
<main>
    <section class="greeting">
        <div>
            <h1>Happy Shopping!</h1>
        </div>
    </section>

    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'Admin') { ?>

    <section class="admin-section">
            <!--KHUSUS ADMIN-->
        <div class="btn-admin">
            <a href="data_admin.php">Tampil Data Produk</a>
            <a href="tambahbarang.php">Tambah Produk</a>
            <a href="admin_pesanan.php">Kelola Pesanan</a>
        </div>
    </section>

    <?php } ?>

    <section class="product-section">
        <div class="product-grid">
            <?php if ($produk && mysqli_num_rows($produk) > 0): ?>
            <?php while ($item = mysqli_fetch_assoc($produk)): ?>
                <article class="product-card">
                    <a href="detail_produk.php?id=<?= (int)$item['id_produk'] ?>" class="product-image">
                        <?php if (!empty($item['foto_produk'])): ?>
                            <img src="img/<?= e($item['foto_produk']) ?>" alt="<?= e($item['nama_produk']) ?>">
                                <?php else: ?>
                                    <div class="product-placeholder"><span>♡</span><small>PRELOVED FIND</small></div>
                                <?php endif; ?>
                                <span class="condition"><?= e($item['kondisi']) ?></span>
                                <button class="favorite" type="button" aria-label="Favorit">♡</button>
                            </a>
                            <div class="product-info">
                                <h3><?= e($item['nama_produk']) ?></h3>
                                <p>Deskripsi: <?=  e($item['deskripsi'] ?: '-') ?></p>
                                <p>Ukuran: <?= e($item['ukuran'] ?: '-') ?></p>
                                <div class="price-row">
                                    <strong><?= 'Rp ' . number_format((float)$item['harga'], 0, ',', '.') ?></strong>
                                    <span class="stock">Stok: <?= (int)$item['stok'] ?></span>
                                </div>
                                <div class="product-buttons">
                                    <a href="checkout.php?id=<?= (int)$item['id_produk'] ?>" class="product-buy">Beli Sekarang</a>
                                    <a href="keranjang.php?tambah=<?= (int)$item['id_produk']?>" class="add-cart">Masukkan Keranjang</a>
                                </div>
                            </div>
                        </article>
                    <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </section>
</main>
</body>
</html>