-- KidCare: SQL lengkap (semua tabel + data contoh). Semua data FIKTIF.
-- Cara pakai: phpMyAdmin -> tab "Impor" di halaman utama (jangan klik database dulu) -> pilih file ini -> Impor.
-- Password semua akun demo: Kidcare123  (disimpan dengan md5, sama seperti tabel users milik dosen)

DROP DATABASE IF EXISTS kidcaredb;                                  -- hapus database lama jika ada (impor ulang jadi bersih)
CREATE DATABASE kidcaredb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;   -- buat database baru
USE kidcaredb;                                                      -- mulai bekerja di database ini

-- Tabel users: sama seperti milik dosen (id, user, pass, role) + kolom nama.
CREATE TABLE users (
  id    INT NOT NULL AUTO_INCREMENT PRIMARY KEY,                    -- nomor unik, otomatis
  user  VARCHAR(20) NOT NULL UNIQUE,                                -- username, tidak boleh kembar
  pass  VARCHAR(255) NOT NULL,                                      -- password (md5)
  nama  VARCHAR(100) NOT NULL,                                      -- nama yang ditampilkan
  role  ENUM('bidan','ibu') NOT NULL                                -- hanya dua peran
) ENGINE=InnoDB;

-- Tabel anak: satu baris = satu anak. id_user menunjuk ke akun ibunya.
-- ON DELETE CASCADE: kalau ibu/anak dihapus, data turunannya ikut terhapus.
CREATE TABLE anak (
  id        INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  id_user   INT NOT NULL,                                           -- akun ibu pemilik anak ini
  nama      VARCHAR(100) NOT NULL,
  jk        ENUM('L','P') NOT NULL,                                 -- L = laki-laki, P = perempuan
  tgl_lahir DATE NOT NULL,
  INDEX (id_user),                                                  -- mempercepat pencarian anak milik seorang ibu
  FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabel pemeriksaan: satu baris = satu kali pengukuran satu anak pada satu tanggal.
CREATE TABLE pemeriksaan (
  id       INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  id_anak  INT NOT NULL,
  tanggal  DATE NOT NULL,
  bb       DECIMAL(5,2) NULL,                                       -- berat badan (kg)
  tb       DECIMAL(5,1) NULL,                                       -- tinggi/panjang badan (cm)
  lk       DECIMAL(4,1) NULL,                                       -- lingkar kepala (cm)
  ukur     ENUM('berbaring','berdiri') NULL,                        -- cara mengukur tinggi/panjang
  catatan  VARCHAR(500) NULL,
  UNIQUE KEY (id_anak, tanggal),                                    -- satu anak hanya satu pemeriksaan per tanggal
  FOREIGN KEY (id_anak) REFERENCES anak(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabel imunisasi: riwayat imunisasi yang benar-benar sudah diberikan.
CREATE TABLE imunisasi (
  id       INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  id_anak  INT NOT NULL,
  jenis    VARCHAR(50) NOT NULL,                                    -- nama imunisasi, contoh: BCG
  tanggal  DATE NOT NULL,                                           -- tanggal pemberian
  catatan  VARCHAR(255) NULL,
  FOREIGN KEY (id_anak) REFERENCES anak(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabel pengumuman: sama dengan milik dosen (id, judul, isipengumuman, waktu) + kolom gambar yang di SQL dosen belum ada.
CREATE TABLE pengumuman (
  id            INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  judul         VARCHAR(50) NOT NULL,
  isipengumuman VARCHAR(255) NOT NULL,
  waktu         DATETIME NOT NULL,
  gambar        VARCHAR(100) NULL                                   -- nama file gambar di assets/img2 (kosong = tanpa gambar)
) ENGINE=InnoDB;

-- ===== Data contoh =====
INSERT INTO users (user, pass, nama, role) VALUES
('bidan1', '3362c2c382d9dcf24468227c185b37ca', 'Bidan Contoh',   'bidan'),
('ibu1',   '3362c2c382d9dcf24468227c185b37ca', 'Siti Aminah',    'ibu'),
('ibu2',   '3362c2c382d9dcf24468227c185b37ca', 'Rina Wulandari', 'ibu');

INSERT INTO anak (id_user, nama, jk, tgl_lahir) VALUES
(2, 'Aisyah Putri', 'P', '2025-02-10'),
(2, 'Raka Pratama', 'L', '2022-06-15'),
(3, 'Naufal Hakim', 'L', '2025-08-20');

-- Angka pengukuran di bawah hanya contoh fiktif, bukan standar medis.
INSERT INTO pemeriksaan (id_anak, tanggal, bb, tb, lk, ukur, catatan) VALUES
(1, '2025-08-12',  7.20, 66.0, 42.5, 'berbaring', 'Sehat, aktif'),
(1, '2025-11-11',  8.40, 71.0, 44.0, 'berbaring', 'Mulai MPASI'),
(1, '2026-02-10',  9.30, 76.0, 45.5, 'berbaring', NULL),
(1, '2026-10-14', 10.80, 82.5, 47.0, 'berdiri',   'Nafsu makan baik'),
(2, '2026-10-14', 14.50, 98.0, NULL, 'berdiri',   NULL),
(3, '2026-10-14',  8.60, 70.0, 43.0, 'berbaring', NULL);

INSERT INTO imunisasi (id_anak, jenis, tanggal, catatan) VALUES
(1, 'Hepatitis B', '2025-02-10', 'Saat lahir'),
(1, 'BCG',         '2025-03-10', NULL),
(2, 'BCG',         '2022-07-15', NULL);

INSERT INTO pengumuman (judul, isipengumuman, waktu, gambar) VALUES
('Jadwal Posyandu', 'Posyandu Melati buka tanggal 18 setiap bulan pukul 08.00. Jangan lupa membawa Buku KIA.', '2026-11-09 07:27:08', ''),
('Penimbangan Rutin', 'Penimbangan balita dilakukan setiap bulan. Mohon datang tepat waktu.', '2026-11-10 08:00:00', '');
