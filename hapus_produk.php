
<?php
include 'koneksi.php';

// Hapus hanya melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: produk-admin.php");
    exit;
}

// Validasi token
if (!hash_equals(
    $_SESSION['csrf_token'],
    $_POST['csrf_token'] ?? ''
)) {
    die("Permintaan tidak valid!");
}

// Ambil ID produk
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($id <= 0) {
    die("ID produk tidak valid!");
}

// Cari gambar produk
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT gambar FROM produk WHERE id_produk = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$produk = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$produk) {
    header(
        "Location: produk-admin.php?pesan=Produk tidak ditemukan"
    );
    exit;
}

// Hapus produk dari database
$stmt = mysqli_prepare(
    $koneksi,
    "DELETE FROM produk WHERE id_produk = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {

    // Hapus file gambar produk
    if (!empty($produk['gambar'])) {

        $gambar = 'uploads/' . basename($produk['gambar']);

        if (is_file($gambar)) {
            unlink($gambar);
        }
    }

    header(
        "Location: produk-admin.php?pesan=Produk berhasil dihapus"
    );
    exit;

} else {
    die("Gagal menghapus produk!");
}

mysqli_stmt_close($stmt);
?>
