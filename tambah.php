<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Data</title>
  <style>
    body { font-family: Arial; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; }
    form { background: white; padding: 30px; border-radius: 10px; width: 350px; box-shadow: 0 4px 10px rgba(0,0,0,.1); }
    h2 { text-align: center; margin-bottom: 20px; }
    label { display: block; margin: 10px 0 5px; }
    input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; }
    button { margin-top: 15px; width: 100%; padding: 10px; background: #28a745; border: none; color: white; font-size: 16px; border-radius: 6px; cursor: pointer; }
    a { display: block; text-align: center; margin-top: 10px; color: #007BFF; text-decoration: none; }
  </style>
</head>
<body>
  <form method="post">
    <h2>Tambah Aksesoris</h2>
    <label>Nama Aksesoris</label>
    <input type="text" name="nama_aksesoris" required>
    <label>Kategori</label>
    <input type="text" name="kategori" required>
    <label>Harga</label>
    <input type="number" name="harga" required>
    <label>Stok</label>
    <input type="number" name="stok" required>
    <button type="submit" name="simpan">Simpan</button>
    <a href="index.php">⬅ Kembali</a>
  </form>
</body>
</html>

<?php
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_aksesoris'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $sql = "INSERT INTO aksesoris (nama_aksesoris, kategori, harga, stok) VALUES ('$nama','$kategori','$harga','$stok')";
    if ($koneksi->query($sql)) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . $koneksi->error;
    }
}
?>
