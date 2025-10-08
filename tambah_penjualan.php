<?php
include 'koneksi.php';
if(!isset($_SESSION['login'])){ header("Location: login.php"); exit; }

$msg='';
if(isset($_POST['simpan'])){
  $produk_id=$_POST['produk_id']; $qty=$_POST['qty'];
  if($produk_id && $qty>0){
    $r=mysqli_query($koneksi,"SELECT * FROM produk WHERE id=$produk_id");
    $p=mysqli_fetch_assoc($r);
    if($p && $p['stok'] >= $qty){
      $subtotal=$p['harga']*$qty;
      $total=$subtotal;
      $invoice="INV".time();
      mysqli_query($koneksi,"INSERT INTO penjualan(invoice_no,total) VALUES('$invoice','$total')");
      $pid=mysqli_insert_id($koneksi);
      mysqli_query($koneksi,"INSERT INTO penjualan_detail(penjualan_id,produk_id,qty,harga,subtotal) VALUES($pid,$produk_id,$qty,{$p['harga']},$subtotal)");
      mysqli_query($koneksi,"UPDATE produk SET stok=stok-$qty WHERE id=$produk_id");
      header("Location: penjualan.php?lihat=$pid"); exit;
    } else $msg="Stok tidak cukup!";
  } else $msg="Isi data dengan benar!";
}
$produk=mysqli_query($koneksi,"SELECT * FROM produk WHERE stok>0 ORDER BY nama");
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Tambah Penjualan</title>
<link rel="stylesheet" href="assets/css/style.css"></head>
<body>
<div class="box">
<h2>Tambah Penjualan</h2>
<?php if($msg) echo "<p class='error'>$msg</p>"; ?>
<form method="post">
  <label>Produk</label>
  <select name="produk_id" required>
    <option value="">--Pilih--</option>
    <?php while($p=mysqli_fetch_assoc($produk)): ?>
      <option value="<?= $p['id'] ?>"><?= $p['nama'] ?> (Stok:<?= $p['stok'] ?>)</option>
    <?php endwhile; ?>
  </select>
  <label>Qty</label><input type="number" name="qty" required>
  <button type="submit" name="simpan">Simpan</button>
</form>
<p><a href="index.php">Kembali</a></p>
</div>
</body>
</html>
