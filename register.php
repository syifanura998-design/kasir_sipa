<?php
include 'koneksi.php';
$msg='';
if(isset($_POST['register'])){
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $role = $_POST['role'];
    $cek = mysqli_query($koneksi,"SELECT * FROM users WHERE username='$username'");
    if(mysqli_num_rows($cek)==0){
        mysqli_query($koneksi,"INSERT INTO users (username,password,role) VALUES ('$username','$password','$role')");
        $msg="User berhasil dibuat. Silakan <a href='login.php'>login</a>.";
    } else { 
        $msg="Username sudah ada."; 
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="box">
<h2>Register</h2>
<?php if($msg) echo "<p>$msg</p>"; ?>
<form method="post">
  <label>Username</label>
  <input type="text" name="username" required>
  <label>Password</label>
  <input type="password" name="password" required>
  <label>Role</label>
  <select name="role">
    <option value="petugas">Petugas</option>
    <option value="admin">Admin</option>
  </select>
  <button type="submit" name="register">Register</button>
</form>
<p><a href="login.php">Sudah punya akun? Login</a></p>
</div>
</body>
</html>
