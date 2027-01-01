
<?php
include 'koneksi.php';

// Ambil ID produk
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    die("ID produk tidak valid!");
}

// Ambil data produk
$query = mysqli_query(
    $koneksi,
    "SELECT * FROM produk WHERE id_produk = $id"
);

$produk = mysqli_fetch_assoc($query);

if (!$produk) {
    die("Produk tidak ditemukan!");
}

$error = "";

// Proses update
if (isset($_POST['update'])) {

    if (!hash_equals(
        $_SESSION['csrf_token'],
        $_POST['csrf_token'] ?? ''
    )) {
        die("Permintaan tidak valid!");
    }

    $nama = trim($_POST['nama_produk']);
    $kategori = trim($_POST['kategori']);
    $harga = (float) $_POST['harga'];
    $stok = (int) $_POST['stok'];

    $gambar = $produk['gambar'];

    // Jika admin upload gambar baru
    if (
        isset($_FILES['gambar']) &&
        $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        if (
            $_FILES['gambar']['error'] !== UPLOAD_ERR_OK ||
            $_FILES['gambar']['size'] > 2 * 1024 * 1024
        ) {
            $error = "Upload gagal atau ukuran gambar maksimal 2 MB.";

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($_FILES['gambar']['tmp_name']);

            $allowed = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($allowed[$mime])) {
                $error = "Format gambar harus JPG, PNG, atau WEBP.";

            } else {

                $gambarBaru = bin2hex(random_bytes(16))
                    . '.' . $allowed[$mime];

                if (!is_dir('uploads')) {
                    mkdir('uploads', 0755, true);
                }

                if (move_uploaded_file(
                    $_FILES['gambar']['tmp_name'],
                    'uploads/' . $gambarBaru
                )) {
                    $gambar = $gambarBaru;
                } else {
                    $error = "Gagal menyimpan gambar.";
                }
            }
        }
    }

    if (
        $nama === '' ||
        $kategori === '' ||
        $harga < 0 ||
        $stok < 0
    ) {
        $error = "Data produk tidak valid.";
    }

    if ($error === "") {

        $stmt = mysqli_prepare(
            $koneksi,
            "UPDATE produk SET
            nama_produk = ?,
            kategori = ?,
            harga = ?,
            stok = ?,
            gambar = ?
            WHERE id_produk = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ssdisi",
            $nama,
            $kategori,
            $harga,
            $stok,
            $gambar,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {

            // Hapus gambar lama jika gambar diganti
            if (
                $gambar !== $produk['gambar'] &&
                !empty($produk['gambar'])
            ) {
                $gambarLama = 'uploads/' .
                    basename($produk['gambar']);

                if (is_file($gambarLama)) {
                    unlink($gambarLama);
                }
            }

            header(
                "Location: produk-admin.php?pesan=Produk berhasil diedit"
            );
            exit;

        } else {
            if (
                $gambar !== $produk['gambar'] &&
                is_file('uploads/' . $gambar)
            ) {
                unlink('uploads/' . $gambar);
            }

            $error = "Gagal mengedit produk.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">

    <h1>Edit Produk</h1>
    <p>Silakan ubah informasi produk</p>

    <?php if ($error): ?>
        <div class="alert">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <label>Nama Produk</label>
        <input type="text" name="nama_produk"
            value="<?= htmlspecialchars(
                $_POST['nama_produk'] ?? $produk['nama_produk']
            ) ?>" required>

        <label>Kategori</label>
        <input type="text" name="kategori"
            value="<?= htmlspecialchars(
                $_POST['kategori'] ?? $produk['kategori']
            ) ?>" required>

        <label>Harga</label>
        <input type="number" name="harga" min="0" step="0.01"
            value="<?= htmlspecialchars(
                $_POST['harga'] ?? $produk['harga']
            ) ?>" required>

        <label>Stok</label>
        <input type="number" name="stok" min="0"
            value="<?= htmlspecialchars(
                $_POST['stok'] ?? $produk['stok']
            ) ?>" required>

        <label>Gambar Produk Saat Ini</label>

        <?php if (!empty($produk['gambar'])): ?>
            <img
                src="uploads/<?= htmlspecialchars($produk['gambar']) ?>"
                width="100"
                alt="Gambar produk"
            >
        <?php else: ?>
            <p>Belum ada gambar.</p>
        <?php endif; ?>

        <label>Ganti Gambar (Opsional)</label>
        <input type="file" name="gambar"
            accept=".jpg,.jpeg,.png,.webp">

        <button type="submit" name="update" class="btn-add">
            Simpan Perubahan
        </button>

        <a href="produk-admin.php" class="btn-cancel">
            Kembali
        </a>

    </form>

</div>

</body>
</html>
