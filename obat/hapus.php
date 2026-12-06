<?php
require '../config/koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($connection, "
    DELETE FROM obat WHERE id_obat = '$id'
");

if ($query) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menghapus data obat: " . mysqli_error($connection);
}
?>