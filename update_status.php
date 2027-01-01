<?php 
session_start();
require_once "koneksi.php";

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'Admin') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_transaksi = $_POST['id_transaksi'];
    $status = $_POST['status_transaksi'];

    $status_valid = [
        'Menunggu Pembayaran',
        'Diproses',
        'Dikirim',
        'Selesai',
        'Dibatalkan'

    ];

    if (in_array($status, $status_valid)) {

    $query = mysqli_prepare($koneksi, "UPDATE transaksi SET status_transaksi = ? WHERE id_transaksi = ?");
    mysqli_stmt_bind_param($query, "si", $status, $id_transaksi);
    mysqli_stmt_execute($query);
    mysqli_stmt_close($query);
    }
}

header("Location: admin_pesanan.php");
exit;

?>