-- Database sistem data mahasiswa (MySQL / MariaDB)
CREATE DATABASE IF NOT EXISTS db_mahasiswa
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_mahasiswa;

DROP TABLE IF EXISTS mahasiswa;
CREATE TABLE mahasiswa (
  id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nim       VARCHAR(20)  NOT NULL,
  nama      VARCHAR(100) NOT NULL,
  jurusan   VARCHAR(100) NOT NULL,
  email     VARCHAR(100) DEFAULT NULL,
  angkatan  YEAR         DEFAULT NULL,
  alamat    TEXT         DEFAULT NULL,
  created_at TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_nim (nim)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO mahasiswa (nim, nama, jurusan, email, angkatan, alamat) VALUES
('2023001', 'Andi Pratama',  'Teknik Informatika', 'andi@example.com',  2023, 'Makassar'),
('2023002', 'Siti Rahma',    'Sistem Informasi',   'siti@example.com',  2023, 'Gowa'),
('2022015', 'Budi Santoso',  'Teknik Informatika', 'budi@example.com',  2022, 'Maros');
