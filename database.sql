CREATE DATABASE IF NOT EXISTS min5_db;
USE min5_db;

-- tabel users untuk login
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','guru','siswa') NOT NULL
);

-- tabel guru
CREATE TABLE IF NOT EXISTS guru (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(150) NOT NULL,
  mapel VARCHAR(100) NOT NULL,
  telp VARCHAR(30)
);

-- tabel siswa
CREATE TABLE IF NOT EXISTS siswa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(150) NOT NULL,
  kelas VARCHAR(30) NOT NULL,
  alamat VARCHAR(255)
);

-- contoh data users
INSERT INTO users (username, password, role) VALUES
('admin', MD5('12345'), 'admin'),
('guru1', MD5('guru123'), 'guru'),
('siswa1', MD5('siswa123'), 'siswa');

-- contoh data guru
INSERT INTO guru (nama, mapel, telp) VALUES
('Ahmad Fauzi, S.Pd.I', 'Al-Qur''an Hadis', '081234567890'),
('Siti Aminah, S.Pd', 'Bahasa Indonesia', '081298765432'),
('Muhammad Yusuf, S.Pd', 'Matematika', '081377766655');

-- contoh data siswa
INSERT INTO siswa (nama, kelas, alamat) VALUES
('Rahmat Hidayat', '6A', 'Desa A'),
('Aisyah Putri', '6A', 'Desa B'),
('Bagus Santoso', '6B', 'Desa C');
