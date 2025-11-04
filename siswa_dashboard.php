<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role']!='siswa') { header('Location: login.php'); exit; }
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Siswa Dashboard</title><link rel="stylesheet" href="style.css"></head><body>
<header><h1>Dashboard Siswa</h1></header>
<nav><a href="index.php">Beranda</a><a href="logout.php">Logout</a></nav>
<div class="container">
  <h2>Selamat datang, <?php echo $_SESSION['username']; ?></h2>
  <p>Fitur untuk siswa bisa ditambahkan di sini (nilai, tugas, materi).</p>
</div></body></html>