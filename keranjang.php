<?php
session_start();
include 'koneksi.php';

// Membuat keranjang jika belum ada
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// Mengubah jumlah barang
if (isset($_POST['update'])) {
    $id = (int) $_POST['id_produk'];
    $jumlah = (int) $_POST['jumlah'];

    if (isset($_SESSION['keranjang'][$id])) {
        if ($jumlah > 0) {
            $_SESSION['keranjang'][$id] = $jumlah;
        } else {
            unset($_SESSION['keranjang'][$id]);
        }
    }

    header("Location: keranjang.php");
    exit;
}

// Menghapus barang
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    unset($_SESSION['keranjang'][$id]);

    header("Location: keranjang.php");
    exit;
}

$total = 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - SeaLoved Store</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff5f8;
            margin: 0;
            color: #444;
        }

        nav {
            background: #f5c6d6;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav h2 {
            color: #8b3d5b;
            margin: 0;
        }

        nav a {
            text-decoration: none;
            color: #71334c;
            margin-left: 15px;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 3px 10px #ead5dd;
        }

        h2 {
            color: #b45c7e;
        }

        .barang {
            display: flex;
            align-items: center;
            gap: 20px;
            border-bottom: 1px solid #eee;
            padding: 20px 0;
        }

        .barang img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
        }

        .detail {
            flex: 1;
        }

        input[type=number] {
            width: 60px;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        button, .hapus, .checkout {
            padding: 9px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        button {
            background: #d98ba8;
            color: white;
        }

        .hapus {
            background: #e57373;
            color: white;
        }

        .checkout {
            background: #b45c7e;
            color: white;
        }

        .total {
            text-align: right;
            margin-top: 25px;
            color: #8b3d5b;
        }

        .kosong {
            text-align: center;
            padding: 40px;
        }

        footer {
            text-align: center;
            background: #f5c6d6;
            padding: 18px;
            color: #71334c;
            margin-top: 50px;
        }
    </style>
</head>

<body>

<nav>
    <h2>SeaLoved Store</h2>

    <div>
        <a href="index.php">Beranda</a>
        <a href="produk.php">Produk</a>
        <a href="keranjang.php">Keranjang</a>
    </div>
</nav>

<div class="container">

    <h2>Keranjang Belanja</h2>

    <?php if (empty($_SESSION['keranjang'])) { ?>

        <div class="kosong">
            <h3>Keranjang masih kosong</h3>
            <p>Yuk, cari barang preloved favoritmu!</p>
            <a href="produk.php" class="checkout">
                Belanja Sekarang
            </a>
        </div>

    <?php } else { ?>

        <?php
        foreach ($_SESSION['keranjang'] as $id => $jumlah) {

            $id = (int) $id;

            $query = mysqli_query($koneksi,
                "SELECT * FROM produk WHERE id_produk = $id"
            );

            $produk = mysqli_fetch_assoc($query);

            if (!$produk) {
                unset($_SESSION['keranjang'][$id]);
                continue;
            }

            $subtotal = $produk['harga'] * $jumlah;
            $total += $subtotal;
        ?>

        <div class="barang">

            <img src="uploads/<?php echo htmlspecialchars($produk['gambar']); ?>"
                 alt="Foto Barang">

            <div class="detail">
                <h3>
                    <?php echo htmlspecialchars($produk['nama_produk']); ?>
                </h3>

                <p>
                    Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?>
                </p>

                <p>
                    Subtotal:
                    Rp <?php echo number_format($subtotal, 0, ',', '.'); ?>
                </p>

                <form method="POST">
                    <input type="hidden" name="id_produk"
                           value="<?php echo $id; ?>">

                    <input type="number" name="jumlah"
                           value="<?php echo $jumlah; ?>"
                           min="0" max="<?php echo $produk['stok']; ?>">

                    <button type="submit" name="update">
                        Update
                    </button>
                </form>

                <br>

                <a href="keranjang.php?hapus=<?php echo $id; ?>"
                   class="hapus"
                   onclick="return confirm('Hapus barang ini?')">
                    Hapus
                </a>
            </div>

        </div>

        <?php } ?>

        <div class="total">
            <h3>
                Total Belanja:
                Rp <?php echo number_format($total, 0, ',', '.'); ?>
            </h3>

            <a href="produk.php" class="checkout">
                Lanjut Belanja
            </a>

            <a href="checkout.php" class="checkout">
                Checkout
            </a>
        </div>

    <?php } ?>

</div>

<footer>
    &copy; 2026 SeaLoved Store. All Rights Reserved.
</footer>

</body>
</html>
