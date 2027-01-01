
<?php
require_once __DIR__ . '/koneksi.php';

if (!isset($conn) && isset($koneksi)) {
    $conn = $koneksi;
}

$pesan = "";

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_produk'];
    $kategori = $_POST['id_kategori'];
    $harga = $_POST['harga'];
    $ukuran = $_POST['ukuran'];
    $kondisi = $_POST['kondisi'];
    $status_produk = $_COOKIE['status_produk'] ?? 'Tersedia';
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    if ($gambar != "") {
        $folder = "img/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $nama_gambar = time() . "_" . basename($gambar);
        $ekstensi = strtolower(pathinfo($nama_gambar, PATHINFO_EXTENSION));

        if (!in_array($ekstensi, ['jpg', 'jpeg', 'png', 'webp'])) {
            $pesan = "Format gambar harus JPG, JPEG, PNG, atau WEBP!";
        } elseif (move_uploaded_file($tmp, $folder . $nama_gambar)) {

            $query = mysqli_prepare($conn,
                "INSERT INTO produk
                (nama_produk, id_kategori, harga, ukuran, kondisi, status_produk, stok, deskripsi, foto_produk)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );

            if (!$query) {
                die("Prepare gagal: " . mysqli_error($conn));
            }

            mysqli_stmt_bind_param(
                $query, "siisssiss",
                $nama, $kategori, $harga, $ukuran, $kondisi, $status_produk, $stok,
                $deskripsi, $nama_gambar
            );

            if (mysqli_stmt_execute($query)) {
                echo "<script>
                    alert('Barang berhasil ditambahkan!');
                    window.location='produk.php';
                </script>";
                exit;
            } else {
                $pesan = "Gagal menyimpan barang!";
                unlink($folder . $nama_gambar);
            }

            mysqli_stmt_close($query);
        } else {
            $pesan = "Gagal mengupload gambar!";
        }
    } else {
        $pesan = "Silakan pilih gambar barang!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang - SeaLoved Store</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff5f8;
            margin: 0;
            padding: 30px;
        }

        .container {
            background: white;
            max-width: 600px;
            margin: auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 3px 10px #e8cbd5;
        }

        h2 {
            text-align: center;
            color: #b45c7e;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 7px;
            border: 1px solid #e5b8c8;
            border-radius: 7px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #d98ba8;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
        }

        button:hover {
            background: #b45c7e;
        }

        .kembali {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #b45c7e;
            text-decoration: none;
        }

        .pesan {
            color: red;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Tambah Barang</h2>

    <?php if ($pesan != "") { ?>
        <p class="pesan"><?php echo $pesan; ?></p>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Nama Barang</label>
        <input type="text" name="nama_produk" required>

        <label>Kategori</label>
        <select name="id_kategori" required>
            <option value="">-- Pilih Kategori --</option>

            <?php
            $data = mysqli_query($conn, "SELECT * FROM kategori");

            while ($k = mysqli_fetch_assoc($data)) {
            ?>
                <option value="<?php echo $k['id_kategori']; ?>">
                    <?php echo htmlspecialchars($k['nama_kategori']); ?>
                </option>
            <?php } ?>

        </select>
        <label>Ukuran</label>
        <input type="text" name="ukuran" required>

        <label>Kondisi</label>
        <input type="text" name="kondisi" required>

        <label>Harga</label>
        <input type="number" name="harga" min="0" required>

        <label>Stok</label>
        <input type="number" name="stok" min="0" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="4" required></textarea>

        <label>Foto Barang</label>
        <input type="file" name="gambar"
               accept=".jpg,.jpeg,.png,.webp" required>

        <button type="submit" name="simpan">
            Simpan Barang
        </button>

    </form>

    <a href="produk.php" class="kembali">Kembali</a>

</div>

</body>
</html>
