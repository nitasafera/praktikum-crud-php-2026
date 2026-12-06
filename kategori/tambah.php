<?php
require '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $nama_kategori = mysqli_real_escape_string($connection, $_POST['nama_kategori']);
    $keterangan = mysqli_real_escape_string($connection, $_POST['keterangan']);

    $query = mysqli_query($connection, "INSERT INTO kategori_obat (nama_kategori, keterangan) VALUES ('$nama_kategori', '$keterangan')");

    if ($query) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menambahkan kategori: " . mysqli_error($connection);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori Obat</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <nav class="navbar">
        <h1>Apotek Sehat</h1>
        <ul>
            <li><a href="../index.php">Dashboard</a></li>
            <li><a href="index.php" class="active">Kategori Obat</a></li>
            <li><a href="../obat/index.php">Data Obat</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="header-section">
            <h2>Tambah Kategori Obat</h2>
        </div>

        <form method="POST">
            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text" name="nama_kategori" required>
            </div>

            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan" rows="4"></textarea>
            </div>

            <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-danger">Batal</a>
        </form>
    </div>
</body>
</html>