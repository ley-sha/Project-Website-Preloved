<?php 
session_start();
require_once "koneksi.php";

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$id_user = (int) $_SESSION['id_user'];
$id_produk = (int) ($_POST['id_produk'] ?? 0);
$jumlah = (int) ($_POST['jumlah'] ?? 0); 

if ($id_produk <= 0 || $jumlah <=0) {
    die("Pilih minimal satu barang");
}

$query = mysqli_prepare($koneksi,
    "SELECT * FROM produk WHERE id_produk = ?"
);

if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param($query, "i", $id_produk);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$produk = mysqli_fetch_assoc($result);

if (!$produk || $produk['status_produk'] !== 'Tersedia') {
    die("Produk tidak tersedia.");
}

if ($jumlah > $produk['stok']) {
    die("Stok produk tidak mencukupi");
}

$harga = (int) $produk['harga'];
$subtotal = $harga * $jumlah;
$total_harga = $subtotal;

$metode_pembayaran = $_POST['metode_pembayaran'] ?? '';

if (!in_array($metode_pembayaran, ['Transfer Bank', 'QRIS', 'COD']))
    die("Metode pembayaran tidak valid.");

$query_transaksi = mysqli_prepare($koneksi,
    "INSERT INTO transaksi
     (id_user, total_harga, metode_pembayaran, status_transaksi)
     VALUES (?, ?, ?, 'Menunggu Pembayaran')"
);

mysqli_stmt_bind_param(
    $query_transaksi,
    "iis",
    $id_user,
    $total_harga,
    $metode_pembayaran
);

if (!mysqli_stmt_execute($query_transaksi)) {
    die("Gagal menyimpan transaksi.");
}

$id_transaksi = mysqli_insert_id($koneksi);

$query_detail = mysqli_prepare($koneksi,
    "INSERT INTO detail_transaksi
    (id_transaksi, id_produk, nama_produk,
    harga_satuan, jumlah, subtotal)
    VALUES (?, ?, ?, ?, ?, ?)"
);

if (!$query_detail) {
    die("Query detail gagal: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param(
    $query_detail,
    "iisiii",
    $id_transaksi,
    $id_produk,
    $produk['nama_produk'],
    $harga,
    $jumlah,
    $subtotal
);

if (!mysqli_stmt_execute($query_detail)) {
    die("Gagal menyimpan detail transaksi.");
}

$query_stok = mysqli_prepare($koneksi,
    "UPDATE produk SET 
    status_produk = IF(stok - ? <= 0, 'Habis', 'Tersedia'),
    stok = stok - ?
    WHERE id_produk = ?"
);

if (!$query_stok) {
    die("Query stok gagal: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param(
    $query_stok,
    "iii",
    $jumlah,
    $jumlah,
    $id_produk
);

if (!mysqli_stmt_execute($query_stok)) {
    die("Gagal memperbarui stok produk.");
}

header("Location: detail_transaksi.php?id=" . $id_transaksi);
exit;
?>