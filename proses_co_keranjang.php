<?php

session_start();
require_once "koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: keranjang.php");
    exit;
}

$id_user = (int) $_SESSION['id_user'];

$metode_pembayaran = $_POST['metode_pembayaran'] ?? '';

if (!in_array($metode_pembayaran, [
    'Transfer Bank',
    'QRIS',
    'COD'
])) {
    die("Metode pembayaran tidak valid.");
}

$query = mysqli_prepare($koneksi, "
    SELECT
        p.id_produk,
        p.nama_produk,
        p.harga,
        p.stok,
        p.status_produk,
        k.jumlah
    FROM keranjang k
    INNER JOIN produk p
        ON k.id_produk = p.id_produk
    WHERE k.id_user = ?
");

if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param($query, "i", $id_user);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);

$daftar_produk = [];
$total_harga = 0;

while ($produk = mysqli_fetch_assoc($result)) {

    if ($produk['status_produk'] !== 'Tersedia') {
        die(
            "Produk " .
            htmlspecialchars($produk['nama_produk']) .
            " sudah tidak tersedia. Silakan kembali ke keranjang."
        );
    }

    if ($produk['stok'] < $produk['jumlah']) {
        die(
            "Stok produk " .
            htmlspecialchars($produk['nama_produk']) .
            " tidak mencukupi."
        );
    }

    $produk['subtotal'] =
        $produk['harga'] * $produk['jumlah'];

    $total_harga += $produk['subtotal'];

    $daftar_produk[] = $produk;
}

mysqli_stmt_close($query);

if (empty($daftar_produk)) {
    die("Keranjang belanja masih kosong.");
}

$query_transaksi = mysqli_prepare($koneksi, "
    INSERT INTO transaksi
    (
        id_user,
        total_harga,
        metode_pembayaran,
        status_transaksi
    )
    VALUES (?, ?, ?, 'Menunggu Pembayaran')
");

if (!$query_transaksi) {
    die("Query transaksi gagal: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param(
    $query_transaksi,
    "iis",
    $id_user,
    $total_harga,
    $metode_pembayaran
);

if (!mysqli_stmt_execute($query_transaksi)) {
    die("Gagal menyimpan transaksi: " .
        mysqli_stmt_error($query_transaksi));
}

$id_transaksi = mysqli_insert_id($koneksi);

mysqli_stmt_close($query_transaksi);


foreach ($daftar_produk as $produk) {

    $id_produk = (int) $produk['id_produk'];
    $nama_produk = $produk['nama_produk'];
    $harga = (int) $produk['harga'];
    $jumlah = (int) $produk['jumlah'];
    $subtotal = (int) $produk['subtotal'];

    $query_detail = mysqli_prepare($koneksi, "
        INSERT INTO detail_transaksi
        (
            id_transaksi,
            id_produk,
            nama_produk,
            harga_satuan,
            jumlah,
            subtotal
        )
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    if (!$query_detail) {
        die("Query detail gagal: " . mysqli_error($koneksi));
    }

    mysqli_stmt_bind_param(
        $query_detail,
        "iisiii",
        $id_transaksi,
        $id_produk,
        $nama_produk,
        $harga,
        $jumlah,
        $subtotal
    );

    if (!mysqli_stmt_execute($query_detail)) {
        die("Gagal menyimpan detail transaksi: " .
            mysqli_stmt_error($query_detail));
    }

    mysqli_stmt_close($query_detail);

    $query_stok = mysqli_prepare($koneksi, "
        UPDATE produk
        SET
            status_produk = IF(stok - ? <= 0, 'Habis', 'Tersedia'),
            stok = stok - ?
        WHERE id_produk = ?
    ");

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

    mysqli_stmt_close($query_stok);
}


$hapus = mysqli_prepare($koneksi, "
    DELETE FROM keranjang
    WHERE id_user = ?
");

if (!$hapus) {
    die("Query hapus keranjang gagal: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param($hapus, "i", $id_user);
mysqli_stmt_execute($hapus);

mysqli_stmt_close($hapus);


header("Location: detail_transaksi.php?id=" . $id_transaksi);
exit;

?>