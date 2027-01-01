<?php
session_start();
require_once "koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = (int) $_SESSION['id_user'];

$query = mysqli_prepare($koneksi, "
    SELECT
        p.id_produk,
        p.nama_produk,
        p.harga,
        p.foto_produk,
        p.ukuran,
        p.stok,
        p.status_produk,
        k.jumlah
    FROM keranjang k
    INNER JOIN produk p
        ON k.id_produk = p.id_produk
    WHERE k.id_user = ?
");

mysqli_stmt_bind_param($query, "i", $id_user);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);

$daftar_produk = [];
$total_harga = 0;
$ada_masalah = false;

while ($row = mysqli_fetch_assoc($result)) {

    $subtotal = $row['harga'] * $row['jumlah'];
    $row['subtotal'] = $subtotal;

    $daftar_produk[] = $row;
    $total_harga += $subtotal;

    if (
        $row['status_produk'] !== 'Tersedia' ||
        $row['stok'] < $row['jumlah']
    ) {
        $ada_masalah = true;
    }
}

mysqli_stmt_close($query);

if (empty($daftar_produk)) {
    header("Location: keranjang.php");
    exit;
}

function aman($teks) {
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout | SeaLoved Store</title>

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

        header {
            background: var(--white);
            padding: 20px 8%;
            box-shadow: var(--shadow);
        }

        header h2 {
            color: var(--pink-dark);
            font-size: 24px;
        }

        .container {
            width: 85%;
            max-width: 1000px;
            margin: 40px auto;
        }

        .judul {
            margin-bottom: 25px;
        }

        .judul h1 {
            color: var(--pink-dark);
            margin-bottom: 8px;
        }

        .judul p {
            color: var(--muted);
        }

        .checkout-box {
            background: var(--white);
            padding: 28px;
            border-radius: 12px;
            box-shadow: var(--shadow);
        }

        .checkout-box h2 {
            color: var(--text);
            margin-bottom: 15px;
        }

        .product-info {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 20px 0;
            border-bottom: 1px solid var(--pink-soft);
            flex-wrap: wrap;
        }

        .product-info img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 9px;
            background: var(--pink-pale);
        }

        .detail {
            flex: 1;
            min-width: 150px;
        }

        .detail h3 {
            color: var(--text);
            margin-bottom: 8px;
        }

        .detail p {
            color: var(--muted);
            margin: 5px 0;
            font-size: 14px;
        }

        .subtotal {
            font-weight: bold;
            color: var(--pink-dark);
            min-width: 130px;
        }

        .total {
            text-align: right;
            margin-top: 25px;
            padding: 20px 0;
            color: var(--text);
            border-top: 1px solid var(--pink-soft);
        }

        .total p {
            color: var(--muted);
            margin-bottom: 5px;
        }

        .total strong {
            font-size: 24px;
            color: var(--pink-dark);
        }

        .pembayaran {
            margin-top: 20px;
        }

        .pembayaran label {
            display: block;
            font-weight: bold;
            margin-bottom: 10px;
            color: var(--text);
        }

        .pembayaran select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ead5dc;
            border-radius: 7px;
            font-size: 14px;
            color: var(--text);
            background: var(--white);
            outline: none;
        }

        .pembayaran select:focus {
            border-color: var(--pink);
            box-shadow: 0 0 0 3px var(--pink-soft);
        }

        .peringatan {
            background: var(--pink-soft);
            color: var(--pink-dark);
            padding: 13px;
            border-radius: 7px;
            margin: 15px 0;
            font-size: 14px;
        }

        .tombol {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            margin-top: 20px;
            transition: .3s ease;
        }

        .btn-checkout {
            background: var(--pink);
            color: var(--white);
        }

        .btn-checkout:hover {
            background: var(--pink-dark);
            transform: translateY(-2px);
        }

        .btn-kembali {
            background: var(--pink-soft);
            color: var(--pink-dark);
            margin-right: 8px;
        }

        .btn-kembali:hover {
            background: #f8d5e1;
            transform: translateY(-2px);
        }

        button:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
        }

        @media (max-width: 600px) {
            .container {
                width: 92%;
            }

            .checkout-box {
                padding: 18px;
            }

            .product-info {
                gap: 12px;
            }

            .product-info img {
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
    <h2>♡ SeaLoved Store</h2>
</header>

<div class="container">

    <div class="judul">
        <h1>Checkout Pesanan</h1>
        <p>Periksa kembali produk yang ingin kamu beli.</p>
    </div>

    <div class="checkout-box">

        <h2>Daftar Produk</h2>

        <?php foreach ($daftar_produk as $produk): ?>

            <div class="product-info">

                <?php
                $foto = !empty($produk['foto_produk'])
                    ? "img/" . $produk['foto_produk']
                    : "img/default.png";
                ?>

                <img
                    src="<?= aman($foto) ?>"
                    alt="<?= aman($produk['nama_produk']) ?>"
                >

                <div class="detail">

                    <h3>
                        <?= aman($produk['nama_produk']) ?>
                    </h3>

                    <p>
                        Ukuran: <?= aman($produk['ukuran']) ?>
                    </p>

                    <p>
                        Harga: Rp
                        <?= number_format($produk['harga'], 0, ',', '.') ?>
                    </p>

                    <p>
                        Jumlah: <?= (int) $produk['jumlah'] ?>
                    </p>

                    <p>
                        Stok tersedia: <?= (int) $produk['stok'] ?>
                    </p>

                    <?php if (
                        $produk['status_produk'] !== 'Tersedia' ||
                        $produk['stok'] < $produk['jumlah']
                    ): ?>
                        <p>
                            Produk tidak tersedia atau stok tidak mencukupi.
                        </p>
                    <?php endif; ?>

                </div>

                <div class="subtotal">
                    Rp <?= number_format(
                        $produk['subtotal'],
                        0, ',', '.'
                    ) ?>
                </div>

            </div>

        <?php endforeach; ?>

        <div class="total">

            <p>Total Belanja</p>

            <strong>
                Rp <?= number_format($total_harga, 0, ',', '.') ?>
            </strong>

        </div>

        <?php if ($ada_masalah): ?>

            <div class="peringatan">
                Ada produk yang stoknya tidak mencukupi atau sudah habis.
                Silakan kembali ke keranjang dan periksa produk tersebut.
            </div>

        <?php endif; ?>

        <form action="proses_co_keranjang.php" method="POST">

            <div class="pembayaran">

                <label>Metode Pembayaran:</label>

                <select name="metode_pembayaran" required>
                    <option value="">-- Pilih Pembayaran --</option>
                    <option value="Transfer Bank">Transfer Bank</option>
                    <option value="QRIS">QRIS</option>
                    <option value="COD">COD</option>
                </select>

            </div>

            <a href="keranjang.php" class="tombol btn-kembali">
                Kembali ke Keranjang
            </a>

            <button
                type="submit"
                class="tombol btn-checkout"
                <?= $ada_masalah ? 'disabled' : '' ?>
            >
                Konfirmasi Pesanan
            </button>

        </form>

    </div>

</div>

</body>
</html>
