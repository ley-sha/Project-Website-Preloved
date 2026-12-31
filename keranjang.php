<?php
session_start();
require_once "koneksi.php";

// Pastikan pengguna sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = (int) $_SESSION['id_user'];
$pesan = "";

// Fungsi untuk mengamankan teks
function aman($teks) {
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}

// ===============================
// TAMBAH PRODUK KE KERANJANG
// ===============================
if (isset($_GET['tambah'])) {
    $id_produk = (int) $_GET['tambah'];

    // Cek produk dan stok
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT stok FROM produk WHERE id_produk = ?"
    );
    mysqli_stmt_bind_param($stmt, "i", $id_produk);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $produk = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($stmt);

    if ($produk && $produk['stok'] > 0) {

        // Cek apakah produk sudah ada di keranjang
        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT jumlah FROM keranjang
             WHERE id_user = ? AND id_produk = ?"
        );
        mysqli_stmt_bind_param($stmt, "ii", $id_user, $id_produk);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        $data = mysqli_fetch_assoc($hasil);
        mysqli_stmt_close($stmt);

        if ($data) {
            if ($data['jumlah'] < $produk['stok']) {
                $stmt = mysqli_prepare(
                    $koneksi,
                    "UPDATE keranjang
                     SET jumlah = jumlah + 1
                     WHERE id_user = ? AND id_produk = ?"
                );
                mysqli_stmt_bind_param($stmt, "ii", $id_user, $id_produk);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        } else {
            $stmt = mysqli_prepare(
                $koneksi,
                "INSERT INTO keranjang (id_user, id_produk, jumlah)
                 VALUES (?, ?, 1)"
            );
            mysqli_stmt_bind_param($stmt, "ii", $id_user, $id_produk);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }

    header("Location: keranjang.php");
    exit;
}

// ===============================
// UPDATE JUMLAH PRODUK
// ===============================
if (isset($_POST['update'])) {

    if (isset($_POST['jumlah']) && is_array($_POST['jumlah'])) {

        foreach ($_POST['jumlah'] as $id_produk => $jumlah) {

            $id_produk = (int) $id_produk;
            $jumlah = (int) $jumlah;

            if ($jumlah < 1) {
                $jumlah = 1;
            }

            // Ambil stok produk
            $stmt = mysqli_prepare(
                $koneksi,
                "SELECT stok FROM produk WHERE id_produk = ?"
            );
            mysqli_stmt_bind_param($stmt, "i", $id_produk);
            mysqli_stmt_execute($stmt);
            $hasil = mysqli_stmt_get_result($stmt);
            $produk = mysqli_fetch_assoc($hasil);
            mysqli_stmt_close($stmt);

            if ($produk) {
                if ($jumlah > $produk['stok']) {
                    $jumlah = (int) $produk['stok'];
                }

                if ($jumlah > 0) {
                    $stmt = mysqli_prepare(
                        $koneksi,
                        "UPDATE keranjang
                         SET jumlah = ?
                         WHERE id_user = ? AND id_produk = ?"
                    );
                    mysqli_stmt_bind_param(
                        $stmt,
                        "iii",
                        $jumlah,
                        $id_user,
                        $id_produk
                    );
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                }
            }
        }
    }

    header("Location: keranjang.php");
    exit;
}

// ===============================
// HAPUS PRODUK DARI KERANJANG
// ===============================
if (isset($_GET['hapus'])) {

    $id_produk = (int) $_GET['hapus'];

    $stmt = mysqli_prepare(
        $koneksi,
        "DELETE FROM keranjang
         WHERE id_user = ? AND id_produk = ?"
    );

    mysqli_stmt_bind_param($stmt, "ii", $id_user, $id_produk);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: keranjang.php");
    exit;
}

// ===============================
// AMBIL DATA KERANJANG
// ===============================
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT
        produk.id_produk,
        produk.nama_produk,
        produk.harga,
        produk.foto_produk,
        produk.stok,
        keranjang.jumlah
     FROM keranjang
     INNER JOIN produk
        ON keranjang.id_produk = produk.id_produk
     WHERE keranjang.id_user = ?
     ORDER BY produk.id_produk DESC"
);

mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

$daftar_keranjang = [];
$total_harga = 0;

while ($row = mysqli_fetch_assoc($hasil)) {
    $daftar_keranjang[] = $row;
    $total_harga += $row['harga'] * $row['jumlah'];
}

mysqli_stmt_close($stmt);

