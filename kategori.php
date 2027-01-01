<?php
session_start();
require_once "koneksi.php";

// Ambil semua kategori beserta jumlah produknya
$query_kategori = mysqli_query(
    $koneksi,
    "SELECT
        k.id_kategori,
        k.nama_kategori,
        COUNT(p.id_produk) AS jumlah_produk
    FROM kategori k
    LEFT JOIN produk p
        ON k.id_kategori = p.id_kategori
        AND p.stok > 0
    GROUP BY k.id_kategori, k.nama_kategori
    ORDER BY k.nama_kategori ASC"
);

// Hitung jumlah keranjang
$jumlah_keranjang = 0;

if (isset($_SESSION['id_user'])) {
    $id_user = (int) $_SESSION['id_user'];

    $stmt_keranjang = mysqli_prepare(
        $koneksi,
        "SELECT COALESCE(SUM(jumlah), 0) AS total FROM keranjang WHERE id_user = ?"
    );

    if ($stmt_keranjang) {
        mysqli_stmt_bind_param($stmt_keranjang, "i", $id_user);
        mysqli_stmt_execute($stmt_keranjang);
        $res_keranjang = mysqli_stmt_get_result($stmt_keranjang);

        if ($res_keranjang && $data_keranjang = mysqli_fetch_assoc($res_keranjang)) {
            $jumlah_keranjang = (int) $data_keranjang['total'];
        }
        mysqli_stmt_close($stmt_keranjang);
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
    <title>Kategori - Sealoved Store</title>
    <link rel="stylesheet" href="css/produk.css">

    <style>
        .category-section {
            max-width: 1200px;
            margin: 45px auto;
            padding: 0 25px;
        }

        .category-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .category-heading h1 {
            color: #56323d;
            font-size: 30px;
            margin-bottom: 10px;
        }

        .category-heading p {
            color: #8a7078;
        }

        .category-grid {
            display: flex !important;
            flex-wrap: wrap !important;
            justify-content: center !important;
            gap: 28px !important;
        }

        .category-card {
            flex: 0 1 220px !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            text-align: center !important;
            text-decoration: none;
            background: #fff5f8;
            border: 1px solid #fde8ef;
            border-radius: 15px;
            padding: 35px 20px !important;
            color: #56323d;
            transition: .3s;
        }

        .category-card:hover {
            transform: translateY(-5px);
            background: #fde8ef;
            box-shadow: 0 5px 18px rgba(194, 104, 135, .10);
        }

        .category-icon {
            width: 100% !important;
            font-size: 38px;
            line-height: 1;
            text-align: center !important;
            margin: 0 auto 15px !important;
            padding: 0 !important;
        }

        .category-card h3 {
            width: 100% !important;
            font-size: 19px;
            text-align: center !important;
            margin: 0 auto 8px !important;
            padding: 0 !important;
        }

        .category-card p {
            width: 100% !important;
            color: #8a7078;
            font-size: 14px;
            text-align: center !important;
            margin: 0 auto !important;
            padding: 0 !important;
        }

        .all-category {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 25px;
            background: #e76591;
            color: white;
            text-decoration: none;
            border-radius: 25px;
        }

        .all-category:hover {
            background: #cf4f7c;
        }

        .empty-category {
            text-align: center;
            color: #8a7078;
            padding: 30px;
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
        <a href="index.php">Beranda</a>
        <a href="produk.php">Produk</a>
        <a class="active" href="kategori.php">Kategori</a>
        <a href="tentang.php">Tentang</a>
        <?php if (isset($_SESSION['id_user'])): ?>
            <a href="logout.php"
               onclick="return confirm('Yakin ingin logout dari Sealoved Store?')">Logout</a>
        <?php endif; ?>
    </nav>

    <form class="search-form" action="produk.php" method="get">
        <input type="search" name="search" placeholder="Cari produk . . .">
        <button type="submit" aria-label="Search">⌕</button>
    </form>

    <div class="header-actions">
        <a class="cart-link" href="keranjang.php" aria-label="Keranjang">
            🛒 <span class="cart-count"><?= $jumlah_keranjang ?></span>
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
    <section class="category-section">

        <div class="category-heading">
            <h1>Kategori Produk</h1>
            <p>Pilih kategori untuk menemukan preloved favoritmu ♡</p>

            <a href="produk.php" class="all-category">
                Lihat Semua Produk
            </a>
        </div>

        <div class="category-grid">

            <?php if ($query_kategori && mysqli_num_rows($query_kategori) > 0): ?>

                <?php while ($kategori = mysqli_fetch_assoc($query_kategori)): ?>

                    <a class="category-card"
                       href="produk.php?kategori=<?= (int) $kategori['id_kategori'] ?>">

                        <?php
                        $nama = strtolower((string) $kategori['nama_kategori']);

                        if (strpos($nama, 'baju') !== false || strpos($nama, 'pakaian') !== false) {
                            $ikon = '👕';
                        } elseif (strpos($nama, 'tas') !== false) {
                            $ikon = '👜';
                        } elseif (strpos($nama, 'sepatu') !== false) {
                            $ikon = '👟';
                        } elseif (strpos($nama, 'aksesoris') !== false || strpos($nama, 'aksesori') !== false) {
                            $ikon = '🧢';
                        } elseif (strpos($nama, 'perhiasan') !== false) {
                            $ikon = '💍';
                        } elseif (strpos($nama, 'jam') !== false) {
                            $ikon = '⌚';
                        } else {
                            $ikon = '♡';
                        }
                        ?>

                        <div class="category-icon">
                            <?= $ikon ?>
                        </div>

                        <h3><?= e($kategori['nama_kategori']) ?></h3>

                        <p>
                            <?= (int) $kategori['jumlah_produk'] ?> produk tersedia
                        </p>

                    </a>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="empty-category">
                    Belum ada kategori yang tersedia.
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