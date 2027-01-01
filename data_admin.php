
<?php
session_start();
require_once "koneksi.php";

// Cek akses admin
if (!isset($_SESSION['id_user']) || !isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header("Location: login.php");
    exit;
}

// Ambil data produk beserta kategori
$query = mysqli_query($koneksi, "
    SELECT 
        p.id_produk,
        p.nama_produk,
        p.harga,
        p.stok,
        k.nama_kategori
    FROM produk p
    LEFT JOIN kategori k 
        ON p.id_kategori = k.id_kategori
    ORDER BY p.id_produk DESC
");

if (!$query) {
    die("Gagal mengambil data produk: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk | Admin</title>
</head>
<body>

    <h2>Data Produk Sealoved Store</h2>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
        </thead>

        <tbody>
            <?php if (mysqli_num_rows($query) > 0): ?>

                <?php $no = 1; ?>

                <?php while ($row = mysqli_fetch_assoc($query)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                        <td><?= htmlspecialchars($row['nama_kategori'] ?? '-') ?></td>
                        <td>Rp<?= number_format($row['harga'], 0, ',', '.') ?></td>
                        <td><?= htmlspecialchars($row['stok']) ?></td>
                    </tr>
                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="5">Belum ada data produk.</td>
                </tr>

            <?php endif; ?>
        </tbody>
    </table>

    <br>
    <a href="admin.php">Kembali ke Admin</a>

</body>
</html>
