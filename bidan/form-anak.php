<?php
$id = (int)($_GET['id'] ?? 0);                    // Ambil id anak dari alamat URL (0 artinya tambah baru; angka > 0 artinya ubah data yang sudah ada).
$data = [];                                       
$error = [];                                      //Siapkan array kosong $data untuk menampung data anak saat mode ubah, dan $error untuk menampung pesan kesalahan

$ibuList = $db->sql("select id, nama from users where role = 'ibu' order by nama");   // Ambil daftar akun yang perannya ibu dari database, diurutkan sesuai nama, buat ditampilkan di pilihan dropdown.

if ($id > 0) {                                    // mode ubah: ambil data anak
  $data = $db->get("anak", ['id' => $id]);  // ambil data anak berdasarkan id. Kalau id-nya nggak ada di database, langsung arahkan balik ke halaman daftar anak lalu hentikan eksekusi file ini.
  if (!$data) {                                   // id tidak ada
    echo "<script>window.location.assign('./?page=anak');</script>";   // kembali ke daftar
    return;
  }
}

$nilaiIbu = $data['id_user'] ?? (int)($_GET['ibu'] ?? 0);   // ibu terpilih: dari data anak, atau dari tombol "+ Anak" di daftar ibu
$nilaiNama = $data['nama'] ?? '';                 // isi awal kolom
$nilaiJk = $data['jk'] ?? '';  //Saat ubah data, ambil jenis kelamin yang tersimpan (L atau P); saat tambah baru, biarkan kosong ('').
$nilaiTgl = $data['tgl_lahir'] ?? ''; //Saat ubah data, ambil tanggal lahir yang tersimpan; saat tambah baru, biarkan kosong ('').

