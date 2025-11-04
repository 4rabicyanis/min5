<?php include 'koneksi.php'; ?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Data Siswa - MIN 5 Buleleng</title><link rel="stylesheet" href="style.css"></head><body>
<header><h1>Data Siswa</h1></header>
<nav><a href="index.php">Beranda</a><a href="profil.php">Profil</a><a href="guru.php">Data Guru</a><a href="siswa.php">Data Siswa</a><a href="kontak.php">Kontak</a><a href="login.php">Login</a></nav>
<div class="container">
  <h2>Daftar Siswa</h2>
  <p><a href="login.php">(Login sebagai admin untuk tambah/edit/hapus)</a></p>
  <table>
    <tr><th>No</th><th>Nama</th><th>Kelas</th><th>Alamat</th></tr>
    <?php
    $q = mysqli_query($koneksi, "SELECT * FROM siswa ORDER BY id DESC");
    $no = 1;
    while($r = mysqli_fetch_assoc($q)){
        echo "<tr><td>{$no}</td><td>{$r['nama']}</td><td>{$r['kelas']}</td><td>{$r['alamat']}</td></tr>";
        $no++;
    }
    ?>
  </table>
</div></body></html>