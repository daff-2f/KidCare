<?php
session_start();                                         // mulai session (ingatan server tentang pengunjung)
error_reporting(0);                                     // sembunyikan pesan error PHP (saat debug ubah jadi E_ALL)
//ganti ini biar bisa liat error error_reporting(E_ALL);
//ini_set('display_errors', 1);
date_default_timezone_set("asia/jakarta");               // zona waktu WIB
$pesan = "";                                             // Menyiapkan variabel kosong untuk menampung pesan error jika login gagal.

// Tampilan awal: pengunjung yang belum login dan belum menekan tombol Masuk melihat halaman beranda dulu
if (!isset($_SESSION['login']) && !isset($_GET['masuk']) && !isset($_POST['clogin'])) {   // Mengecek apakah pengunjung belum login, URL-nya tidak pakai ?masuk, dan tidak sedang mengirim form login.
  require 'beranda.html';                                // Jika syarat di atas terpenuhi, tampilkan halaman depan beranda.html.
  exit;                                                  // berhenti: bagian login di bawah tidak dijalankan
}

if (isset($_SESSION['login'])) {                         // Jika pengguna ternyata sudah login sebelumnya, masuk ke blok ini.
  if (isset($_SESSION['bidan'])) {
    header("location: ./bidan");                         // bidan ke folder bidan
    exit;
  } elseif (isset($_SESSION['ibu'])) {
    header("location: ./ibu");                           // ibu ke folder ibu
    exit;
  }
} else {
  require_once 'config.php';                             // Memuat file config.php
  $db = new Database();                                  // Membuat objek koneksi database dari class Database.

  if (isset($_POST['clogin'])) {                         // Mengecek apakah tombol Masuk (name="clogin") sudah diklik dan dikirim lewat metode POST.
    $user = addslashes($_POST['tuser']);                 // Mengambil input username (tuser) dan memberi \ sebelum tanda kutip agar tanda kutip tidak merusak susunan query.
    $pass = md5($_POST['tpass']);                        // password diacak dengan md5

    $ada = $db->countWhere("users", ['user' => $user, 'pass' => $pass]);   // Menghitung berapa banyak akun di tabel users yang cocok dengan $user dan $pass tersebut.
    if ($ada > 0) {
      $data = $db->get("users", ['user' => $user]);      // ambil data akunnya
      $role = $data['role'];                             // peran: bidan atau ibu

      $_SESSION['login'] = true;                         // Menyimpan penanda di session bahwa pengguna sudah berhasil login.
      $_SESSION['id'] = $data['id'];                     // Menyimpan ID akun ke session (berguna agar data anak yang tampil bisa difilter sesuai akunnya).
      $_SESSION['nama'] = $data['nama'];                 // Menyimpan nama pengguna ke session untuk ditampilkan di halaman.
      if ($role == "bidan") {
        $_SESSION['bidan'] = true;                       // jika role bidan, arahkan ke folder bidan
        header("location: ./bidan");
        exit;
      } elseif ($role == "ibu") {
        $_SESSION['ibu'] = true;                         // jika role ibu, arahkan ke folder ibu
        header("location: ./ibu");
        exit;
      }
    } else {
      $pesan = "Username atau password salah.";          // login gagal
    }
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>KidCare - Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="login-wrap">
  <div class="container" style="max-width:440px">
    <div class="text-center mb-4"><span class="brand fs-3"><i class="bi bi-balloon-heart-fill"></i> KidCare</span>
      <div class="text-muted small">Pendamping Buku KIA digital</div></div>
    <div class="kartu p-4">
      <h1 class="h5 fw-bold mb-3">Masuk ke akun</h1>
      <?php if ($pesan != ""): ?><div class="alert alert-danger py-2"><?= htmlspecialchars($pesan) ?></div><?php endif; ?>   <!-- tampilkan pesan jika ada -->
      <form action="#" method="post">                                                               <!-- dikirim ke halaman ini lewat POST -->
        <div class="mb-3">
          <label class="form-label" for="tuser">Username</label>
          <input id="tuser" name="tuser" type="text" class="form-control" required autofocus>      <!-- nama "tuser"-->
        </div>
        <div class="mb-3">
          <label class="form-label" for="tpass">Password</label>
          <div class="input-group">
            <input id="tpass" name="tpass" type="password" class="form-control" required>          <!-- nama "tpass" sama seperti kode dosen -->
            <button type="button" class="btn btn-outline-secondary" id="tombolMata" aria-label="Tampilkan atau sembunyikan password"><i class="bi bi-eye" id="ikonMata"></i></button>
          </div>
        </div>
        <input type="submit" class="btn btn-kc w-100" value="Masuk" name="clogin">                  <!-- nama "clogin" sama seperti kode dosen -->
      </form>
    </div>
    <p class="text-center small text-muted mt-3">Akun ibu dibuat oleh bidan di Posyandu. <a href="./">Kembali ke beranda</a></p>   <!-- tautan ke halaman beranda -->
  </div>
</div>
<script>
  // Ikon mata: klik untuk menampilkan atau menyembunyikan password
  document.getElementById('tombolMata').addEventListener('click', function () {
    var kolom = document.getElementById('tpass');                       // kolom password
    var ikon = document.getElementById('ikonMata');                     // ikon mata
    var tampil = kolom.type === 'password';                             // sekarang tersembunyi?
    kolom.type = tampil ? 'text' : 'password';                          // ganti jenis kolom
    ikon.className = tampil ? 'bi bi-eye-slash' : 'bi bi-eye';          // ganti gambar ikon
  });
</script>
</body>
</html>