<?php 

session_start();
require_once "koneksi.php";

$id = (int) ($_GET['id'] ?? 0);

$query = mysqli_prepare($koneksi,
"SELECT * FROM produk WHERE id_produk = ? AND status_produk = 'Tersedia'"
);

mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$produk = mysqli_fetch_assoc($result);

if (!$produk) {
    die("Produk tidak tersedia.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="css/checkout.css">
</head>
<body>
    <h1>Checkout Produk</h1>

    <div class="checkout-product">
        <div class="product-image">
            <img src="img/<?= htmlspecialchars($produk['foto_produk']) ?>">
        </div>
        
        <div class="product-info">
            <h3><?= htmlspecialchars($produk['nama_produk']) ?></h3>
            <p class="desc"><?= htmlspecialchars($produk['deskripsi']) ?></p>
            <p>Ukuran: <?= $produk['ukuran'] ?></p>
            <p class="price">Harga: Rp <?= number_format($produk['harga'], 0, ',', '.') ?></p>
            <p>Stok: <?= $produk['stok'] ?></p>

            <form action="proses_checkout.php" method="POST">
                <input type="hidden" name="id_produk"
                    value="<?=  $produk['id_produk']?>">
                <label>Jumlah:</label>
                <input type="number" name="jumlah"
                    value="1" min="1"
                    max="<?= $produk['stok'] ?>">
                <label>Metode Pembayaran:</label>
                    <select name="metode_pembayaran" required>
                        <option value="">-- Pilih Pembayaran --</option>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="QRIS">QRIS</option>
                        <option value="COD">COD</option>
                    </select>
                <button type="submit">Konfirmasi Pesanan</button>
            </form>
            <div class="button-back">
                <a href="index.php">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</body>
</html>