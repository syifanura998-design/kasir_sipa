<?php
include 'koneksi.php';
if(!isset($_SESSION['login'])){ header("Location: login.php"); exit; }

$msg = '';

// === TAMBAH / EDIT PRODUK ===
if(isset($_POST['simpan'])){
    $id     = $_POST['id'] ?? '';
    $nama   = $_POST['nama'];
    $harga  = $_POST['harga'];
    $stok   = $_POST['stok'];

    if($id){
        // update produk
        mysqli_query($koneksi,"UPDATE produk 
                               SET nama='$nama', harga='$harga', stok='$stok' 
                               WHERE id=$id");
        $msg = "Produk berhasil diupdate.";
    } else {
        // tambah produk baru
        mysqli_query($koneksi,"INSERT INTO produk (nama, harga, stok, status) 
                               VALUES('$nama','$harga','$stok','aktif')");
        $msg = "Produk baru berhasil ditambahkan.";
    }
}

// === HAPUS (SOFT DELETE) ===
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($koneksi,"UPDATE produk SET status='nonaktif' WHERE id=$id");
    header("Location: produk.php"); exit;
}

// === AMBIL DATA UNTUK EDIT ===
$edit = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $q = mysqli_query($koneksi,"SELECT * FROM produk WHERE id=$id AND status='aktif'");
    $edit = mysqli_fetch_assoc($q);
}

// === AMBIL SEMUA PRODUK AKTIF ===
$data = mysqli_query($koneksi,"SELECT * FROM produk WHERE status='aktif' ORDER BY id DESC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Data Produk</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="box">
<h2>Data Produk</h2>

<?php if($msg) echo "<p class='success'>$msg</p>"; ?>

<form method="post">
  <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
  <label>Nama Produk</label>
  <input type="text" name="nama" value="<?= $edit['nama'] ?? '' ?>" required>

  <label>Harga</label>
  <input type="number" name="harga" value="<?= $edit['harga'] ?? '' ?>" required>

  <label>Stok</label>
  <input type="number" name="stok" value="<?= $edit['stok'] ?? '' ?>" required>

  <button type="submit" name="simpan"><?= $edit ? 'Update' : 'Tambah' ?> Produk</button>
</form>

<h3>Daftar Produk</h3>
<table>
<tr>
  <th>No</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Aksi</th>
</tr>
<?php $no=1; while($p=mysqli_fetch_assoc($data)): ?>
<tr>
  <td><?= $no++ ?></td>
  <td><?= htmlspecialchars($p['nama']) ?></td>
  <td>Rp <?= number_format($p['harga'],0,',','.') ?></td>
  <td><?= $p['stok'] ?></td>
  <td>
    <a href="produk.php?edit=<?= $p['id'] ?>">Edit</a> |
    <a href="produk.php?hapus=<?= $p['id'] ?>" onclick="return confirm('Nonaktifkan produk ini?')">Hapus</a>
  </td>
</tr>
<?php endwhile; ?>
</table>

<p style="margin-top:15px"><a href="index.php">Kembali ke Dashboard</a></p>
</div>
</body>
</html>