$jumlah_item = count($daftar_keranjang);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja | SeaLoved Store</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #fff8f8;
            color: #333;
        }

        header {
            background: #7b263d;
            padding: 18px 8%;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h2 {
            font-size: 23px;
        }

        nav {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        nav a:hover {
            color: #f1d8c8;
        }

        .container {
            width: 85%;
            max-width: 1100px;
            margin: 45px auto;
        }

        .judul {
            margin-bottom: 25px;
        }

        .judul h1 {
            color: #7b263d;
            margin-bottom: 8px;
        }

        .judul p {
            color: #777;
        }

        .keranjang-box {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.06);
        }

        .item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 18px 0;
            border-bottom: 1px solid #eee;
            flex-wrap: wrap;
        }

        .item img {
            width: 105px;
            height: 105px;
            object-fit: cover;
            border-radius: 9px;
            background: #f5eeee;
        }

        .detail {
            flex: 1;
            min-width: 150px;
        }

        .detail h3 {
            color: #572235;
            margin-bottom: 8px;
        }

        .harga {
            color: #8b304c;
            font-weight: bold;
        }

        .jumlah {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 12px;
        }

        .jumlah input {
            width: 65px;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .hapus {
            color: #c0392b;
            text-decoration: none;
            font-size: 14px;
        }

        .hapus:hover {
            text-decoration: underline;
        }

        .subtotal {
            font-weight: bold;
            color: #7b263d;
            min-width: 130px;
        }

        .total {
            text-align: right;
            padding-top: 25px;
            font-size: 19px;
            color: #7b263d;
        }

        .total strong {
            font-size: 23px;
        }

        .tombol {
            display: inline-block;
            padding: 11px 18px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            margin-top: 20px;
        }

        .btn-update {
            background: #e9d5c7;
            color: #572235;
        }

        .btn-belanja {
            background: #7b263d;
            color: white;
        }

        .btn-checkout {
            background: #7b263d;
            color: white;
            margin-left: 8px;
        }

        .kosong {
            text-align: center;
            padding: 50px 15px;
        }

        .kosong h2 {
            color: #7b263d;
            margin-bottom: 12px;
        }

        .kosong p {
            color: #777;
        }

        footer {
            background: #7b263d;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 60px;
        }

        @media (max-width: 600px) {
            .container {
                width: 92%;
            }

            .keranjang-box {
                padding: 15px;
            }

            .item {
                gap: 12px;
            }

            .item img {
                width: 85px;
                height: 85px;
            }

            .subtotal {
                width: 100%;
            }

            .total {
                text-align: left;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>SeaLoved Store</h2>

    <nav>
        <a href="index.php">Beranda</a>
        <a href="produk.php">Produk</a>
        <a href="kategori.php">Kategori</a>
        <a href="tentang.php">Tentang Kami</a>
        <a href="keranjang.php">Keranjang (<?= $jumlah_item ?>)</a>
    </nav>
</header>

<div class="container">

    <div class="judul">
        <h1>Keranjang Belanja</h1>
        <p>Produk pilihanmu tersimpan di sini.</p>
    </div>

    <div class="keranjang-box">

        <?php if (empty($daftar_keranjang)): ?>

            <div class="kosong">
                <h2>Keranjang Masih Kosong</h2>
                <p>Yuk, temukan produk preloved favoritmu!</p>

                <a href="produk.php" class="tombol btn-belanja">
                    Mulai Belanja
                </a>
            </div>

        <?php else: ?>

            <form method="POST" action="keranjang.php">

                <?php foreach ($daftar_keranjang as $item): ?>

                    <div class="item">

                        <?php
                        $foto = !empty($item['foto_produk'])
                            ? "img/" . $item['foto_produk']
                            : "";
                        ?>

                        <?php if ($foto): ?>
                            <img
                                src="<?= aman($foto) ?>"
                                alt="<?= aman($item['nama_produk']) ?>"
                            >
                        <?php else: ?>
                            <img src="img/default.png" alt="Foto produk">
                        <?php endif; ?>

                        <div class="detail">

                            <h3><?= aman($item['nama_produk']) ?></h3>

                            <p class="harga">
                                Rp <?= number_format($item['harga'], 0, ',', '.') ?>
                            </p>

                            <div class="jumlah">
                                <label>Jumlah:</label>

                                <input
                                    type="number"
                                    name="jumlah[<?= (int)$item['id_produk'] ?>]"
                                    value="<?= (int)$item['jumlah'] ?>"
                                    min="1"
                                    max="<?= (int)$item['stok'] ?>"
                                    required
                                >
                            </div>

                            <br>

                            <a
                                href="keranjang.php?hapus=<?= (int)$item['id_produk'] ?>"
                                class="hapus"
                                onclick="return confirm('Yakin ingin menghapus produk ini?')"
                            >
                                Hapus produk
                            </a>

                        </div>

                        <div class="subtotal">
                            Rp <?= number_format(
                                $item['harga'] * $item['jumlah'],
                                0,
                                ',',
                                '.'
                            ) ?>
                        </div>

                    </div>

                <?php endforeach; ?>

                <button
                    type="submit"
                    name="update"
                    class="tombol btn-update"
                >
                    Perbarui Keranjang
                </button>

            </form>

            <div class="total">
                <p>Total Belanja</p>

                <strong>
                    Rp <?= number_format($total_harga, 0, ',', '.') ?>
                </strong>
            </div>

            <a href="produk.php" class="tombol btn-belanja">
                Lanjut Belanja
            </a>

            <a href="checkout.php" class="tombol btn-checkout">
                Checkout
            </a>

        <?php endif; ?>

    </div>

</div>

<footer>
    <p>&copy; <?= date('Y') ?> SeaLoved Store. All Rights Reserved.</p>
</footer>

</body>
</html>
