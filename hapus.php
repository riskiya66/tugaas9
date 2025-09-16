<?php
include "koneksi.php";
$id = $_GET['id'];

$sql = "DELETE FROM aksesoris WHERE id_aksesoris=$id";
if ($koneksi->query($sql)) {
    echo "<script>alert('Data berhasil dihapus!'); window.location='index.php';</script>";
} else {
    echo "Error: " . $koneksi->error;
}
?>
