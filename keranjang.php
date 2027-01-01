<?php
session_start();
require_once "koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = (int) $_SESSION['id_user'];

function aman($teks) {
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}

// TAMBAH PRODUK
if (isset($_GET['tambah'])) {

    $id_produk = (int) $_GET['tambah'];

    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT stok FROM produk WHERE id_produk = ?"
    );

    if (!$stmt) {
        die("Query produk gagal: " . mysqli_error($koneksi));
    }

    mysqli_stmt_bind_param($stmt, "i", $id_produk);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $produk = mysqli_fetch_assoc($hasil);

    mysqli_stmt_close($stmt);

    if ($produk && $produk['stok'] > 0) {

        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT jumlah FROM keranjang
             WHERE id_user = ? AND id_produk = ?"
        );

        if (!$stmt) {
            die("Query keranjang gagal: " . mysqli_error($koneksi));
        }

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

// UPDATE JUMLAH
if (isset($_POST['update'])) {

    if (isset($_POST['jumlah']) && is_array($_POST['jumlah'])) {

        foreach ($_POST['jumlah'] as $id_produk => $jumlah) {

            $id_produk = (int) $id_produk;
            $jumlah = (int) $jumlah;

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

                if ($jumlah < 1) {
                    $jumlah = 1;
                }

                if ($jumlah > $produk['stok']) {
                    $jumlah = (int) $produk['stok'];
                }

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

    header("Location: keranjang.php");
    exit;
}

// HAPUS PRODUK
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

// AMBIL DATA KERANJANG
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT
        p.id_produk,
        p.nama_produk,
        p.harga,
        p.foto_produk,
        p.stok,
        k.jumlah
     FROM keranjang k
     INNER JOIN produk p
        ON k.id_produk = p.id_produk
     WHERE k.id_user = ?
     ORDER BY p.id_produk DESC"
);

if (!$stmt) {
    die("Gagal mengambil keranjang: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);

$daftar_keranjang = [];
$total_harga = 0;
$jumlah_item = 0;

while ($row = mysqli_fetch_assoc($hasil)) {

    $daftar_keranjang[] = $row;

    $total_harga += $row['harga'] * $row['jumlah'];

    $jumlah_item += $row['jumlah'];
}

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Keranjang Belanja | SeaLoved Store</title>

    <style>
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

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--pink-pale);
            color: var(--text);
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
            color: var(--pink-dark);
            font-size: 30px;
            margin-bottom: 8px;
        }

        .judul p {
            color: var(--muted);
        }

        .keranjang-box {
            background: var(--white);
            border-radius: 14px;
            padding: 25px;
            box-shadow: var(--shadow);
        }

        .item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 20px 0;
            border-bottom: 1px solid var(--pink-soft);
            flex-wrap: wrap;
        }

        .item img {
            width: 110px;
            height: 110px;
            object-fit: cover;
            border-radius: 10px;
            background: var(--pink-soft);
        }

        .detail {
            flex: 1;
            min-width: 150px;
        }

        .detail h3 {
            color: var(--text);
            margin-bottom: 9px;
            font-size: 18px;
        }

        .harga {
            color: var(--pink-dark);
            font-weight: bold;
        }

        .jumlah {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 13px;
        }

        .jumlah input {
            width: 65px;
            padding: 9px;
            border: 1px solid #efc4d2;
            border-radius: 6px;
            outline: none;
        }

        .jumlah input:focus {
            border-color: var(--pink);
        }

        .hapus {
            display: inline-block;
            margin-top: 12px;
            color: #d9536f;
            text-decoration: none;
            font-size: 14px;
        }

        .hapus:hover {
            text-decoration: underline;
        }

        .subtotal {
            font-weight: bold;
            color: var(--pink-dark);
            min-width: 140px;
        }

        .total {
            text-align: right;
            padding-top: 25px;
            font-size: 18px;
            color: var(--text);
        }

        .total strong {
            display: block;
            margin-top: 8px;
            font-size: 25px;
            color: var(--pink-dark);
        }

        .tombol {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            margin-top: 20px;
            transition: .2s;
        }

        .btn-update {
            background: var(--pink-soft);
            color: var(--text);
        }

        .btn-update:hover {
            background: #f8d4e0;
        }

        .btn-belanja,
        .btn-checkout {
            background: var(--pink-dark);
            color: var(--white);
        }

        .btn-belanja:hover,
        .btn-checkout:hover {
            background: var(--pink);
        }

        .btn-checkout {
            margin-left: 8px;
        }

        .kosong {
            text-align: center;
            padding: 55px 15px;
        }

        .kosong h2 {
            color: var(--pink-dark);
            margin-bottom: 12px;
        }

        .kosong p {
            color: var(--muted);
        }

        @media (max-width: 600px) {
            .container {
                width: 92%;
                margin-top: 30px;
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

            .btn-checkout {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="judul">
        <h1>Keranjang Belanja</h1>
        <p>Produk pilihanmu tersimpan di sini.</p>
    </div>

    <div class="keranjang-box">

        <?php if (empty($daftar_keranjang)): ?>

            <div class="kosong">

                <h2>Keranjang Masih Kosong ♡</h2>

                <p>
                    Yuk, temukan produk preloved favoritmu!
                </p>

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

                            <img
                                src="img/default.png"
                                alt="Foto produk"
                            >

                        <?php endif; ?>

                        <div class="detail">

                            <h3>
                                <?= aman($item['nama_produk']) ?>
                            </h3>

                            <p class="harga">
                                Rp <?= number_format(
                                    $item['harga'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>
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
                    Rp <?= number_format(
                        $total_harga,
                        0,
                        ',',
                        '.'
                    ) ?>
                </strong>

            </div>

            <a href="produk.php" class="tombol btn-belanja">
                Lanjut Belanja
            </a>

            <a href="checkout_keranjang.php" class="tombol btn-checkout">
                Checkout
            </a>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
