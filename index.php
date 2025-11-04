<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MIN 5 Buleleng</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    /* Reset dan font */
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Poppins', sans-serif; background: #FFFFFF; color: #333; line-height: 1.6; }

    /* HEADER */
    .header {
      background: linear-gradient(135deg, #228B22, #00f2fe);
      color: white;
      text-align: center;
      padding: 30px 15px;
    }
    .header img { max-width: 120px; border-radius: 10px; margin-bottom: 10px; }
    .header h1 { font-size: 3rem; font-weight: 700; margin-bottom: 5px; }
    .header p { font-size: 1.5rem; font-weight: 500; }

    /* NAVIGASI */
    nav {
      display: flex; justify-content: center; gap: 20px;
      background: #fff; padding: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); flex-wrap: wrap;
    }
    nav a {
      text-decoration: none; color: #4facfe; font-weight: 600; padding: 8px 14px; border-radius: 8px;
      transition: 0.3s; font-size: 22px;
    }
    nav a:hover { background: #4facfe; color: white; }

    /* SLIDER (JS) */
.slider {
  position: relative;
  max-width: 800px;   /* atur lebar maksimal, contoh 800px */
  height: 300px;      /* tinggi slider */
  margin: 0 auto 30px;/* biar center dan ada jarak bawah */
  overflow: hidden;
  border-radius: 10px;
}

.slider img {
  width: 100%;
  height: 100%;       /* isi penuh kontainer */
  object-fit: cover;  /* gambar tetap rapi */
  display: none;
  border-radius: 10px;
}

    /* CONTAINER */
    .container { max-width: 1000px; margin: 0 auto; padding: 20px; }
    .section-title { font-size: 2rem; color: #4facfe; margin-bottom: 15px; text-align: center; }
    .container h3 { font-size: 1.5rem; margin-top: 20px; margin-bottom: 10px; color: #333; text-align:left; }
    .container p, .container li { font-size: 1.1rem; margin-bottom: 8px; color: #555; text-align:justify; text-justify:inter-word; }
    .container ul { list-style: disc inside; margin-bottom: 15px; color:#555 }

    /* BERITA */
    .news { display: grid; grid-template-columns: repeat(auto-fit,minmax(250px,1fr)); gap: 20px; margin-bottom: 30px; }
    .news-card { background: #fff; border-radius: 10px; box-shadow: 0 3px 6px rgba(0,0,0,0.1); overflow: hidden; }
    .news-card img { width: 100%; height: 300px; object-fit: cover; }
    .news-card .news-content { padding: 10px; }

/* GALERI */
.gallery {
  display: grid;
  grid-template-columns: repeat(3, 1fr); /* 3 kolom */
  gap: 5px;
  margin-bottom: 10px;
}

.gallery img {
  width: 100%;         /* gambar isi penuh kolom */
  height: 300px;       /* tinggi seragam 300px */
  object-fit: cover;   /* biar crop rapi */
  border-radius: 5px;
}

    /* STRUKTUR ORGANISASI */
    .organization { display: grid; grid-template-columns: repeat(auto-fit,minmax(200px,1fr)); gap: 20px; margin-bottom: 30px; }
    .org-card { background: #fff; border-radius: 10px; text-align: center; padding: 15px; box-shadow: 0 3px 6px rgba(0,0,0,0.1); }
    .org-card img { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin-bottom: 10px; }
    .org-card h4 { font-size: 1.2rem; margin-bottom: 5px; color: #4facfe; }
    .org-card p { font-size: 1rem; color: #555; }

    /* FASILITAS */
    .facilities { display: grid; grid-template-columns: repeat(auto-fit,minmax(200px,1fr)); gap: 15px; margin-bottom: 30px; }
    .fac-card { background: #fff; border-radius: 10px; padding: 15px; text-align: center; box-shadow: 0 3px 6px rgba(0,0,0,0.1); }
    .fac-card img { width: 100%; height: 120px; object-fit: cover; border-radius: 8px; margin-bottom: 10px; }
    .fac-card h4 { color: #4facfe; font-size: 1.1rem; }

    /* SECTION: LOKASI SEKOLAH */
.location-section {
  margin: 50px 0;             /* jarak atas bawah */
  text-align: center;         /* judul di tengah */
}

.location-section .section-title {
  font-size: 24px;
  margin-bottom: 20px;
  font-weight: bold;
  color: #333;                /* sesuaikan warna judul*

    /* FOOTER */
    footer { background: #4facfe; color: white; text-align: center; padding: 20px 10px; }

    @media (max-width: 600px) {
      .header h1 { font-size: 1.5rem; }
      .header p { font-size: 0.9rem; }
      .slider { height: 200px; }
      .slider img { height: 200px; }
    }
  </style>
</head>
<body>

  <!-- HEADER -->
  <div class="header">
    <img src="images/logo MIN 5 Buleleng.png" alt="Logo MIN 5 Buleleng">
    <h1>MIN 5 BULELENG</h1>
    <p>TERWUJUDNYA MADRASAH UNGGUL, BERPRESTASI, KOMPETITIF YANG BERKARAKTER PANCASILA DAN RAHMATAN LIL'ALAMIN</p>
  </div>

  <!-- NAVIGASI -->
  <nav>
    <a href="index.php">Beranda</a>
    <a href="profil.php">Profil</a>
    <a href="guru.php">Data Guru</a>
    <a href="siswa.php">Data Siswa</a>
    <a href="kontak.php">Kontak</a>
    <a href="login.php">Login</a>
  </nav>

  <!-- SLIDER -->
  <div class="slider">
    <img class="slides" src="images/GAMBAR1.JPEG" alt="GAMBAR 1">
    <img class="slides" src="images/GAMBAR2.JPEG" alt="GAMBAR 2">
    <img class="slides" src="images/GAMBAR3.JPEG" alt="GAMBAR 3">
  </div>

  <script>
    // Slider otomatis JS
    let index = 0;
    const slides = document.querySelectorAll('.slides');
    function showSlide() {
      slides.forEach((s,i)=> s.style.display = i===index ? 'block':'none');
      index = (index + 1) % slides.length;
      setTimeout(showSlide, 3000); // ganti tiap 5 detik
    }
    showSlide();
  </script>

  <!-- TENTANG SEKOLAH -->
  <div class="container">
    <h2 class="section-title">SEJARAH MIN 5 BULELENG</h2>
    <p>Madrasah Ibtidaiyah Negeri (MIN) 5 Buleleng awalnya bernama MIS “Nurul Huda” Gondol yang berdiri pada 1 April 1960 di Desa Penyabangan, Kecamatan Gerokgak, Buleleng. Setelah hampir lima dekade berstatus swasta, pada 6 Maret 2009 madrasah ini resmi dinegerikan dan berubah nama menjadi MIN 5 Buleleng. Selanjutnya, melalui SK Operasional Tahun 2016, sekolah ini semakin berkembang dengan dukungan pemerintah dan masyarakat. Kini, MIN 5 Buleleng berakreditasi A, memiliki ratusan siswa, guru profesional, serta aktif meraih prestasi di tingkat kabupaten maupun provinsi, sehingga dikenal sebagai salah satu madrasah unggulan di Buleleng.</p>

    <h3>Visi</h3>
    <p>Terwujudnya Madrasah Unggul, Berprestasi, Kompetitif Yang Berkarakter Pancasila dan Rahmatan Lil'alamin.</p>

    <h3>Misi</h3>
    <ul>
      <li>Menanamkan nilai-nilai agama Islam sejak dini.</li>
      <li>Meningkatkan kualitas pembelajaran kreatif dan menyenangkan.</li>
      <li>Mendorong prestasi akademik dan non-akademik siswa.</li>
      <li>Menciptakan lingkungan sekolah aman dan bersih.</li>
      <li>Mengembangkan potensi siswa melalui ekstrakurikuler.</li>
    </ul>
  </div>

  <!-- BERITA TERBARU -->
  <div class="container">
    <h2 class="section-title">Berita & Pengumuman</h2>
    <div class="news">
      <div class="news-card">
        <img src="images/OBA1.JPEG" alt="Berita 1">
        <div class="news-content">
          <h3>Juara 1 Lomba OBA Tingkat Provinsi Bali</h3>
          <p>Dengan bangga, MIN 5 Buleleng berhasil meraih Juara 1 Lomba OBA (Olimpiade Bahasa Arab) Tingkat Provinsi Bali. Prestasi ini merupakan hasil kerja keras siswa dan dukungan penuh dari guru serta seluruh civitas madrasah. Keberhasilan ini menunjukkan komitmen MIN 5 Buleleng dalam mengembangkan bakat akademik siswa sekaligus meningkatkan kualitas pendidikan bahasa Arab di tingkat provinsi..</p>
        </div>
      </div>
      <div class="news-card">
        <img src="images/GAMBAR4.JPEG" alt="Berita 2">
        <div class="news-content">
          <h3>MIN 5 Raih Juara PORMI</h3>
          <p>MIN 5 Buleleng kembali menorehkan prestasi gemilang di ajang GO PORMI Provinsi Bali 2025. Siswa-siswi berhasil meraih juara di berbagai cabang olahraga seperti sepak bola, tenis meja, lari putra, bulutangkis, hingga lompat jauh. Keberhasilan ini menjadi bukti kerja keras, semangat juang, serta dukungan penuh dari para guru dan orang tua. MIN 5 Buleleng siap terus menginspirasi dan membawa nama baik Buleleng di tingkat provinsi maupun nasional., .</p>
        </div>
      </div>
    </div>
  </div>

  <!-- GALERI FOTO -->
<div class="container">
  <h2 class="section-title">Galeri Foto</h2>
  <div class="gallery">
    <img src="images/GAMBAR5.JPG" alt="slider1">
    <img src="images/GAMBAR6.JPG" alt="slider2">
    <img src="images/GAMBAR7.JPG" alt="slider3">
    <img src="images/GAMBAR8.JPG" alt="slider4">
    <img src="images/GAMBAR9.JPG" alt="slider5">
    <img src="images/GAMBAR10.JPG" alt="slider6">
  </div>
</div>

  <!-- STRUKTUR ORGANISASI -->
  <div class="container">
    <h2 class="section-title">Struktur Organisasi</h2>
    <div class="organization">
      <div class="org-card">
        <img src="images/kepala.jpg" alt="Kepala Sekolah">
        <h4>Kepala Madrasah</h4>
        <p>Hj. Habibah, S.Ag</p>
      </div>
      <div class="org-card">
        <img src="images/guru1.jpg" alt="Wakil Kepala">
        <h4>Koordinator Bidang Kurikulum, S.Pd.</h4>
        <p>Utami Nurul hasanah, S.Pd</p>
      </div>
      <div class="org-card">
        <img src="images/guru2.jpg" alt="Wakil Kepala">
        <h4>Koordinator Bidang Kesiswaan</h4>
        <p>H. Irham, S.Pd.I</p>
      </div>
      <div class="org-card">
        <img src="images/guru3.jpg" alt="Wakil Kepala">
        <h4>Koordinator Bidang Sarpras</h4>
        <p>Saihudin, M.Pd.I</p>
      </div>
    </div>
  </div>

  <!-- FASILITAS SEKOLAH -->
  <div class="container">
    <h2 class="section-title">Fasilitas Sekolah</h2>
    <div class="facilities">
      <div class="fac-card"><img src="images/lab.jpg" alt="Laboratorium"><h4>Mushalla</h4></div>
      <div class="fac-card"><img src="images/perpus.jpg" alt="Perpustakaan"><h4>Perpustakaan</h4></div>
      <div class="fac-card"><img src="images/kelas.jpg" alt="Kelas"><h4>Ruang Kelas</h4></div>
      <div class="fac-card"><img src="images/guru.jpg" alt="Guru"><h4>Ruang Guru</h4></div>
    </div>
  </div>

  <!-- LOKASI SEKOLAH -->
<section class="location-section">
  <div class="container contact">
    <h2 class="section-title">Lokasi Sekolah</h2>
    <div class="map-container">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3948.67918055059!2d114.690043!3d-8.199006!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd1f07f9d45c3b9%3A0x7e58f4080e768f32!2sMIN%205%20Buleleng!5e0!3m2!1sid!2sid!4v1693651234567!5m2!1sid!2sid" 
        width="600" 
        height="450" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>
  </div>
</section>

  <!-- FOOTER -->
  <footer>
    <p>&copy; <?php echo date("Y"); ?> MIN 5 Buleleng. Semua Hak Dilindungi.</p>
    <p>Alamat: Penyabangan, Gerokgak, Buleleng, Bali</p>
  </footer>

</body>
</html>
