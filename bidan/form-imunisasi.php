<?php
$id = (int)($_GET['id'] ?? 0);                    // Mengambil id imunisasi dari URL (0 = tambah baru; > 0 = ubah).
$data = [];                                       // array kosong untuk menyimpan data imunisasi lama (saat ubah)
$error = [];                                      // array kosong untuk menampung pesan error/kesalahan

// Pilihan jenis imunisasi. Ini contoh; sesuaikan dengan Buku KIA / jadwal resmi dari Posyandu.
$jenisList = ['Hepatitis B', 'BCG', 'Polio', 'DPT-HB-Hib', 'Campak/MR', 'Lainnya'];

$anakList = $db->sql("select a.id, a.nama, u.nama as nama_ibu from anak a join users u on u.id = a.id_user order by a.nama");   // Mengambil daftar data anak digabung (JOIN, yaitu perintah untuk menggabungkan data dari dua tabel (atau lebih) yang saling berhubungan menjadi satu hasil bacaan saja.) dengan nama ibunya dari tabel users, diurutkan menurut nama anak.

if ($id > 0) {                                    // mode ubah
  $data = $db->get("imunisasi", ['id' => $id]);  //Mengambil data imunisasi berdasarkan id.
  if (!$data) { //Jika tidak ditemukan.
    echo "<script>window.location.assign('./?page=imunisasi');</script>"; //kembali ke halaman imunisasi
    return;  //hentikan eksekusi file
  }
}

$nilaiAnak = $data['id_anak'] ?? (int)($_GET['anak'] ?? 0);   // Menentukan anak mana yang otomatis terpilih di menu dropdown. Kode ini mengecek secara berurutan dari kiri ke kanan:
$nilaiJenis = $data['jenis'] ?? '';  // Mengambil jenis imunisasi dari data lama ($data['jenis']). Jika sedang menambah data baru, nilainya diisi teks kosong '' sehingga pilihan jenis imunisasi berada di posisi awal (- pilih jenis -).
$nilaiTgl = $data['tanggal'] ?? date('Y-m-d'); // Mengambil tanggal pemberian imunisasi dari data lama ($data['tanggal']). Jika sedang menambah data baru, kotak tanggal otomatis diisi dengan tanggal hari ini (date('Y-m-d')) agar pengguna tidak perlu repot memilih tanggal jika imunisasi baru saja diberikan hari itu.
$nilaiCatatan = $data['catatan'] ?? ''; //Mengambil teks catatan lama dari database ($data['catatan']), atau membiarkannya kosong '' jika sedang menambah catatan imunisasi baru.

