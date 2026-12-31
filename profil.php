<?php 
session_start();
require_once "koneksi.php";

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

$query_user = mysqli_prepare($koneksi,
    "SELECT * FROM users WHERE id_user = ?" 
);

mysqli_stmt_bind_param($query_user, "i", $id_user);
mysqli_stmt_execute($query_user);

$result_user = mysqli_stmt_get_result($query_user);
$user = mysqli_fetch_assoc($result_user);

if (!$user) {
    echo "Data pengguna tidak ditemukan.";
    exit;
}

$halaman = $_GET['halaman'] ?? 'pesanan';
$status_filter = $_GET['status'] ?? 'Semua';
$cari = trim($_GET['cari'] ?? '');

$query_transaksi = mysqli_prepare($koneksi,
    "SELECT * FROM transaksi WHERE id_user = ? ORDER BY tgl_transaksi DESC"
);

mysqli_stmt_bind_param($query_transaksi, "i", $id_user);
mysqli_stmt_execute($query_transaksi);

$result_transaksi = mysqli_stmt_get_result($query_transaksi);

$daftar_pesanan = [];
while ($transaksi = mysqli_fetch_assoc($result_transaksi)) {
    $id_transaksi = $transaksi['id_transaksi'];
    $query_detail = mysqli_prepare($koneksi,
        "SELECT * FROM detail_transaksi WHERE id_transaksi = ?"
    );

    mysqli_stmt_bind_param($query_detail, "i", $id_transaksi);
    mysqli_stmt_execute($query_detail);

    $result_detail = mysqli_stmt_get_result($query_detail);

    $detail_produk = [];
    $cocok = false;

    while ($detail = mysqli_fetch_assoc($result_detail)) {
        $detail_produk[] = $detail;
        if (
            $cari !== '' &&
            stripos($detail['nama_produk'], $cari) !== false
        ) {
            $cocok = true;
        }
    }

    mysqli_stmt_close($query_detail);

    if ($cari !== '' && strpos((string)$id_transaksi, $cari) !== false) {
        $cocok = true;
    }

    $status_cocok = (
        $status_filter === 'Semua' ||
        $transaksi['status_transaksi'] === $status_filter
    );

    if (
        $status_cocok &&
        ($cari === '' || $cocok)
    ) {
        $transaksi['detail_produk'] = $detail_produk;
        $daftar_pesanan[] = $transaksi;
    }
    $jumlah_keranjang = 0;
    if (isset($_SESSION['id_user'])) {
        $id_user = (int) $_SESSION['id_user'];
        $q_keranjang = mysqli_query(
            $koneksi,
            "SELECT COALESCE(SUM(jumlah), 0) AS total FROM keranjang WHERE id_user = $id_user"
        );
        if ($q_keranjang) {
            $data_keranjang = mysqli_fetch_assoc($q_keranjang);
            $jumlah_keranjang = (int) $data_keranjang['total'];
        }
    }
}

