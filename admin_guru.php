<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role']!='admin') { header('Location: login.php'); exit; }
include 'koneksi.php';

// tambah
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $mapel = mysqli_real_escape_string($koneksi, $_POST['mapel']);
    $telp = mysqli_real_escape_string($koneksi, $_POST['telp']);
    mysqli_query($koneksi, "INSERT INTO guru (nama,mapel,telp) VALUES ('$nama','$mapel','$telp')");
    header('Location: admin_guru.php'); exit;
}

// hapus
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM guru WHERE id=$id");
    header('Location: admin_guru.php'); exit;
}

// edit - tampilkan & proses
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $res = mysqli_query($koneksi, "SELECT * FROM guru WHERE id=$id");
    $guru = mysqli_fetch_assoc($res);
}

if (isset($_POST['edit_submit'])) {
    $id = intval($_POST['id']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $mapel = mysqli_real_escape_string($koneksi, $_POST['mapel']);
    $telp = mysqli_real_escape_string($koneksi, $_POST['telp']);
    mysqli_query($koneksi, "UPDATE guru SET nama='$nama', mapel='$mapel', telp='$telp' WHERE id=$id");
    header('Location: admin_guru.php'); exit;
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Kelola Guru</title><link rel="stylesheet" href="style.css"></head><body>
<header><h1>Kelola Data Guru</h1></header>
<nav><a href="admin.php">Dashboard</a><a href="admin_guru.php">Guru</a><a href="admin_siswa.php">Siswa</a><a href="logout.php">Logout</a></nav>
<div class="container">
  <h3>Tambah Guru</h3>
  <form method="post">
    <div class='form-group'><label>Nama</label><input type='text' name='nama' required></div>
    <div class='form-group'><label>Mata Pelajaran</label><input type='text' name='mapel' required></div>
    <div class='form-group'><label>Telepon</label><input type='text' name='telp'></div>
    <button name='tambah' type='submit'>Tambah</button>
  </form>

  <h3>Daftar Guru</h3>
  <table>
    <tr><th>No</th><th>Nama</th><th>Mapel</th><th>Telp</th><th>Aksi</th></tr>
    <?php
    $q = mysqli_query($koneksi, "SELECT * FROM guru ORDER BY id DESC");
    $no = 1;
    while($r = mysqli_fetch_assoc($q)){
        echo "<tr><td>{$no}</td><td>{$r['nama']}</td><td>{$r['mapel']}</td><td>{$r['telp']}</td><td class='actions'><a href='admin_guru.php?edit={$r['id']}'>Edit</a><a href='admin_guru.php?hapus={$r['id']}' class='btn-danger'>Hapus</a></td></tr>";
        $no++;
    }
    ?>
  </table>

  <?php if(isset($guru)){ ?>
    <h3>Edit Guru</h3>
    <form method="post">
      <input type="hidden" name="id" value="<?php echo $guru['id']; ?>">
      <div class='form-group'><label>Nama</label><input type='text' name='nama' required value="<?php echo $guru['nama']; ?>"></div>
      <div class='form-group'><label>Mata Pelajaran</label><input type='text' name='mapel' required value="<?php echo $guru['mapel']; ?>"></div>
      <div class='form-group'><label>Telepon</label><input type='text' name='telp' value="<?php echo $guru['telp']; ?>"></div>
      <button name='edit_submit' type='submit'>Simpan Perubahan</button>
    </form>
  <?php } ?>

</div></body></html>