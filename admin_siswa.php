<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role']!='admin') { header('Location: login.php'); exit; }
include 'koneksi.php';

if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kelas = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    mysqli_query($koneksi, "INSERT INTO siswa (nama,kelas,alamat) VALUES ('$nama','$kelas','$alamat')");
    header('Location: admin_siswa.php'); exit;
}

if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM siswa WHERE id=$id");
    header('Location: admin_siswa.php'); exit;
}

if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $res = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id=$id");
    $siswa = mysqli_fetch_assoc($res);
}

if (isset($_POST['edit_submit'])) {
    $id = intval($_POST['id']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kelas = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    mysqli_query($koneksi, "UPDATE siswa SET nama='$nama', kelas='$kelas', alamat='$alamat' WHERE id=$id");
    header('Location: admin_siswa.php'); exit;
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Kelola Siswa</title><link rel="stylesheet" href="style.css"></head><body>
<header><h1>Kelola Data Siswa</h1></header>
<nav><a href="admin.php">Dashboard</a><a href="admin_guru.php">Guru</a><a href="admin_siswa.php">Siswa</a><a href="logout.php">Logout</a></nav>
<div class="container">
  <h3>Tambah Siswa</h3>
  <form method="post">
    <div class='form-group'><label>Nama</label><input type='text' name='nama' required></div>
    <div class='form-group'><label>Kelas</label><input type='text' name='kelas' required></div>
    <div class='form-group'><label>Alamat</label><input type='text' name='alamat'></div>
    <button name='tambah' type='submit'>Tambah</button>
  </form>

  <h3>Daftar Siswa</h3>
  <table>
    <tr><th>No</th><th>Nama</th><th>Kelas</th><th>Alamat</th><th>Aksi</th></tr>
    <?php
    $q = mysqli_query($koneksi, "SELECT * FROM siswa ORDER BY id DESC");
    $no = 1;
    while($r = mysqli_fetch_assoc($q)){
        echo "<tr><td>{$no}</td><td>{$r['nama']}</td><td>{$r['kelas']}</td><td>{$r['alamat']}</td><td class='actions'><a href='admin_siswa.php?edit={$r['id']}'>Edit</a><a href='admin_siswa.php?hapus={$r['id']}' class='btn-danger'>Hapus</a></td></tr>";
        $no++;
    }
    ?>
  </table>

  <?php if(isset($siswa)){ ?>
    <h3>Edit Siswa</h3>
    <form method="post">
      <input type="hidden" name="id" value="<?php echo $siswa['id']; ?>">
      <div class='form-group'><label>Nama</label><input type='text' name='nama' required value="<?php echo $siswa['nama']; ?>"></div>
      <div class='form-group'><label>Kelas</label><input type='text' name='kelas' required value="<?php echo $siswa['kelas']; ?>"></div>
      <div class='form-group'><label>Alamat</label><input type='text' name='alamat' value="<?php echo $siswa['alamat']; ?>"></div>
      <button name='edit_submit' type='submit'>Simpan Perubahan</button>
    </form>
  <?php } ?>

</div></body></html>