function labelStatus($status) {
    return $status;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya | Sealoved Store</title>
    <link rel="stylesheet" href="css/profil.css">
</head>
<body>
    <div class="promo-bar">
    Preloved treasures, new memories. Shop now and give items a second chance!
</div>
    <div class="account-container">
        <aside class="sidebar">
            <div class="user-profile">
                <div class="user-avatar">♡</div>
                <div>
                    <p class="user-name">
                        <?php echo htmlspecialchars($user['username']); ?>
                    </p>
                    <a href="ubah_profil.php?id_user=<?= $_SESSION['id_user']; ?>" class="edit-profile">
                        ✎ Ubah Profil
                    </a>
                </div>
            </div>
            <div class="sidebar-menu">
                <a href="profil.php?halaman=akun"
                class="<?php echo $halaman === 'akun' ? 'active' : ''; ?>">
                    Akun Saya
                </a>
                <a href="profil.php?halaman=pesanan"
                class="<?php echo $halaman === 'pesanan' ? 'active' : ''; ?>">
                    Pesanan Saya
                </a>
            </div>
            <a href="index.php" class="back-home">
                Kembali ke Beranda
            </a>
        </aside>

        <main class="main-content">
            <?php if ($halaman === 'akun') { ?>
                <section class="profile-content">
                    <h2>Informasi Akun</h2>
                    <div class="profile-row">
                        <label>Nama Lengkap</label>
                        <span><?php echo htmlspecialchars($user['nama_lengkap']); ?></span>
                    </div>
                    <div class="profile-row">
                        <label>Username</label>
                        <span><?php echo htmlspecialchars($user['username']); ?></span>
                    </div>
                    <div class="profile-row">
                        <label>Email</label>
                        <span><?php echo htmlspecialchars($user['email']); ?></span>
                    </div>
                    <div class="profile-row">
                        <label>Nomor HP</label>
                        <span><?php echo htmlspecialchars($user['no_hp'] ?? '-'); ?></span>
                    </div>
                    <div class="profile-row">
                        <label>Alamat</label>
                        <span><?php echo htmlspecialchars($user['alamat'] ?? '-'); ?></span>
                    </div>
                    <div class="profile-row">
                        <label>Tanggal Daftar</label>
                        <span>
                            <?php echo date('d-m-Y', strtotime($user['tanggal_daftar'])); ?>
                        </span>
                    </div>
                </section>

            <?php } else { ?>
                <div class="order-tabs">
                    <?php
                    $tabs = [
                        'Semua',
                        'Menunggu Pembayaran',
                        'Diproses',
                        'Dikirim',
                        'Selesai',
                        'Dibatalkan'
                    ];
                    foreach ($tabs as $tab) {
                    ?>
                        <a href="profil.php?halaman=pesanan&status=<?php echo urlencode($tab); ?>"
                        class="<?php echo $status_filter === $tab ? 'active' : ''; ?>">
                            <?php
                            if ($tab === 'Menunggu Pembayaran') {
                                echo 'Belum Bayar';
                            } else {
                                echo htmlspecialchars($tab);
                            }
                            ?>
                        </a>
                    <?php } ?>
                </div>

                <form action="profil.php" method="GET" class="search-order">
                    <input type="hidden" name="halaman" value="pesanan">
                    <input type="hidden" name="status"
                        value="<?php echo htmlspecialchars($status_filter); ?>">
                    <input type="text" name="cari"
                        placeholder="Cari berdasarkan No. Pesanan atau Nama Produk"
                        value="<?php echo htmlspecialchars($cari); ?>">
                    <button type="submit">⌕</button>
                </form>

                <?php if (count($daftar_pesanan) > 0) { ?>
                    <?php foreach ($daftar_pesanan as $pesanan) { ?>
                     <a href="detail_transaksi.php?id=<?php echo $pesanan['id_transaksi']; ?>"
                        class="order-link">
                        <div class="order-card">
                            <div class="order-header">
                                <div>
                                    <p class="order-number">
                                        Pesanan #<?php echo $pesanan['id_transaksi']; ?>
                                    </p>
                                    <p class="order-date">
                                        <?php echo date('d-m-Y H:i', strtotime($pesanan['tgl_transaksi'])); ?>
                                    </p>
                                </div>
                                <span class="status">
                                    <?php echo htmlspecialchars(labelStatus($pesanan['status_transaksi'])); ?>
                                </span>
                            </div>

                            <?php foreach ($pesanan['detail_produk'] as $produk) { ?>
                                <div class="product-item">
                                    <div class="product-info">
                                        <h4>
                                            <?php echo htmlspecialchars($produk['nama_produk']); ?>
                                        </h4>
                                        <p>
                                            Harga:
                                            Rp <?php echo number_format($produk['harga_satuan'], 0, ',', '.'); ?>
                                        </p>
                                        <p>
                                            Jumlah: x<?php echo $produk['jumlah']; ?>
                                        </p>
                                    </div>
                                    <div class="product-price">
                                        Rp <?php echo number_format($produk['subtotal'], 0, ',', '.'); ?>
                                    </div>
                                </div>

                            <?php } ?>

                            <div class="order-footer">
                                <span class="total-label">Total Pesanan:</span>
                                <span class="total-price">
                                    Rp <?php echo number_format($pesanan['total_harga'], 0, ',', '.'); ?>
                                </span>
                            </div>
                        </div>
                    <?php } ?>
                <?php } else { ?>

                    <div class="empty-order">
                        <h3>♡</h3>
                        <p>Belum ada pesanan yang ditemukan.</p>
                        <a href="index.php" class="back-home">
                            Mulai Belanja
                        </a>
                    </div>

                <?php } ?>
            <?php } ?>

        </main>
    </div>
</body>
</html>