if (isset($_POST['csimpan'])) {                   // tombol Simpan ditekan? jika belum maka kode dibawah tidak akan dijalankan
  $tibu = (int)($_POST['tibu'] ?? 0);             // Mengambil data dari input bernama tibu. Tanda ?? 0 memberi nilai cadangan 0 jika datanya kosong/tidak ada, lalu (int) memaksa hasilnya menjadi bilangan bulat (integer).
  $tnama = trim($_POST['tnama'] ?? '');           // Mengambil data dari input tnama. Fungsi trim() menghapus spasi berlebih di awal dan akhir teks (misalnya jika pengguna tidak sengaja mengetik " Daffa " akan dirapikan menjadi "Daffa").
  $tjk = $_POST['tjk'] ?? '';                     // Mengambil nilai pilihan jenis kelamin (L atau P) dari input bernama tjk, atau mengisinya dengan teks kosong '' jika belum dipilih.
  $ttgl = trim($_POST['ttgl'] ?? '');             // Mengambil data tanggal lahir dari input ttgl dan membersihkan spasi di awal/akhirnya

  // Ibu harus benar-benar ada dan berperan ibu (mencegah anak ditempelkan ke akun bidan atau id ngawur)
  if ($db->countWhere("users", ['id' => $tibu, 'role' => 'ibu']) == 0) { // Mengecek ke tabel users di database apakah ada data dengan id sesuai pilihan dan berstatus role sebagai 'ibu'. Jika hasilnya 0 (tidak ditemukan), maka pengguna dianggap belum memilih ibu yang valid.
    $error[] = 'Pilih ibu dari daftar.';
  }
  if ($tnama == '' || strlen($tnama) > 100) {     // Memeriksa dua syarat: apakah nama dibiarkan kosong (== '') ATAU (||) panjang hurufnya lebih dari 100 karakter (strlen($tnama) > 100). Jika salah satu terpenuhi, muncul pesan error.
    $error[] = 'Nama anak wajib diisi (maksimal 100 karakter).';
  }
  if ($tjk != 'L' && $tjk != 'P') {               // Memastikan nilai yang masuk hanya 'L' atau 'P'. Jika nilainya bukan 'L' DAN (&&) juga bukan 'P' (misalnya kosong atau dimanipulasi), maka dianggap tidak sah.
    $error[] = 'Pilih jenis kelamin.';
  }
  $tglObj = DateTime::createFromFormat('Y-m-d', $ttgl);               // coba ubah teks $ttgl menjadi tanggal
  if (!$tglObj || $tglObj->format('Y-m-d') != $ttgl) {                // gagal / tanggal tidak ada di kalender (misal 2026-02-35)
    $error[] = 'Tanggal lahir tidak valid.';
  } elseif ($ttgl > date('Y-m-d')) {                                  // Membandingkan tanggal lahir yang diinput dengan tanggal hari ini (date('Y-m-d')). Karena formatnya Y-m-d, tanda lebih dari (>) berarti tanggal tersebut berada setelah hari ini (masa depan)
    $error[] = 'Tanggal lahir tidak boleh di masa depan.';
  } elseif ($ttgl < date('Y-m-d', strtotime('-6 years'))) {           // Menghitung tanggal tepat 6 tahun yang lalu dari hari ini (strtotime('-6 years')). Jika tanggal lahir lebih kecil/lebih lama dari tanggal tersebut (<), berarti usia anak sudah lewat 6 tahun.

    $error[] = 'Balita maksimal berumur 6 tahun.'; // jka usia lebih dari 6 tahun, maka tampilkan pesan error
  }

  if (empty($error)) {                            // Mengecek apakah array $error kosong. Jika kosong, artinya semua input (ibu, nama, jenis kelamin, dan tanggal lahir) sudah valid dan aman untuk disimpan ke database.
    if ($id == 0) {                               // TAMBAH
      $ok = $db->insert("anak", [ // Jika nilai $id adalah 0 (artinya formulir digunakan untuk mendaftarkan anak baru, bukan mengedit data lama), kode akan menjalankan fungsi $db->insert(...)
        'id_user' => $tibu,
        'nama' => $tnama,
        'jk' => $tjk,
        'tgl_lahir' => $ttgl,
      ]);
    } else {                                      // UBAH
      $ok = $db->save("anak", [
        'id_user' => $tibu,
        'nama' => addslashes($tnama),             // addslashes[fungsi bawaan PHP yang digunakan untuk menambahkan tanda garis miring terbalik (\) di depan karakter tertentu—terutama tanda kutip tunggal ('), tanda kutip ganda ("), garis miring terbalik (\), dan karakter NULL] karena save() menyusun SQL dengan petik
        'jk' => $tjk,
        'tgl_lahir' => $ttgl,
      ], ['id' => $id]);
    } //Menutup cabang insert/save
    if ($ok) { //Jika penyimpanan sukses.
      echo "<script>window.location.assign('./?page=anak');</script>"; //Kembali ke halaman daftar anak
      return; //Menghentikan eksekusi lanjutan skrip
    }
    $error[] = 'Data gagal disimpan. Silakan coba lagi.'; //Jika $ok bernilai false/0, catat pesan gagal simpan.
  }
  $nilaiIbu = $tibu; $nilaiNama = $tnama; $nilaiJk = $tjk; $nilaiTgl = $ttgl;   // Mengembalikan nilai yang baru saja diketik pengguna ke variabel tampilan form agar tidak hilang saat ada error
}
?>
<h1 class="h4 fw-bold mb-3"><?= $id > 0 ? 'Ubah Data Anak' : 'Tambah Anak' ?></h1> <!--Menampilkan judul halaman secara dinamis sesuai mode ubah atau tambah -->
<div class="kartu p-4" style="max-width:600px">
  <?php if (count($ibuList) == 0): ?> <!--Menampilkan peringatan kuning jika belum ada data ibu sama sekali di database.-->
    <div class="alert alert-warning">Belum ada ibu terdaftar. Tambahkan ibu terlebih dahulu di menu Data Ibu.</div>
  <?php endif; ?>
  <?php foreach ($error as $e): ?> <!--Melakukan perulangan untuk menampilkan tiap pesan error di kotak merah, dibungkus htmlspecialchars() agar karakter khusus aman di HTML-->
    <div class="alert alert-danger py-2"><?= htmlspecialchars($e) ?></div>
  <?php endforeach; ?>
  <form method="post" action="#"> <!--Elemen form yang mengirim data lewat POST ke URL saat ini (#, sehingga query string seperti id tetap terjaga).-->
    <div class="mb-3">
      <label class="form-label">Ibu</label> <!--Dropdown pilihan ibu yang wajib dipilih (required).-->
      <select name="tibu" class="form-select" required>                               <!-- kotak pilihan ibu -->
        <option value="">- pilih ibu -</option> <!--Opsi default kosong.-->
        <?php foreach ($ibuList as $i): ?>                                            <!-- satu pilihan per ibu -->
          <option value="<?= (int)$i['id'] ?>" <?= (int)$nilaiIbu === (int)$i['id'] ? 'selected' : '' ?>><?= htmlspecialchars($i['nama']) ?></option>   <!-- selected = pilihan awal -->
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Nama Anak</label>
      <input type="text" name="tnama" class="form-control" maxlength="100" required value="<?= htmlspecialchars($nilaiNama) ?>"> <!--Input teks nama anak dengan batas maksimal 100 karakter di HTML, wajib diisi, dan terisi nilai $nilaiNama-->
    </div>
    <div class="row">                                                                 <!-- dua kolom berdampingan jk dan tanggal lahir -->
      <div class="col-md-6 mb-3">
        <label class="form-label">Jenis Kelamin</label>
        <select name="tjk" class="form-select" required>
          <option value="">- pilih -</option>
          <option value="L" <?= $nilaiJk == 'L' ? 'selected' : '' ?>>Laki-laki</option>
          <option value="P" <?= $nilaiJk == 'P' ? 'selected' : '' ?>>Perempuan</option>
        </select>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Tanggal Lahir</label>
        <input type="date" name="ttgl" class="form-control" max="<?= date('Y-m-d') ?>" required value="<?= htmlspecialchars($nilaiTgl) ?>">   <!-- Input tanggal kalender dengan batas maksimum (max) tanggal hari ini -->
      </div>
    </div>
    <input type="submit" name="csimpan" value="Simpan" class="btn btn-kc"> <!--Tombol submit utama bernama csimpan-->
    <a href="./?page=anak" class="btn btn-light">Batal</a> <!--Tautan batal untuk kembali ke daftar anak tanpa menyimpan perubahan.-->
  </form>
</div>