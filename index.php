<?php
session_start();
require_once "koneksi.php";

if (!isset($_SESSION['email'])) {
    header ("Location: login.php");
    exit;
}
$kategori = mysqli_query($koneksi, "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC");

$produk = mysqli_query(
    $koneksi,
    "SELECT p.id_produk, p.nama_produk, p.deskripsi, p.ukuran, p.kondisi, p.harga, p.stok, 
    p.foto_produk, p.status_produk, k.id_kategori
    FROM produk p
    LEFT JOIN kategori k ON p.id_kategori = k.id_kategori
    WHERE p.stok > 0
    ORDER BY p.id_produk DESC
    LIMIT 4"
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
function ikonKategori($nama) {
    $nama = strtolower($nama);

    switch ($nama) {
        case 'pakaian':
            return '👕';

        case 'sepatu':
            return '👟';

        case 'tas':
            return '👜';

        case 'aksesoris':
            return '💍';

        default:
            return '🛍️';
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sealoved Store | Your One-Stop Shop for Pre-Loved Treasures</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
       .category-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: flex-start;
            gap: 32px;
        }
        .category-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            text-align: center;
            text-decoration: none;
            width: 140px;
        }
        .category-circle {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            flex-shrink: 0;
        }
        .category-label {
            display: block;
            width: 100%;
            text-align: center;
            margin: 0;
            padding: 0;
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

    <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">☰</button>
    <nav class="nav" id="navMenu">
        <a class="active" href="index.php">Beranda</a>
        <a href="produk.php">Produk</a>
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
                    <img src="img/user.png" alt="Profil"></a>
            <?php else: ?>
                <a class="user-link" href="login.php" aria-label="Login">
                    <img src="img/user.png" alt="Login">
                </a>
        <?php endif; ?>
    </div>
 </header>  

 <main>
    <section class="hero">
        <div class="hero-content">
            <span class="eyebrow">Koleksi Terbaru</span>
             <h1>Belanja Preloved<br><span>Stylish &amp; Aesthetic</span></h1>
                <p>Barang bekas layak pakai, bersih, dan berkualitas dengan harga ramah di kantong</p>
                <div class="hero-buttons">
                    <a href="#produk" class="btn btn-primary">Belanja Sekarang <span>→</span></a>
                    <a href="#kategori" class="btn btn-outline">Lihat Kategori</a>
                </div>
        </div>
  
        <div class="hero-image">
            <img src="" alt="" onerror="this.style.display='none'">
            <div class="hero-photo-fallback">
                <div class="rack">
                    <span>♡</span><span>♡</span><span>♡</span><span>♡</span>
                </div>
                <div class="hero-items">
                    <div class="hero-cardigan">♡</div>
                    <div class="hero-bags">♡</div>
                    <div class="hero-shoes">⌁ ⌁</div>
                </div>
                <div class="sparkle sparkle-one">✦</div>
                <div class="sparkle sparkle-two">♥</div>
            </div>
        </div>  
    </section>
    <section class="category-section section-wrap" id="kategori">
        <div class="section-heading centered">
            <h2>Kategori</h2>
        </div>
        <div class="category-list">
            <?php if ($kategori && mysqli_num_rows($kategori) > 0): ?>
                    <?php while ($kat = mysqli_fetch_assoc($kategori)): ?>
                        <a class="category-item" href="kategori.php?kategori=<?= (int)$kat['id_kategori'] ?>">
                            <span class="category-circle"><?= e(ikonKategori($kat['nama_kategori'])) ?></span>
                            <span><?= e($kat['nama_kategori']) ?></span>
                        </a>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="empty-note">Kategori belum tersedia.</p>
            <?php endif; ?>
        </div>
    </section>

    <section class="product-section section-wrap" id="produk">
            <div class="section-heading">
                <div>
                    <h2>Produk Terlaris</h2>
                    <p>Pilihan preloved spesial untuk melengkapi gayamu.</p>
                </div>
                <a href="produk.php" class="see-all">Lihat Semua ›</a>
            </div>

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
                <?php else: ?>
                    <div class="empty-products">
                        <span>♡</span>
                        <h3>Produk belum tersedia</h3>
                        <p>Produk yang ditambahkan admin akan muncul di sini.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section class="benefits section-wrap" id="tentang">
            <div class="benefit">
                <div><h3>Kualitas Terjamin</h3><p>Barang sudah dicek kondisi</p></div>
            </div>
            <div class="benefit">
                <div><h3>Pengiriman Aman</h3><p>Diproses dengan hati-hati</p></div>
            </div>
            <div class="benefit">
                <div><h3>Pembayaran Mudah</h3><p>Transfer bank &amp; e-wallet</p></div>
            </div>
            <div class="benefit">
                <div><h3>Garansi Kepuasan</h3><p>7 hari pengembalian</p></div>
            </div>
        </section>
        
        <footer class="footer">
        <div class="footer-grid">
            <div class="footer-about">
                <a href="index.php" class="brand footer-brand">
                    <span class="brand-icon">♡</span>
                    <span class="brand-name">Sealoved<small>STORE</small></span>
                </a>
                <p>Toko preloved terpercaya dengan koleksi fashion berkualitas dan harga terjangkau.</p>
            </div>
            <div><h3>Menu</h3><a href="index.php">Beranda</a><a href="#produk">Produk</a><a href="#kategori">Kategori</a><a href="#tentang">Tentang Kami</a></div>
            <div><h3>Bantuan</h3><a href="#">Cara Belanja</a><a href="#">Pembayaran</a><a href="#">Pengiriman</a><a href="#">Kebijakan Pengembalian</a></div>
            <div class="newsletter"><h3>Ikuti Kami</h3><p>Dapatkan update produk terbaru dan promo di sosial media kami!</p>
                <a class="socials" href="#link-instagram">
                    <img src="img/instagram.png" alt="Instagram"></a>
            </div>
        </div>
        <div class="copyright">© <?= date('Y') ?> Sealoved Store. All rights reserved.</div>
    </footer>

<script>
const menuToggle = document.getElementById('menuToggle');
const navMenu = document.getElementById('navMenu');
menuToggle.addEventListener('click', () => navMenu.classList.toggle('show'));
</script>
</body>
</main>
</body>
</html>