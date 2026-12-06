<?php
require '../config/koneksi.php';

$query = mysqli_query($connection, "
    SELECT obat.*, kategori_obat.nama_kategori, supplier.nama_supplier
    FROM obat
    LEFT JOIN kategori_obat ON obat.id_kategori = kategori_obat.id_kategori
    LEFT JOIN supplier ON obat.id_supplier = supplier.id_supplier
    ORDER BY obat.id_obat DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Obat</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<nav class="navbar">
    <h1>Apotek Sehat</h1>
    <ul>
        <li><a href="../index.php">Dashboard</a></li>
        <li><a href="../kategori/index.php">Kategori Obat</a></li>
        <li><a href="index.php" class="active">Data Obat</a></li>
    </ul>
</nav>

<div class="container">
    <div class="header-section">
        <h2>Data Obat</h2>
        <a href="tambah.php" class="btn btn-primary">+ Tambah Obat</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Obat</th>
                <th>Nama Obat</th>
                <th>Kategori</th>
                <th>Supplier</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $no = 1;
        while ($data = mysqli_fetch_assoc($query)) {
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($data['kode_obat']) ?></td>
                <td><?= htmlspecialchars($data['nama_obat']) ?></td>
                <td><?= htmlspecialchars($data['nama_kategori'] ?? '-') ?></td>
                <td><?= htmlspecialchars($data['nama_supplier'] ?? '-') ?></td>
                <td>Rp <?= number_format($data['harga'], 0, ',', '.') ?></td>
                <td><?= $data['stok'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $data['id_obat'] ?>">Edit</a>
                    |
                    <a href="hapus.php?id=<?= $data['id_obat'] ?>" onclick="return confirm('Yakin ingin menghapus obat ini?')">Hapus</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>