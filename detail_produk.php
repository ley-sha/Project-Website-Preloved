<?php
require_once "koneksi.php";

$id = $_GET['id'];

$sql = "SELECT * FROM produk WHERE id_produk = '$id'";
$query = mysqli_query($koneksi, $sql);
$produk = mysqli_fetch_assoc($query);

if (!$produk) {
    die("Produk tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Produk</title>

    <style>
        body {
            background: #fff1f5;
            font-family: Arial;
        }

        .container {
            width: 400px;
            margin: 50px auto;
            padding: 25px;
            background: white;
            border-radius: 15px;
        }

        h2 {
            color: #d94f83;
            text-align: center;
        }

        img {
            display: block;
            width: 50%;
            height: 250px;
            object-fit: cover;
            border-radius: 10px;
            margin: 0 auto;
        }

        button {
            display: block;
            background: #e875a0;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin: 0 auto;
        }

        a {
            color: #d94f83;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Detail Produk ♡</h2>

    <img src="img/<?php echo $produk['foto_produk']; ?>">

    <h3><?php echo $produk['nama_produk']; ?></h3>

    <p>Harga: Rp <?php echo number_format($produk['harga']); ?></p>

    <p>Ukuran: <?php echo $produk['ukuran']; ?></p>

    <p>Kondisi: <?php echo $produk['kondisi']; ?></p>

    <p>Stok: <?php echo $produk['stok']; ?></p>

    <p>Deskripsi: <?php echo $produk['deskripsi']; ?></p>

    <a href="produk.php">Kembali</a>

    <br><br>

    <button onclick="alert('Silakan login untuk membeli produk!')">
        Tambah ke Keranjang
    </button>

</div>

</body>
</html>