<?php
require '../config/koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($connection, "DELETE FROM kategori_obat WHERE id_kategori = '$id'");

if ($query) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menghapus kategori: " . mysqli_error($connection);
}
?>