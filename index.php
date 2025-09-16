<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Aksesoris</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f8f9fa; margin: 40px; }
    h2 { text-align: center; }
    table { width: 90%; margin: auto; border-collapse: collapse; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
    th, td { padding: 12px; border: 1px solid #ddd; text-align: center; }
    th { background: #007BFF; color: white; }
    tr:nth-child(even) { background: #f2f2f2; }
    a { text-decoration: none; padding: 6px 12px; border-radius: 6px; font-size: 14px; }
    .tambah { display: inline-block; margin: 20px auto; background: #28a745; color: white; }
    .ubah { background: #ffc107; color: black; }
    .hapus { background: #dc3545; color: white; }
  </style>
</head>
<body>
  <h2>📦 Data Aksesoris</h2>
  <div style="text-align:center;">
    <a href="tambah.php" class="tambah">+ Tambah Data</a>
  </div>
  <table>
    <tr>
      <th>No</th>
      <th>Nama Aksesoris</th>
      <th>Kategori</th>
      <th>Harga</th>
      <th>Stok</th>
      <th>Aksi</th>
    </tr>
    <?php
    $no = 1;
    $result = $koneksi->query("SELECT * FROM aksesoris ORDER BY id_aksesoris DESC");
    while ($row = $result->fetch_assoc()) {
    ?>
    <tr>
      <td><?= $no++; ?></td>
      <td><?= $row['nama_aksesoris']; ?></td>
      <td><?= $row['kategori']; ?></td>
      <td>Rp<?= number_format($row['harga'],0,',','.'); ?></td>
      <td><?= $row['stok']; ?></td>
      <td>
        <a href="ubah.php?id=<?= $row['id_aksesoris']; ?>" class="ubah">Ubah</a>
        <a href="hapus.php?id=<?= $row['id_aksesoris']; ?>" class="hapus" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
      </td>
    </tr>
    <?php } ?>
  </table>
</body>
</html>
