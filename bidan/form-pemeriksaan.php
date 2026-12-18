<?php
require_once __DIR__ . '/fungsi-usia.php';
require_once __DIR__ . '/fungsi-kategori.php';
require_once __DIR__ . '/fungsi-skrining.php';
$id = (int)($_GET['id'] ?? 0);                    // Mengambil id pemeriksaan dari URL (0 = tambah baru; > 0 = ubah).
$data = [];                                       // array kosong untuk menyimpan data pemeriksaan lama (saat ubah)
$error = [];                                      // array kosong untuk menampung pesan error/kesalahan


// Daftar anak untuk kotak pilihan: "nama anak (ibu: nama ibu)"
$anakList = $db->sql("select a.id, a.nama, u.nama as nama_ibu from anak a join users u on u.id = a.id_user order by a.nama"); //Mengambil daftar anak beserta nama ibunya untuk pilihan dropdown

if ($id > 0) {                                    // mode ubah: ambil data lama
  $data = $db->get("pemeriksaan", ['id' => $id]); // Mengambil data pemeriksaan berdasarkan id.
  if (!$data) {                                   // jika id tidak ada
    echo "<script>window.location.assign('./?page=pemeriksaan');</script>";   // kembali ke daftar pemeriksaan
    return;                                       // hentikan file ini
  }
}

// Isi awal form: dari data lama (ubah), dari alamat (&anak=ID, tombol Input), atau kosong
$nilaiAnak = $data['id_anak'] ?? (int)($_GET['anak'] ?? 0); //Menentukan anak yang otomatis terpilih di dropdown (diambil dari data lama, atau dari URL ?anak=..., atau 0 jika kosong).
$nilaiTgl = $data['tanggal'] ?? date('Y-m-d');    // Mengisi kotak tanggal pengukuran dengan tanggal dari data lama, atau otomatis menggunakan tanggal hari ini (date('Y-m-d')) saat mencatat pengukuran baru.
$nilaiBb = isset($data['bb']) ? (string)$data['bb'] : ''; //Mengambil nilai Berat Badan (BB) dari data lama dan mengubahnya menjadi teks ((string)), atau mengosongkannya ('') jika data baru. (Penggunaan isset() dan (string) di sini memastikan angka seperti 0 atau desimal seperti 12.5 tetap tampil apa adanya di kotak input HTML).
$nilaiTb = isset($data['tb']) ? (string)$data['tb'] : ''; //Mengambil nilai Tinggi/Panjang Badan (TB) dari data lama sebagai teks, atau kosong '' jika data baru.
$nilaiLk = isset($data['lk']) ? (string)$data['lk'] : ''; //Mengambil nilai Lingkar Kepala (LK) dari data lama sebagai teks, atau kosong '' jika data baru.
$nilaiUkur = $data['ukur'] ?? ''; //Mengambil cara/metode pengukuran dari data lama (misalnya 'Berdiri' atau 'Telentang'), atau kosong '' jika belum dipilih.
$nilaiCatatan = $data['catatan'] ?? ''; //Mengambil teks catatan tambahan dari data lama, atau kosong '' jika data baru.

