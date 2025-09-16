<?php 
include "koneksi.php"; 
$id = $_GET['id'];
$data = $koneksi->query("SELECT * FROM aksesoris WHERE id_aksesoris=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ubah Data</title>
  <style>
    body { font-family: Arial; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; }
    form { background: white; padding: 30px; border-radius: 10px; width: 350px; box-shadow: 0 4px 10px rgba(0,0,0,.1); }
    h2 { text-align: center; margin-bottom: 20px; }
    label { display: block; margin: 10px 0 5px; }
    input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; }
    button { margin-top: 15px; width: 100%; padding: 10px; background: #ffc107; border: none; color: black; font-size: 16px; border-radius: 6px; cursor: pointer; }
    a { display: block; text-align: center; margin-top: 10px; color: #007BFF; text-decoration: none; }
  </style>
</head>
<body>
  <form method="post">
    <h2>Ubah Aksesoris</h2>
    <label>Nama Aksesoris</label>
    <input type="text" name="nama_aksesoris" value="<?= $data['nama_aksesoris']; ?>" required>
    <label>Kategori</label>
    <input type="text" name="kategori" value="<?= $data['kategori']; ?>" required>
    <label>Harga</label>
    <input type="number" name="harga" value="<?= $data['harga']; ?>" required>
    <label>Stok</label>
    <input type="number" name="stok" value="<?= $data['stok']; ?>" required>
    <button type="submit" name="update">Update</button>
    <a href="index.php">⬅ Kembali</a>
  </form>
</body>
</html>

<?php
if (isset($_POST['update'])) {
    $nama = $_POST['nama_aksesoris'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $sql = "UPDATE aksesoris SET nama_aksesoris='$nama', kategori='$kategori', harga='$harga', stok='$stok' WHERE id_aksesoris=$id";
    if ($koneksi->query($sql)) {
        echo "<script>alert('Data berhasil diubah!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . $koneksi->error;
    }
}
?>
