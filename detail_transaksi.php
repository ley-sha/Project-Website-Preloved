<?php

session_start();
require_once "koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
}

$id_user = (int) $_SESSION['id_user'];
$id_transaksi = (int) ($_GET['id'] ?? 0);

if ($id_transaksi <= 0) {
    die("ID transaksi tidak valid");
}

$query = mysqli_prepare($koneksi,
    "SELECT
        t.id_transaksi,
        t.tgl_transaksi,
        t.total_harga,
        t.metode_pembayaran,
        t.status_transaksi,
        u.nama_lengkap,
        d.nama_produk,
        d.harga_satuan,
        d.jumlah,
        d.subtotal,
        p.foto_produk
    FROM transaksi t 
    JOIN users u ON t.id_user = u.id_user
    JOIN detail_transaksi d ON t.id_transaksi = d.id_transaksi
    LEFT JOIN produk p ON d.id_produk = p.id_produk
    WHERE t.id_transaksi = ? AND t.id_user = ?"
);

if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param(
    $query,
    "ii",
    $id_transaksi,
    $id_user
);

mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);

if (mysqli_num_rows($result) == 0) {
    die("Transaksi tidak ditemukan.");
}

$transaksi = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi</title>
    <link rel="stylesheet" href="css/detail_transaksi.css">
</head>
<body>
    <div class="container">
        <h1>Detail Transaksi</h1>
        <p class="subtitle">Terima kasih sudah berbelanja di Sealoved Store!</p>

        <div class="transaction-info">
            <div>
                <span>ID Transaksi</span>
                <strong>#<?= $transaksi['id_transaksi'] ?></strong>
            </div>
            <div>
                <span>Tanggal Pembelian</span>
                <strong>
                    <?= date('d-m-Y H:i', strtotime($transaksi['tgl_transaksi'])) ?>
                </strong>
            </div>
            <div>
                <span>Nama Pembeli</span>
                <strong><?= htmlspecialchars($transaksi['nama_lengkap']) ?></strong>
            </div>
            <div>
                <span>Metode Pembayaran</span>
                <strong><?= htmlspecialchars($transaksi['metode_pembayaran']) ?></strong>
            </div>
            <div>
                <span>Status Transaksi</span>
                <strong class="status">
                    <?= htmlspecialchars($transaksi['status_transaksi']) ?>
                </strong>
            </div>
        </div>

        <h3>Produk yang Dibeli</h3>
        <div class="product-card">
            <div class="product-image">
                <?php if (!empty($transaksi['foto_produk'])) { ?>
                    <img src="img/<?= htmlspecialchars($transaksi['foto_produk']) ?>"
                        alt="Foto Produk">
                    <?php } else { ?>
                        <p>Foto tidak tersedia</p>
                    <?php } ?>
            </div>
            <div class="product-info">
                <h3><?= htmlspecialchars($transaksi['nama_produk']) ?></h3>
                <p>
                    Harga Satuan:
                    Rp <?= number_format($transaksi['harga_satuan'], 0, ',', '.') ?>
                </p>
                <p>Jumlah: <?= $transaksi['jumlah'] ?> barang</p>
                <p class="subtotal">
                    Subtotal:
                    Rp <?= number_format($transaksi['subtotal'], 0, ',', '.') ?>
                </p>
            </div>
        </div>

        <div class="total-box">
            <span>Total Pembayaran</span>
            <h2>Rp <?= number_format($transaksi['total_harga'], 0, ',', '.') ?></h2>
        </div>

        <div class="button-group">
            <a href="index.php" class="btn-back">Kembali ke Beranda</a>
        </div>
    </div>
    
</body>
</html>