if (isset($_POST['csimpan'])) {                   // tombol Simpan ditekan?
  $tanak = (int)($_POST['tanak'] ?? 0);           // id anak dari form, dijadikan angka
  $ttgl = trim($_POST['ttgl'] ?? '');             // tanggal pemeriksaan
  $tbb = str_replace(',', '.', trim($_POST['tbb'] ?? ''));   // berat badan; koma diganti titik (7,2 jadi 7.2)
  $ttb = str_replace(',', '.', trim($_POST['ttb'] ?? ''));   // tinggi/panjang badan
  $tlk = str_replace(',', '.', trim($_POST['tlk'] ?? ''));   // lingkar kepala (boleh kosong)
  $tukur = $_POST['tukur'] ?? '';                 // jenis pengukuran: berbaring atau berdiri
  $tcatatan = trim($_POST['tcatatan'] ?? '');     // catatan (boleh kosong)

  $anakDipilih = $db->get("anak", ['id' => $tanak]);   // data anak yang dipilih (false jika tidak ada)
  if (!$anakDipilih) {
    $error[] = 'Pilih anak dari daftar.';
  }

  $tglObj = DateTime::createFromFormat('Y-m-d', $ttgl);               // ubah teks jadi tanggal
  if (!$tglObj || $tglObj->format('Y-m-d') != $ttgl) {                // gagal atau tanggal tidak ada di kalender
    $error[] = 'Tanggal pemeriksaan tidak valid.';
  } elseif ($ttgl > date('Y-m-d')) {                                  // di masa depan
    $error[] = 'Tanggal pemeriksaan tidak boleh di masa depan.';
  } elseif ($anakDipilih && $ttgl < $anakDipilih['tgl_lahir']) {      // sebelum anak lahir
    $error[] = 'Tanggal pemeriksaan tidak boleh sebelum tanggal lahir anak.';
  } elseif ($anakDipilih) {                                           // cek satu anak hanya boleh punya satu pemeriksaan per tanggal
    $dobel = $db->sql("select count(*) as n from pemeriksaan where id_anak = '$tanak' and tanggal = '$ttgl' and id <> '$id'");
    if ($dobel[0]['n'] > 0) {
      $error[] = 'Pada tanggal itu anak ini sudah punya pemeriksaan. Ubah data yang sudah ada.';
    }
  }

  // Angka: harus berupa angka dan masuk akal (mencegah salah ketik seperti 1000 kg)
  if (!is_numeric($tbb) || $tbb < 0.5 || $tbb > 30) {
    $error[] = 'Berat badan harus berupa angka antara 0,5 dan 30 kg.';
  }
  if (!is_numeric($ttb) || $ttb < 20 || $ttb > 130) {
    $error[] = 'Tinggi/panjang badan harus berupa angka antara 20 dan 130 cm.';
  }
  if ($tlk != '' && (!is_numeric($tlk) || $tlk < 20 || $tlk > 60)) {  // lingkar kepala boleh kosong, tapi kalau diisi harus masuk akal
    $error[] = 'Lingkar kepala harus berupa angka antara 20 dan 60 cm (atau kosongkan).';
  }
  if ($tukur != 'berbaring' && $tukur != 'berdiri') {
    $error[] = 'Pilih jenis pengukuran (berbaring atau berdiri).';
  }
  if (strlen($tcatatan) > 500) {
    $error[] = 'Catatan maksimal 500 karakter.';
  }

  if (empty($error)) {                            // semua isian benar?
    if ($id == 0) {                               // TAMBAH
      $ok = $db->insert("pemeriksaan", [
        'id_anak' => $tanak,
        'tanggal' => $ttgl,
        'bb' => (float)$tbb,
        'tb' => (float)$ttb,
        'lk' => ($tlk == '') ? null : (float)$tlk,   // lingkar kepala kosong disimpan sebagai NULL (insert boleh NULL)
        'ukur' => $tukur,
        'catatan' => $tcatatan,
      ]);
    } else {                                      // UBAH
      $ubah = [
        'id_anak' => $tanak,
        'tanggal' => $ttgl,
        'bb' => (float)$tbb,
        'tb' => (float)$ttb,
        'ukur' => $tukur,
        'catatan' => addslashes($tcatatan),       // addslashes karena save() menyusun SQL dengan tanda petik
      ];
      if ($tlk != '') {
        $ubah['lk'] = (float)$tlk;                // lingkar kepala hanya dimasukkan ke save() jika diisi
      }
      $ok = $db->save("pemeriksaan", $ubah, ['id' => $id]);   // UPDATE ... WHERE id = ...
      if ($ok && $tlk == '') {
        // save() tidak bisa mengosongkan kolom angka (menghasilkan error), jadi kosongkan lewat method sql() milik dosen
        $db->sql("update pemeriksaan set lk = NULL where id = '$id'");
      }
    }
    if ($ok) {     
    // Ambil ID pemeriksaan yang baru disimpan atau diperbarui.
      $hasilId = $db->sql("select id from pemeriksaan where id_anak = '$tanak' and tanggal = '$ttgl' limit 1");
      $idPemeriksaanTersimpan = (int)($hasilId[0]['id'] ?? 0);

      // Jalankan skrining otomatis setelah data pemeriksaan berhasil disimpan.
      if ($idPemeriksaanTersimpan > 0) {
        simpanHasilSkrining($db, $idPemeriksaanTersimpan, $anakDipilih, [
          'tanggal' => $ttgl, 'bb' => (float)$tbb, 'tb' => (float)$ttb, 'ukur' => $tukur
        ]);
      }                               // 1 = berhasil
      echo "<script>window.location.assign('./?page=pemeriksaan');</script>";
      return;
    }
    $error[] = 'Data gagal disimpan. Silakan coba lagi.';
  }
  // ada error: isian tadi dikembalikan ke form
  $nilaiAnak = $tanak; $nilaiTgl = $ttgl; $nilaiBb = $tbb; $nilaiTb = $ttb; $nilaiLk = $tlk; $nilaiUkur = $tukur; $nilaiCatatan = $tcatatan;
}
?>
<h1 class="h4 fw-bold mb-3"><?= $id > 0 ? 'Ubah Pemeriksaan' : 'Tambah Pemeriksaan' ?></h1>
<div class="kartu p-4" style="max-width:720px">
  <?php foreach ($error as $e): ?>
    <div class="alert alert-danger py-2"><?= htmlspecialchars($e) ?></div>
  <?php endforeach; ?>
  <form method="post" action="#">
    <div class="row">
      <div class="col-md-8 mb-3">
        <label class="form-label">Anak</label>
        <select name="tanak" class="form-select" required>
          <option value="">- pilih anak -</option>
          <?php foreach ($anakList as $a): ?>                                          <!-- satu pilihan per anak -->
            <option value="<?= (int)$a['id'] ?>" <?= (int)$nilaiAnak === (int)$a['id'] ? 'selected' : '' ?>><?= htmlspecialchars($a['nama']) ?> (ibu: <?= htmlspecialchars($a['nama_ibu']) ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4 mb-3">
        <label class="form-label">Tanggal</label>
        <input type="date" name="ttgl" class="form-control" max="<?= date('Y-m-d') ?>" required value="<?= htmlspecialchars($nilaiTgl) ?>">
      </div>
    </div>
    <div class="row">
      <div class="col-6 col-md-3 mb-3">
        <label class="form-label">Berat badan (kg)</label>
        <input type="text" name="tbb" class="form-control" inputmode="decimal" placeholder="contoh 9,3" required value="<?= htmlspecialchars($nilaiBb) ?>">   <!-- inputmode=decimal: keyboard angka di HP -->
      </div>
      <div class="col-6 col-md-3 mb-3">
        <label class="form-label">Tinggi/panjang (cm)</label>
        <input type="text" name="ttb" class="form-control" inputmode="decimal" placeholder="contoh 76" required value="<?= htmlspecialchars($nilaiTb) ?>">
      </div>
      <div class="col-6 col-md-3 mb-3">
        <label class="form-label">Pengukuran</label>
        <select name="tukur" class="form-select" required>
          <option value="">- pilih -</option>
          <option value="berbaring" <?= $nilaiUkur == 'berbaring' ? 'selected' : '' ?>>Berbaring (PB)</option>
          <option value="berdiri" <?= $nilaiUkur == 'berdiri' ? 'selected' : '' ?>>Berdiri (TB)</option>
        </select>
      </div>
      <div class="col-6 col-md-3 mb-3">
        <label class="form-label">Lingkar kepala (cm)</label>
        <input type="text" name="tlk" class="form-control" inputmode="decimal" placeholder="opsional" value="<?= htmlspecialchars($nilaiLk) ?>">
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">Catatan (opsional)</label>
      <input type="text" name="tcatatan" class="form-control" maxlength="500" value="<?= htmlspecialchars($nilaiCatatan) ?>">
    </div>
    <input type="submit" name="csimpan" value="Simpan" class="btn btn-kc">
    <a href="./?page=pemeriksaan" class="btn btn-light">Batal</a>
  </form>
</div>