if (isset($_POST['csimpan'])) {                   // tombol Simpan ditekan?
  $tanak = (int)($_POST['tanak'] ?? 0);           // id anak, dijadikan angka
  $tjenis = $_POST['tjenis'] ?? '';               // jenis imunisasi
  $ttgl = trim($_POST['ttgl'] ?? '');             // tanggal pemberian
  $tcatatan = trim($_POST['tcatatan'] ?? '');     // catatan (boleh kosong)

  $anakDipilih = $db->get("anak", ['id' => $tanak]);   // Mengambil satu baris data dari tabel anak di database berdasarkan ID yang dipilih pengguna ($tanak).
  if (!$anakDipilih) {  //Jika pengguna belum memilih anak ($tanak = 0) atau mencoba mengirim ID anak palsu yang tidak ada di database, hasil $anakDipilih akan kosong (false/null). Kondisi if (!$anakDipilih) langsung mencatat pesan error
    $error[] = 'Pilih anak dari daftar.'; //tampilkan pesan error
  }
  if (!in_array($tjenis, $jenisList, true)) {     // mengecek apakah teks yang dikirim pada $tjenis ada di dalam array $jenisList (['Hepatitis B', 'BCG', ...]). Parameter ketiga true memastikan pencocokan dilakukan secara ketat (huruf besar/kecil dan tipe datanya harus persis sama).
    $error[] = 'Pilih jenis imunisasi dari daftar.'; //tampilkan pesan error
  }

  $tglObj = DateTime::createFromFormat('Y-m-d', $ttgl); //Memastikan teks tanggal mengikuti format Tahun-Bulan-Tanggal (Y-m-d) dan benar-benar ada di kalender (misalnya menolak tanggal mustahil seperti 2026-02-38).
  if (!$tglObj || $tglObj->format('Y-m-d') != $ttgl) { // Memastikan tanggal imunisasi tidak melebihi hari ini (date('Y-m-d')), karena formulir ini khusus untuk mencatat imunisasi yang sudah diberikan, bukan jadwal rencana
    $error[] = 'Tanggal imunisasi tidak valid.'; //tampilkan pesan error jika tanggalnya tidak valid
  } elseif ($ttgl > date('Y-m-d')) {
    $error[] = 'Tanggal imunisasi tidak boleh di masa depan (catat hanya imunisasi yang sudah diberikan).';
  } elseif ($anakDipilih && $ttgl < $anakDipilih['tgl_lahir']) { //Jika data anak ditemukan ($anakDipilih), kode membandingkan tanggal imunisasi dengan tanggal lahir anak tersebut ($anakDipilih['tgl_lahir']). Jika tanggal imunisasi lebih lama/lebih kecil (<) dari tanggal lahir, otomatis ditolak karena anak belum lahir.
    $error[] = 'Tanggal imunisasi tidak boleh sebelum tanggal lahir anak.';
  } elseif ($anakDipilih && in_array($tjenis, $jenisList, true)) {   // Jika anak dan jenis imunisasi valid, cek kemungkinan catatan ganda.
    $jenisSql = addslashes($tjenis);              // Mengamankan karakter khusus (seperti / pada Campak/MR) untuk query SQL (supaya tidak terjadi sql injection)
    $dobel = $db->sql("select count(*) as n from imunisasi where id_anak = '$tanak' and jenis = '$jenisSql' and tanggal = '$ttgl' and id <> '$id'"); //Menghitung baris lain (id <> '$id') yang punya kombinasi id_anak, jenis, dan tanggal yang sama.
    if ($dobel[0]['n'] > 0) { //Jika sudah ada data yang sama.
      $error[] = 'Catatan imunisasi yang sama (anak, jenis, tanggal) sudah ada.'; //tampilkan
    }
  }
  if (strlen($tcatatan) > 255) { //Mengecek panjang catatan maksimal 255 karakter.
    $error[] = 'Catatan maksimal 255 karakter.'; //Menambahkan pesan error panjang catatan.
  }

  if (empty($error)) { //Jika semua validasi lolos, simpan ke tabel imunisasi
    if ($id == 0) {                               // Mode tambah baru.
      $ok = $db->insert("imunisasi", [ //Menyisipkan baris baru ke imunisasi
        'id_anak' => $tanak,
        'jenis' => $tjenis,
        'tanggal' => $ttgl,
        'catatan' => $tcatatan,
      ]);
    } else {                                      // jalankan jika kedua syarat terpenuhi bersamaan(Semua validasi di atasnya lolos tanpa ada kesalahan (if (empty($error)),Halaman sedang berada di mode Ubah/Edit (artinya $id tidak sama dengan 0, melainkan membawa ID catatan imunisasi yang sudah ada, misalnya ?id=12).)
      $ok = $db->save("imunisasi", [
        'id_anak' => $tanak,
        'jenis' => addslashes($tjenis),
        'tanggal' => $ttgl,
        'catatan' => addslashes($tcatatan),
      ], ['id' => $id]);  //Memperbarui baris imunisasi dengan id = $id.
    }
    if ($ok) { //Jika berhasil
      echo "<script>window.location.assign('./?page=imunisasi');</script>"; //Kembali ke halaman daftar imunisasi
      return; //Menghentikan eksekusi file ini.
    }
    $error[] = 'Data gagal disimpan. Silakan coba lagi.'; //Jika gagal simpan, catat pesan error.
  }
  $nilaiAnak = $tanak; $nilaiJenis = $tjenis; $nilaiTgl = $ttgl; $nilaiCatatan = $tcatatan; //Mengembalikan isian form ke variabel tampilan saat terjadi error.
}
?>
<h1 class="h4 fw-bold mb-3"><?= $id > 0 ? 'Ubah Imunisasi' : 'Tambah Imunisasi' ?></h1> <!--Judul halaman sesuai mode.-->
<div class="kartu p-4" style="max-width:640px">
  <?php foreach ($error as $e): ?> <!-- menampilkan daftar pesan error-->
    <div class="alert alert-danger py-2"><?= htmlspecialchars($e) ?></div>
  <?php endforeach; ?>
  <form method="post" action="#"> <!--Form POST ke alamat saat ini.-->
    <div class="mb-3">
      <label class="form-label">Anak</label>
      <select name="tanak" class="form-select" required> <!--Dropdown pilihan anak, menampilkan nama anak dan nama ibunya di tiap <option>, menandai selected sesuai $nilaiAnak.-->
        <option value="">- pilih anak -</option>
        <?php foreach ($anakList as $a): ?>
          <option value="<?= (int)$a['id'] ?>" <?= (int)$nilaiAnak === (int)$a['id'] ? 'selected' : '' ?>><?= htmlspecialchars($a['nama']) ?> (ibu: <?= htmlspecialchars($a['nama_ibu']) ?>)</option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="row"> <!--Grid dua kolom untuk jenis imunisasi dan tanggal diberikan.-->
      <div class="col-md-6 mb-3">
        <label class="form-label">Jenis Imunisasi</label>
        <select name="tjenis" class="form-select" required> <!--Dropdown jenis imunisasi dari $jenisList, menandai selected sesuai $nilaiJenis-->
          <option value="">- pilih jenis -</option>
          <?php foreach ($jenisList as $j): ?>                                         <!-- satu pilihan per jenis -->
            <option value="<?= htmlspecialchars($j) ?>" <?= $nilaiJenis == $j ? 'selected' : '' ?>><?= htmlspecialchars($j) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Tanggal diberikan</label>
        <input type="date" name="ttgl" class="form-control" max="<?= date('Y-m-d') ?>" required value="<?= htmlspecialchars($nilaiTgl) ?>"> <!--Input tanggal imunisasi dengan batas maksimal hari ini.-->
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">Catatan (opsional)</label>
      <input type="text" name="tcatatan" class="form-control" maxlength="255" value="<?= htmlspecialchars($nilaiCatatan) ?>"> <!--Input catatan opsional maksimal 255 karakter.-->
    </div>
    <input type="submit" name="csimpan" value="Simpan" class="btn btn-kc"> <!-- tombol submit-->
    <a href="./?page=imunisasi" class="btn btn-light">Batal</a> <!--Tombol batal, kembali ke daftar imunisasi.-->
  </form>
</div>