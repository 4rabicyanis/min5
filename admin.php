<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role']!='admin') {
    header('Location: login.php'); exit;
}
include 'koneksi.php';
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Admin - MIN 5 Buleleng</title><link rel="stylesheet" href="style.css"></head><body>
<header><h1>Admin Dashboard</h1></header>
<nav><a href="index.php">Beranda</a><a href="admin.php">Dashboard</a><a href="guru.php">Data Guru</a><a href="siswa.php">Data Siswa</a><a href="kontak.php">Kontak</a><a href="logout.php">Logout</a></nav>
<div class="container">
  <h2>Selamat datang, <?php echo $_SESSION['username']; ?></h2>
  <p>Gunakan menu berikut untuk mengelola data.</p>
  <ul>
    <li><a href="admin_guru.php">Kelola Data Guru</a></li>
    <li><a href="admin_siswa.php">Kelola Data Siswa</a></li>
    <li><a href="logout.php">Logout</a></li>
  </ul>
</div></body></html>