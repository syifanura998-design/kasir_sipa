<?php
include 'koneksi.php';
if(!isset($_SESSION['login'])){ header("Location: login.php"); exit; }

// ambil ringkasan
$prodQ = mysqli_query($koneksi,"SELECT COUNT(*) as jml, SUM(stok) as stok FROM produk");
$prod = mysqli_fetch_assoc($prodQ);
$salesQ = mysqli_query($koneksi,"SELECT COUNT(*) as jml, SUM(total) as total FROM penjualan");
$sales = mysqli_fetch_assoc($salesQ);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="box">
  <h2>Dashboard</h2>
  <p>Halo, <b><?= $_SESSION['user']['username'] ?></b> (<?= $_SESSION['user']['role'] ?>)</p>
  <p>Jumlah Produk: <?= $prod['jml'] ?? 0 ?> | Total Stok: <?= $prod['stok'] ?? 0 ?></p>
  <p>Jumlah Transaksi: <?= $sales['jml'] ?? 0 ?> | Omzet: Rp <?= number_format($sales['total'] ?? 0,0,',','.') ?></p>
  <hr>
  <a href="produk.php">Kelola Produk</a><br>
  <a href="transaksi.php">Transaksi Baru</a><br>   <!-- ✅ Tambahan baru -->
  <a href="penjualan.php">Laporan Penjualan</a><br>
  <a href="pelanggan.php">Kelola Pelanggan</a><br>
  <?php if($_SESSION['user']['role']=='admin'): ?>
    <a href="register.php">Register User</a><br>
  <?php endif; ?>
  <a href="logout.php">Logout</a>
</div>
</body>
</html>
