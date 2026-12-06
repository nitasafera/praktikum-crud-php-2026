<?php
require '../config/koneksi.php';

$id = $_GET['id'];
$stmt = mysqli_prepare($connection, "SELECT * FROM kategori_obat WHERE id_kategori = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_kategori'];
    $ket = $_POST['keterangan'];

    $update = mysqli_prepare($connection, "UPDATE kategori_obat SET nama_kategori = ?, keterangan = ? WHERE id_kategori = ?");
    mysqli_stmt_bind_param($update, "ssi", $nama, $ket, $id);
    mysqli_stmt_execute($update);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="container">
        <div class="header-section">
            <h2>Edit Kategori Obat</h2>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </div>

        <form method="POST">
            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text" name="nama_kategori" class="form-control" value="<?= htmlspecialchars($data['nama_kategori']) ?>" required>
            </div>
            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3"><?= htmlspecialchars($data['keterangan']) ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update Kategori</button>
        </form>
    </div>
</body>
</html>