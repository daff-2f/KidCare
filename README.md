# KidCare
### Aplikasi Pendamping Digital Buku KIA untuk Posyandu

KidCare merupakan aplikasi berbasis web yang dikembangkan untuk membantu proses pencatatan, pemantauan, dan pengelolaan informasi kesehatan ibu dan anak di lingkungan Posyandu.

Aplikasi ini dirancang sebagai pendamping digital Buku Kesehatan Ibu dan Anak (KIA) untuk mempermudah Bidan dalam mengelola data ibu, anak, pemeriksaan pertumbuhan, hasil skrining, serta riwayat imunisasi.

---

## Tujuan Pengembangan

Pengembangan KidCare bertujuan untuk:

- Membantu digitalisasi pencatatan data ibu dan anak.
- Mempermudah pengelolaan riwayat pemeriksaan anak.
- Membantu pemantauan pertumbuhan anak melalui skrining antropometri.
- Menyediakan informasi pertumbuhan anak yang dapat diakses oleh ibu.
- Mempermudah penyampaian informasi melalui fitur pengumuman.

## Fitur Aplikasi

### 1. Bidan

Bidan memiliki akses untuk mengelola data dan informasi dalam aplikasi.

Fitur yang tersedia:

- Dashboard: Menampilkan ringkasan jumlah ibu, anak, dan pemeriksaan.
- Data Ibu: Mengelola akun dan informasi ibu.
- Data Anak: Mengelola informasi anak yang terdaftar.
- Pemeriksaan: Mencatat hasil pengukuran berat badan, tinggi atau panjang badan, dan lingkar kepala anak.
- Skrining Pertumbuhan: Menampilkan hasil skrining antropometri berdasarkan data pemeriksaan.
- Grafik Pertumbuhan: Membantu visualisasi perkembangan pengukuran anak.
- Imunisasi: Mengelola pencatatan riwayat imunisasi anak.
- Pengumuman: Menyampaikan informasi kepada pengguna.
- Pengaturan Akun: Mengelola informasi akun Bidan.

### 2. Ibu

Ibu memiliki akses untuk melihat informasi anak yang terhubung dengan akunnya.

Fitur yang tersedia:

- Dashboard: Menampilkan ringkasan informasi anak.
- Data Anak: Melihat informasi anak.
- Riwayat Pemeriksaan: Melihat catatan pemeriksaan anak.
- Hasil Skrining: Melihat hasil skrining pertumbuhan dan kategorinya.
- Grafik Pertumbuhan: Melihat perkembangan pengukuran anak.
- Riwayat Imunisasi: Melihat catatan imunisasi anak.
- Pengumuman: Membaca informasi dari Bidan.
- Pengaturan Akun: Mengelola informasi akun pribadi.

---

## Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP Native | Pemrosesan logika aplikasi |
| MySQL / MariaDB | Pengelolaan database |
| PDO | Koneksi dan interaksi database |
| HTML | Struktur halaman web |
| CSS | Pengaturan tampilan |
| Bootstrap 5 | Komponen dan desain responsif |
| Bootstrap Icons | Ikon antarmuka |
| JavaScript | Interaksi pada halaman |
| Chart.js | Visualisasi grafik pertumbuhan |
| XAMPP | Lingkungan pengembangan lokal |

---

## Instalasi dan Penggunaan

Berikut langkah-langkah untuk menjalankan KidCare secara lokal.

### Persyaratan

- Windows atau sistem operasi lain yang mendukung PHP.
- XAMPP.
- PHP.
- MySQL atau MariaDB.
- Browser web.

### Langkah Instalasi

1. Clone repository
git clone https://github.com/daff-2f/KidCare.git

2. Pindahkan project

Letakkan folder project di dalam direktori:

C:\xampp\htdocs\

3. Buat database

- Jalankan Apache dan MySQL melalui XAMPP.
- Buka phpMyAdmin.
- Buat database bernama `kidcaredb`.
- Import file `database/kidcaredb(1).sql`.

4. Konfigurasi database

- Salin `config.example.php`.
- Ubah nama salinannya menjadi `config.php`.
- Sesuaikan konfigurasi koneksi database dengan lingkungan lokal.

5. Jalankan aplikasi

Buka browser dan akses:
http://localhost/KidCare/
Sesuaikan alamat tersebut dengan nama folder project yang digunakan.

---

## Skrining Pertumbuhan Anak

KidCare menyediakan fitur skrining antropometri untuk membantu pemantauan pertumbuhan anak.

Indikator yang digunakan meliputi:

| Indikator | Keterangan |
|---|---|
| BB/U | Berat Badan menurut Umur |
| TB/U atau PB/U | Tinggi atau Panjang Badan menurut Umur |
| BB/TB atau BB/PB | Berat Badan menurut Tinggi atau Panjang Badan |

Sistem menyimpan hasil pengukuran dan riwayat skrining berdasarkan pemeriksaan anak.

Perhitungan Z-Score digunakan untuk membantu menentukan kategori antropometri berdasarkan nilai yang diperoleh.

Catatan keterbatasan:

Referensi Z-Score yang digunakan pada implementasi saat ini masih berupa data simulasi/internal dan belum merupakan integrasi penuh dengan tabel standar resmi WHO atau Kementerian Kesehatan.

Hasil skrining berfungsi sebagai informasi pendukung pemantauan pertumbuhan, bukan diagnosis medis.

---

## Pencatatan Imunisasi

Fitur imunisasi digunakan untuk mencatat dan menampilkan riwayat imunisasi anak berdasarkan informasi yang dimasukkan oleh Bidan.

Riwayat imunisasi hanya seakurat data yang dimasukkan. Fitur ini merupakan pencatatan riwayat, bukan sistem penentu otomatis bahwa seorang anak telah memenuhi seluruh jadwal imunisasi resmi.

---

## Hak Akses Pengguna

KidCare memiliki dua jenis pengguna:

| Role | Hak Akses |
|---|---|
| Bidan | Mengelola data ibu, anak, pemeriksaan, skrining, imunisasi, dan pengumuman. |
| Ibu | Melihat informasi dan riwayat anak yang terhubung dengan akunnya. |

Setiap pengguna memiliki akses berdasarkan peran masing-masing.

---