<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require '../config/koneksi.php';
$query = mysqli_query($connection, "SELECT * FROM kategori_obat ORDER BY id_kategori DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kategori Obat</title>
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
            <h2>Daftar Kategori Obat</h2>
            <a href="tambah.php" class="btn btn-primary">+ Tambah Kategori</a>
        </div>

        <?php if (isset($_GET['error']) && $_GET['error'] == 'relasi'): ?>
        <div class="alert">Kategori tidak dapat dihapus karena masih digunakan oleh data obat!</div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="30%">Nama Kategori</th>
                    <th>Keterangan</th>
                    <th width="18%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><strong><?= htmlspecialchars($row['nama_kategori']) ?></strong></td>
                    <td><?= htmlspecialchars($row['keterangan']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id_kategori'] ?>" class="btn btn-warning">Edit</a>
                        <a href="hapus.php?id=<?= $row['id_kategori'] ?>" class="btn btn-danger"
                        onclick="return confirm('Yakin ingin menghapus kategori ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>