<?php
require 'koneksi.php';

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM produk ORDER BY id_produk DESC"
);

if (!$query) {
    die("Gagal mengambil data produk.");
}
?>

<?php if (mysqli_num_rows($query) > 0): ?>

    <?php $no = 1; ?>

    <?php while ($row = mysqli_fetch_assoc($query)): ?>

        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama_produk']) ?></td>
            <td><?= htmlspecialchars($row['kategori']) ?></td>
            <td>Rp<?= number_format($row['harga'], 0, ',', '.') ?></td>
            <td><?= $row['stok'] ?></td>
        </tr>

    <?php endwhile; ?>

<?php else: ?>

    <tr>
        <td colspan="5">Belum ada data produk.</td>
    </tr>

<?php endif; ?>