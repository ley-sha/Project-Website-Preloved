<?php
session_start();
include 'koneksi.php';

// Menghitung jumlah barang di keranjang
$jumlah_keranjang = 0;

if (isset($_SESSION['keranjang'])) {
    $jumlah_keranjang = array_sum($_SESSION['keranjang']);
}
?>
