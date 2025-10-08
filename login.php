<?php
include 'koneksi.php';
$error = '';
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $q = mysqli_query($koneksi,"SELECT * FROM users WHERE username='$username' AND password='$password'");
    if(mysqli_num_rows($q) > 0){
        $u = mysqli_fetch_assoc($q);
        $_SESSION['login'] = true;
        $_SESSION['user'] = $u;
        header("Location: index.php"); exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="box">
  <h2>Login</h2>
  <?php if($error) echo "<p class='error'>$error</p>"; ?>
  <form method="post">
    <label>Username</label>
    <input type="text" name="username" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <button type="submit" name="login">Login</button>
  </form>
</div>
</body>
</html>
