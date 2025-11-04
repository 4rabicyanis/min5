<?php
session_start();
include 'koneksi.php';
$msg = '';
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = md5($_POST['password']);
    $q = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    if (mysqli_num_rows($q) == 1) {
        $user = mysqli_fetch_assoc($q);
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        if ($user['role']=='admin') header('Location: admin.php');
        else if ($user['role']=='guru') header('Location: guru_dashboard.php');
        else header('Location: siswa_dashboard.php');
        exit;
    } else {
        $msg = 'Login gagal: periksa username & password';
    }
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Login - MIN 5 Buleleng</title><link rel="stylesheet" href="style.css"></head><body>
<header><h1>Login</h1></header>
<nav><a href="index.php">Beranda</a></nav>
<div class="container">
  <h3>Masuk ke Dashboard</h3>
  <?php if($msg) echo "<p style='color:red'>{$msg}</p>"; ?>
  <form method="post">
    <div class='form-group'><label>Username</label><input type='text' name='username' required></div>
    <div class='form-group'><label>Password</label><input type='password' name='password' required></div>
    <button type='submit' name='login'>Login</button>
  </form>
  <p class='small'>Akun default: admin / 12345</p>
</div></body></html>