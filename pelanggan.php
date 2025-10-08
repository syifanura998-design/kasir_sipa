<?php
include 'koneksi.php';
if(!isset($_SESSION['login'])){ header("Location: login.php"); exit; }

$msg = '';

// tambah/edit
if(isset($_POST['simpan'])){
    $id = $_POST['id'] ?? '';
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['telepon'];

    if($id){
        mysqli_query($koneksi,"UPDATE pelanggan 
                               SET nama='$nama',alamat='$alamat',telepon='$telepon' 
                               WHERE id=$id");
        $msg="Data pelanggan berhasil diupdate";
    } else {
        mysqli_query($koneksi,"INSERT INTO pelanggan (nama,alamat,telepon,is_deleted) 
                               VALUES('$nama','$alamat','$telepon',0)");
        $msg="Pelanggan baru berhasil ditambahkan";
    }
}

// hapus (soft delete)
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($koneksi,"UPDATE pelanggan SET is_deleted=1 WHERE id=$id");
    header("Location: pelanggan.php"); exit;
}

// edit form
$edit = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $q = mysqli_query($koneksi,"SELECT * FROM pelanggan WHERE id=$id AND is_deleted=0");
    $edit = mysqli_fetch_assoc($q);
}

// ambil semua data (hanya yg belum dihapus)
$data = mysqli_query($koneksi,"SELECT * FROM pelanggan WHERE is_deleted=0 ORDER BY nama");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Data Pelanggan</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="box">
<h2>Data Pelanggan</h2>
<?php if($msg) echo "<p class='success'>$msg</p>"; ?>

<form method="post">
  <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
  <label>Nama</label>
  <input type="text" name="nama" value="<?= $edit['nama'] ?? '' ?>" required>
  <label>Alamat</label>
  <input type="text" name="alamat" value="<?= $edit['alamat'] ?? '' ?>">
  <label>Telepon</label>
  <input type="text" name="telepon" value="<?= $edit['telepon'] ?? '' ?>">
  <button type="submit" name="simpan"><?= $edit?'Update':'Tambah' ?> Pelanggan</button>
</form>

<h3>Daftar Pelanggan</h3>
<table>
<tr>
  <th>No</th><th>Nama</th><th>Alamat</th><th>Telepon</th><th>Aksi</th>
</tr>
<?php $no=1; while($p=mysqli_fetch_assoc($data)): ?>
<tr>
  <td><?= $no++ ?></td>
  <td><?= $p['nama'] ?></td>
  <td><?= $p['alamat'] ?></td>
  <td><?= $p['telepon'] ?></td>
  <td>
    <a href="pelanggan.php?edit=<?= $p['id'] ?>">Edit</a> |
    <a href="pelanggan.php?hapus=<?= $p['id'] ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
  </td>
</tr>
<?php endwhile; ?>
</table>

<p style="margin-top:15px"><a href="index.php">Kembali ke Dashboard</a></p>
</div>
</body>
</html>