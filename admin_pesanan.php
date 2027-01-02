<?php 

session_start();
require_once "koneksi.php";

if(!isset($_SESSION['id_user'])|| $_SESSION['role'] != 'Admin') {
    header("Location: admin_pesanan.php");
    exit;
} 

$query = mysqli_query($koneksi, "
    SELECT
        t.id_transaksi,
        t.tgl_transaksi,
        t.total_harga,
        t.metode_pembayaran,
        t.status_transaksi,
        u.nama_lengkap,
        GROUP_CONCAT(dt.nama_produk, ' (', dt.jumlah, ' pcs)' SEPARATOR ', ') AS nama_produk
    FROM transaksi t
    JOIN users u
        ON t.id_user = u.id_user
    LEFT JOIN detail_transaksi dt
        ON t.id_transaksi = dt.id_transaksi
    GROUP BY
        t.id_transaksi,
        t.tgl_transaksi,
        t.total_harga,
        t.metode_pembayaran,
        t.status_transaksi,
        u.nama_lengkap
    ORDER BY t.tgl_transaksi DESC
");

if (!$query) {
    die("Query error: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan | Admin</title>
    <link rel="stylesheet" href="css/admin_pesanan.css">
</head>
<body>
    <h2>Kelola Pesanan</h2>
    <a href="produk.php" class="back-button">Kembali</a>
    <table>
        <tr>
            <th>ID Pesanan</th>
            <th>Nama Pembeli</th>
            <th>Tanggal</th>
            <th>Produk</th>
            <th>Total Harga</th>
            <th>Pembayaran</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php while ($data = mysqli_fetch_assoc($query)) { ?>
        <tr>
            <td><?= $data['id_transaksi']; ?></td>
            <td><?= htmlspecialchars($data['nama_lengkap']); ?></td>
            <td><?= $data['tgl_transaksi']; ?></td>
            <td><?= htmlspecialchars($data['nama_produk'] ?? '-') ?></td>
            <td><?= number_format($data['total_harga']); ?></td>
            <td><?= htmlspecialchars($data['metode_pembayaran']); ?></td>
            <td><?= htmlspecialchars($data['status_transaksi']); ?></td>
            <td>
                <form action="update_status.php" method="POST">
                    <input type="hidden" name="id_transaksi"
                        value="<?= $data['id_transaksi']; ?>">

                <select name="status_transaksi">
                    <option value="Menunggu Pembayaran" <?= $data['status_transaksi'] === 'Menunggu Pembayaran' ? 'selected' : ''; ?>>Menunggu Pembayaran</option>
                    <option value="Diproses" <?= $data['status_transaksi'] === 'Diproses' ? 'selected' : ''; ?>>Diproses</option>
                    <option value="Dikirim" <?= $data['status_transaksi'] === 'Dikirim' ? 'selected' : ''; ?>>Dikirim</option>
                    <option value="Selesai" <?= $data['status_transaksi'] === 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                    <option value="Dibatalkan" <?= $data['status_transaksi'] === 'Dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
                </select>
                <button type="submit">Update</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>