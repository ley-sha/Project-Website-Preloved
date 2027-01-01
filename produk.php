<?php
session_start();
require_once "koneksi.php";

$id_kategori = isset($_GET['kategori'])
    ? (int) $_GET['kategori']
    : 0;

$search = isset($_GET['search'])
    ? trim($_GET['search'])
    : '';

$kategori = mysqli_query(
    $koneksi,
    "SELECT id_kategori, nama_kategori
    FROM kategori
    ORDER BY nama_kategori ASC"
);

$sql = "SELECT
    p.id_produk,
    p.nama_produk,
    p.deskripsi,
    p.ukuran,
    p.kondisi,
    p.harga,
    p.stok,
    p.foto_produk,
    p.status_produk,
    p.id_kategori,
    k.nama_kategori
    FROM produk p
    LEFT JOIN kategori k ON p.id_kategori = k.id_kategori
    WHERE p.stok > 0";

if ($id_kategori > 0) {
    $sql .= " AND p.id_kategori = $id_kategori";
}

if ($search !== '') {
    $search_aman = mysqli_real_escape_string($koneksi, $search);

    $sql .= " AND (
        p.nama_produk LIKE '%$search_aman%'
        OR p.deskripsi LIKE '%$search_aman%'
        OR k.nama_kategori LIKE '%$search_aman%'
    )";
}

$sql .= " ORDER BY p.id_produk DESC";

$produk = mysqli_query($koneksi, $sql);

$jumlah_keranjang = 0;

if (isset($_SESSION['id_user'])) {
    $id_user = (int) $_SESSION['id_user'];

    $q_keranjang = mysqli_query(
        $koneksi,
        "SELECT COUNT(*) AS total
        FROM keranjang
        WHERE id_user = $id_user"
    );

    if ($q_keranjang) {
        $data_keranjang = mysqli_fetch_assoc($q_keranjang);
        $jumlah_keranjang = (int) $data_keranjang['total'];
    }
}

$nama_kategori = '';

if ($id_kategori > 0) {
    $q_nama = mysqli_query(
        $koneksi,
        "SELECT nama_kategori
        FROM kategori
        WHERE id_kategori = $id_kategori"
    );

    if ($q_nama && mysqli_num_rows($q_nama) > 0) {
        $data_nama = mysqli_fetch_assoc($q_nama);
        $nama_kategori = $data_nama['nama_kategori'];
    }
}

function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">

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

    <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">
        ☰
    </button>

    <nav class="nav" id="navMenu">
        <a href="index.php">Beranda</a>
        <a class="active" href="produk.php">Produk</a>
        <a href="kategori.php">Kategori</a>
        <a href="tentang.php">Tentang</a>

        <a href="logout.php"
           onclick="return confirm('Yakin ingin logout dari Sealoved Store?')">
            Logout
        </a>
    </nav>

    <form class="search-form" action="produk.php" method="get">

        <?php if ($id_kategori > 0): ?>
            <input type="hidden" name="kategori" value="<?= $id_kategori ?>">
        <?php endif; ?>

        <input
            type="search"
            name="search"
            placeholder="Cari produk . . ."
            value="<?= e($search) ?>"
        >

        <button type="submit" aria-label="Search">
            ⌕
        </button>

    </form>

    <div class="header-actions">

        <a class="cart-link" href="keranjang.php" aria-label="Keranjang">
            🛒
            <span class="cart-count">
                <?= $jumlah_keranjang ?>
            </span>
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

    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'Admin'): ?>

        <section class="admin-section">

            <div class="btn-admin">
                <a href="data-produk.php">Tampil Data Produk</a>
                <a href="tambahbarang.php">Tambah Produk</a>
            </div>

        </section>

    <?php endif; ?>

    <section class="product-section">

        <?php if ($id_kategori > 0): ?>

            <div style="text-align:center; margin-bottom:25px;">

                <h2 style="color:#56323d;">
                    Kategori:
                    <?= e($nama_kategori ?: 'Tidak ditemukan') ?>
                </h2>

                <a href="produk.php"
                   style="color:#cf4f7c; text-decoration:none;">
                    Lihat Semua Produk
                </a>

            </div>

        <?php elseif ($search !== ''): ?>

            <div style="text-align:center; margin-bottom:25px;">
                <h2 style="color:#56323d;">
                    Hasil pencarian: <?= e($search) ?>
                </h2>
            </div>

        <?php endif; ?>

        <div class="product-grid">

            <?php if ($produk && mysqli_num_rows($produk) > 0): ?>

                <?php while ($item = mysqli_fetch_assoc($produk)): ?>

                    <article class="product-card">

                        <a href="detail_produk.php?id=<?= (int)$item['id_produk'] ?>"
                           class="product-image">

                            <?php if (!empty($item['foto_produk'])): ?>

                                <img
                                    src="img/<?= e($item['foto_produk']) ?>"
                                    alt="<?= e($item['nama_produk']) ?>"
                                >

                            <?php else: ?>

                                <div class="product-placeholder">
                                    <span>♡</span>
                                    <small>PRELOVED FIND</small>
                                </div>

                            <?php endif; ?>

                            <span class="condition">
                                <?= e($item['kondisi']) ?>
                            </span>

                            <button class="favorite"
                                    type="button"
                                    aria-label="Favorit">
                                ♡
                            </button>

                        </a>

                        <div class="product-info">

                            <h3>
                                <?= e($item['nama_produk']) ?>
                            </h3>

                            <p>
                                Deskripsi:
                                <?= e($item['deskripsi'] ?: '-') ?>
                            </p>

                            <p>
                                Ukuran:
                                <?= e($item['ukuran'] ?: '-') ?>
                            </p>

                            <div class="price-row">

                                <strong>
                                    <?= 'Rp ' . number_format(
                                        (float)$item['harga'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </strong>

                                <span class="stock">
                                    Stok: <?= (int)$item['stok'] ?>
                                </span>

                            </div>

                            <div class="product-buttons">

                                <a href="checkout.php?id=<?= (int)$item['id_produk'] ?>"
                                   class="product-buy">
                                    Beli Sekarang
                                </a>

                                <a href="keranjang.php?tambah=<?= (int)$item['id_produk'] ?>"
                                   class="add-cart">
                                    Masukkan Keranjang
                                </a>

                            </div>

                        </div>

                    </article>

                <?php endwhile; ?>

            <?php else: ?>

                <div style="width:100%; text-align:center; padding:40px 20px;">

                    <h3 style="color:#56323d;">
                        Produk belum tersedia
                    </h3>

                    <p style="color:#8a7078; margin:10px 0 20px;">
                        <?php if ($id_kategori > 0): ?>
                            Belum ada produk dalam kategori ini.
                        <?php elseif ($search !== ''): ?>
                            Produk yang kamu cari tidak ditemukan.
                        <?php else: ?>
                            Belum ada produk yang tersedia saat ini.
                        <?php endif; ?>
                    </p>

                    <a href="produk.php"
                       style="
                           display:inline-block;
                           padding:10px 22px;
                           background:#e76591;
                           color:white;
                           text-decoration:none;
                           border-radius:20px;
                       ">
                        Lihat Semua Produk
                    </a>

                </div>

            <?php endif; ?>

        </div>

    </section>

</main>
<script>
const menuToggle = document.getElementById('menuToggle');
const navMenu = document.getElementById('navMenu');

if (menuToggle && navMenu) {
    menuToggle.addEventListener('click', function () {
        navMenu.classList.toggle('show');
    });
}
</script>

</body>
</html>
