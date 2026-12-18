<?php
$id = (int)($_GET['id'] ?? 0);                    // Mengambil id pengumuman dari URL (0 = tambah baru; > 0 = ubah).
$data = [];                                       // Array kosong untuk menampung data pengumuman lama saat mode ubah.
$error = [];                                      // Array kosong untuk menampung pesan error/kesalahan

if ($id > 0) {                                    // mengecek apakah halaman sedang dibuka untuk mengedit data lama (bukan menambah data baru).
  $data = $db->get("pengumuman", ['id' => $id]); //Mencari dan mengambil satu baris data dari tabel pengumuman di database yang memiliki kolom id sesuai dengan nilai $id dari URL, lalu menyimpannya ke variabel array $data.
  if (!$data) {                                   // Mengecek apakah hasil pencarian $data kosong (tanda ! artinya tidak ada)
    echo "<script>window.location.assign('./?page=pengumuman');</script>";   // Jika datanya tidak ditemukan,kembali ke halaman pengumuman
    return;                                       // hentikan eksekusi
  }
}

$nilaiJudul = $data['judul'] ?? '';               // Menyiapkan teks awal untuk kolom Judul Pengumuman dari database, atau membiarkannya kosong '' saat membuat pengumuman baru.
$nilaiIsi = $data['isipengumuman'] ?? '';         // Menyiapkan teks awal untuk kolom Isi Pengumuman dari database, atau kosong '' saat membuat pengumuman baru.
$gambarLama = $data['gambar'] ?? '';              // Menyimpan nama file gambar yang sudah tersimpan sebelumnya di database (misalnya "posyandu_april.jpg"). Variabel ini sangat penting saat mode Ubah untuk dua hal: menampilkan pratinjau (preview) gambar lama di formulir, serta memastikan gambar lama tidak hilang atau terhapus jika pengguna mengedit judul/isi tanpa mengunggah gambar baru.

// Kalau file yang dikirim lebih besar dari batas server (post_max_size), PHP membuang SEMUA isian form. Kita beri pesan yang jelas.
if ($_SERVER['REQUEST_METHOD'] == 'POST' && empty($_POST)) { //Jika request adalah POST tetapi $_POST kosong (sering terjadi saat ukuran payload/file melewati batas post_max_size di konfigurasi PHP server).
  $error[] = 'Ukuran file terlalu besar. Pilih gambar yang lebih kecil (maksimal 2 MB).'; //Memberikan pesan error yang informatif.
}

// menangkap dan menyiapkan data formulir pengumuman saat tombol Simpan ditekan
if (isset($_POST['csimpan'])) {                   // tombol Simpan ditekan?
  $tjudul = trim($_POST['tjudul'] ?? '');         // Mengambil judul dan menghapus spasi tepi.
  $tisi = trim($_POST['tisi'] ?? '');             // Mengambil isi pengumuman dan menghapus spasi tepi.
  $tfile = $_FILES['tfile'] ?? ['name' => '', 'error' => UPLOAD_ERR_NO_FILE];   // Mengambil data unggahan file gambar (tfile). Jika input file tidak terbaca sama sekali oleh server, variabel ini otomatis diisi array bawaan yang menandakan "tidak ada file" (UPLOAD_ERR_NO_FILE).
  $adaFile = ($tfile['error'] != UPLOAD_ERR_NO_FILE);   // Membuat penanda status (boolean true/false) untuk memastikan apakah pengguna menyertakan file baru atau tidak. Nilainya true jika kode error-nya bukan 4 (UPLOAD_ERR_NO_FILE).
  $hapusGambar = isset($_POST['thapusgambar']);   // mengecek apakah kotak centang (checkbox) hapus gambar (thapusgambar) dicentang oleh pengguna. Jika dicentang, nilainya true
  $ext = '';                                      // Menyiapkan variabel kosong untuk menampung ekstensi file (seperti jpg atau png), yang nantinya akan diisi pada proses validasi gambar di baris-baris berikutnya.

  // Validasi kelengkapan serta batas panjang karakter pada input judul dan isi pengumuman sebelum diproses lebih lanjut.
  if ($tjudul == '' || mb_strlen($tjudul) > 50) { //Mengecek dua kondisi salah (error) pada judul: apakah teksnya kosong (== '') atau (||) jumlah karakternya melebihi 50 huruf. Fungsi mb_strlen() dipakai agar penghitungan karakter tetap akurat meskipun ada simbol khusus atau karakter non-ASCII.
    $error[] = 'Judul wajib diisi (maksimal 50 karakter).'; //Jika salah satu kondisi di atas terpenuhi, pesan kesalahan ini akan dimasukkan ke dalam daftar array $error untuk ditampilkan ke pengguna nanti.
  }
  if ($tisi == '' || mb_strlen($tisi) > 255) { //Melakukan pengecekan serupa untuk bagian isi pengumuman: memastikan teks tidak kosong dan panjangnya tidak lebih dari 255 karakter.
    $error[] = 'Isi pengumuman wajib diisi (maksimal 255 karakter).';  //Menambahkan pesan kesalahan ke dalam array $error apabila isi pengumuman kosong atau terlalu panjang.
  }

//Validasi keamanan, ukuran, dan keaslian format file gambar secara berlapis apabila pengguna memilih untuk mengunggah file.
  if ($adaFile) { //Memastikan seluruh pemeriksaan di dalam blok ini hanya berjalan jika pengguna memang melampirkan file.
    if ($tfile['error'] == UPLOAD_ERR_INI_SIZE || $tfile['error'] == UPLOAD_ERR_FORM_SIZE) { //Mengecek apakah sistem server PHP atau formulir HTML menolak file karena ukurannya sudah melebihi batas maksimal yang diizinkan oleh konfigurasi.
      $error[] = 'Ukuran gambar terlalu besar (maksimal 2 MB).';     // Menambahkan pesan kesalahan ukuran terlalu besar ke dalam daftar $error jika kondisi di atas terjadi.
    } elseif ($tfile['error'] != UPLOAD_ERR_OK) {  //Mengecek apakah terjadi gangguan unggah lainnya (selain masalah ukuran), seperti koneksi terputus di tengah jalan atau folder sementara server penuh (UPLOAD_ERR_OK bernilai 0 yang berarti sukses).
      $error[] = 'Gambar gagal diunggah. Silakan coba lagi.';        // Mencatat pesan kesalahan umum apabila proses pengiriman file dari perangkat pengguna ke server gagal.
    } else {  //Jika file berhasil masuk ke server sementara tanpa kode error, pemeriksaan berlanjut ke isi dan jenis file.
      $ext = strtolower(pathinfo($tfile['name'], PATHINFO_EXTENSION));   // Mengambil akhiran nama file (seperti .JPG atau .png) menggunakan pathinfo(), lalu mengubahnya menjadi huruf kecil semua dengan strtolower(berfungsi untuk mengubah huruf kapital menjadi huruf kecil) agar mudah dicocokkan.
      if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {      // Memeriksa apakah ekstensi file tersebut tidak termasuk (!in_array) dalam daftar format gambar yang diizinkan.
        $error[] = 'Gambar harus berformat JPG, PNG, GIF, atau WEBP.';  //Menolak file dan mencatat pesan kesalahan jika pengguna mengunggah file selain format gambar tersebut (misalnya .pdf atau .exe).
      } elseif ($tfile['size'] > 2 * 1024 * 1024) {                      // Melakukan pengecekan ukuran file secara manual dalam satuan byte (2 * 1024 * 1024 = 2.097.152 byte atau tepat 2 MB). Ini berguna jika batas di pengaturan server (php.ini) lebih besar dari 2 MB, tetapi aplikasi membatasinya hanya 2 MB.
        $error[] = 'Ukuran gambar terlalu besar (maksimal 2 MB).';  //Mencatat pesan kesalahan jika ukuran file melewati batas 2 MB.
      } else {  //Jika ekstensi dan ukuran sudah lolos, langkah terakhir adalah memastikan keaslian struktur file.
        $info = @getimagesize($tfile['tmp_name']);                       // Membaca metadata dan struktur dimensi file sementara (tmp_name) untuk memastikan file tersebut benar-benar berisi data gambar asli. Tanda @ digunakan untuk menyembunyikan peringatan bawaan PHP jika file ternyata bukan gambar (misalnya file teks yang diubah namanya menjadi foto.jpg).
        if (!$info || !in_array($info['mime'], ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])) { //Mengecek apakah pembacaan gambar gagal (!$info) atau tipe data internal file (mime) tidak sesuai dengan standar gambar yang diizinkan.
          $error[] = 'File yang dipilih bukan gambar yang valid.';  //Menolak file jika terbukti palsu atau rusak (corrupt) dan memasukkan pesan kesalahan ke dalam array $error.
        }
      }
    }
  }


 //membuat nama file baru yang unik dan memindahkan gambar dari penyimpanan sementara ke folder tujuan di server
  $namaBaru = '';                                 // Menyiapkan variabel teks kosong untuk menampung nama file baru. Jika pengguna tidak mengunggah gambar, nilainya akan tetap kosong.
  if (empty($error) && $adaFile) {                // Mengecek dua syarat wajib sebelum memproses penyimpanan: daftar $error harus kosong (semua data formulir & gambar sudah valid) dan pengguna memang melampirkan file ($adaFile bernilai true).
    $namaBaru = date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;   // Membuat nama file baru yang aman dan tidak mungkin kembar dengan menggabungkan date('YmdHis'): Waktu unggah saat itu (Tahun, Bulan, Tanggal, Jam, Menit, Detik).bin2hex(random_bytes(4)): 8 karakter acak heksadesimal (contoh: a1b2c3d4) untuk mencegah bentrok jika ada dua orang mengunggah gambar di detik yang sama.'.' . $ext: Titik diikuti ekstensi gambar yang sudah divalidasi sebelumnya (misalnya .png).
    if (!move_uploaded_file($tfile['tmp_name'], "../assets/img2/" . $namaBaru)) {   // Memindahkan file asli dari folder sementara server (tmp_name) ke folder tujuan permanen (../assets/img2/) menggunakan nama baru tadi. Tanda seru (!) di depan berarti mengecek jika proses pemindahan gagal.
      $error[] = 'Gagal menyimpan gambar. Pastikan folder assets/img2 sudah ada.'; //Jika pemindahan gagal (biasanya karena folder img2 belum dibuat atau izin akses folder dibatasi), pesan kesalahan ini dicatat ke array $error.
      $namaBaru = ''; //Mengosongkan kembali variabel $namaBaru agar nama file yang gagal disimpan tidak ikut tercatat ke dalam database nantinya.
    }
  }

//menentukan apakah data akan ditambahkan sebagai pengumuman baru atau memperbarui data yang sudah ada di database, setelah seluruh validasi dan proses unggah gambar dipastikan bebas dari kesalahan (error).
  if (empty($error)) {                            // Memastikan seluruh kode penyimpanan di dalam blok ini hanya berjalan apabila array $error benar-benar kosong (tidak ada masalah pada judul, isi, maupun gambar).
    $waktu = date("Y-m-d H:i:s");                 // Mengambil waktu dan tanggal saat ini dari server dalam format standar database (contoh: 2026-12-10 21:09:00).
    if ($id == 0) {                               // Mengecek nilai $id untuk membedakan mode formulir. Jika $id bernilai 0 (tidak ada ID pengumuman yang sedang diedit), artinya pengguna sedang menambah pengumuman baru.
      $ok = $db->insert("pengumuman", [ //Memanggil fungsi insert dari objek $db untuk memasukkan satu baris data baru ke dalam tabel pengumuman, berisi
        'judul' => $tjudul, //teks judul
        'isipengumuman' => $tisi, //teks isi
        'waktu' => $waktu,  //waktu saat data disimpan
        'gambar' => $namaBaru,                    // nama file gambar baru, atau teks kosong '' jika pengguna tidak mengunggah gambar
      ]);
    } else {                                      // Jika $id tidak sama dengan 0 (artinya sudah memiliki nomor ID dari database), kode masuk ke mode ubah (edit) data lama.
      $ubah = [  //Menyiapkan daftar kolom dan nilai baru ke dalam array $ubah untuk menimpa data lama:
        'judul' => addslashes($tjudul),           // addslashes karena save() menyusun SQL dengan tanda petik
        'isipengumuman' => addslashes($tisi),
        'waktu' => $waktu,  //Memperbarui stempel waktu pengumuman ke waktu pengeditan terbaru.

      ];

      //mengatur pembaruan kolom gambar saat mode UBAH (edit) dan mengeksekusi penyimpanan perubahan data ke dalam database.
      if ($adaFile) { // Mengecek apakah pengguna memilih file gambar baru saat mengedit pengumuman.
        $ubah['gambar'] = $namaBaru;              // • Jika pengguna mengunggah gambar baru, nama file baru tersebut ($namaBaru) dimasukkan ke dalam array $ubah untuk menggantikan nama file gambar lama di database.
      } elseif ($hapusGambar) {  // Jika tidak ada gambar baru yang diunggah, kode mengecek apakah pengguna mencentang kotak hapus gambar ($hapusGambar bernilai true).
        $ubah['gambar'] = '';                     // Jika kotak hapus gambar dicentang, kolom 'gambar' di dalam array $ubah diisi dengan teks kosong ('') untuk menghapus referensi gambar dari pengumuman tersebut. (Catatan: Jika pengguna tidak mengunggah gambar baru dan juga tidak mencentang hapus gambar, kedua kondisi di atas dilewati. Artinya, kolom 'gambar' tidak dimasukkan ke $ubah, sehingga gambar lama di database tetap dipertahankan)
      }                                           // selain itu kolom gambar TIDAK disentuh, jadi gambar lama tetap aman
      $ok = $db->save("pengumuman", $ubah, ['id' => $id]); //Menjalankan metode save() pada objek $db untuk memperbarui baris data di tabel pengumuman yang memiliki kolom id sesuai dengan nilai $id, menggunakan seluruh data baru yang sudah dikumpulkan di array $ubah. Hasil keberhasilan simpan (true atau false) ditampung ke variabel $ok.
    }

    //membersihkan file gambar yang tidak terpakai (baik gambar lama yang diganti maupun gambar baru jika simpan ke database gagal), mengalihkan halaman jika sukses, serta mengembalikan isian teks ke formulir jika terjadi kegagalan.
    if ($ok) {                                    // Mengecek apakah proses penyimpanan ke database (insert atau save sebelumnya) berhasil dijalankan.
      if ($id > 0 && $gambarLama != '' && ($adaFile || $hapusGambar)) {   // Mengecek tiga syarat untuk menghapus file fisik gambar lama di folder: data sedang dalam mode UBAH ($id > 0), pengumuman sebelumnya memang punya gambar ($gambarLama != ''), dan gambar tersebut sudah diganti gambar baru ($adaFile) atau sengaja dihapus ($hapusGambar).
        $fileLama = "../assets/img2/" . basename($gambarLama);            // Menyusun alamat lengkap menuju file gambar lama di folder server. Fungsi basename() memastikan hanya nama filenya saja yang diambil untuk keamanan (mencegah manipulasi jalur folder seperti ../../).
        if (is_file($fileLama)) { unlink($fileLama); }                    // Memastikan file tersebut benar-benar ada di folder menggunakan is_file(yang berfungsi memastikan apakah sebuah jalur (path) benar-benar ada di server dan merupakan sebuah file biasa (bukan folder/direktori).), lalu menghapusnya secara permanen dari server dengan unlink(Perintah bawaan PHP untuk menghapus file secara permanen dari hard disk/server) agar tidak menjadi file sampah.
      }
      echo "<script>window.location.assign('./?page=pengumuman');</script>"; //Mencetak kode JavaScript untuk mengarahkan pengguna kembali ke halaman daftar pengumuman setelah data berhasil disimpan.
      return;  //hentikan eksekusi
    }
    if ($namaBaru != '' && is_file("../assets/img2/" . $namaBaru)) {      // Jika penyimpanan ke database gagal padahal file baru sudah sempat dipindahkan ke folder, hapus file baru tersebut agar tidak tersisa.
      unlink("../assets/img2/" . $namaBaru); // Menghapus kembali gambar baru yang sudah terlanjur tersimpan di folder tersebut agar tidak menjadi file yatim (orphan file) yang tidak tercatat di database.
    }
    $error[] = 'Data gagal disimpan. Silakan coba lagi.';  //pesan error gagal simpan.
  }
  $nilaiJudul = $tjudul; $nilaiIsi = $tisi;       // Mengembalikan isian judul dan isi ke form jika ada error.
}
?>
<h1 class="h4 fw-bold mb-3"><?= $id > 0 ? 'Ubah Pengumuman' : 'Tambah Pengumuman' ?></h1>
<div class="kartu p-4" style="max-width:680px">
  <?php foreach ($error as $e): ?>
    <div class="alert alert-danger py-2"><?= htmlspecialchars($e) ?></div>
  <?php endforeach; ?>
  <form method="post" action="#" enctype="multipart/form-data">                    <!-- Membuka formulir pengiriman data dengan metode POST. Atribut enctype="multipart/form-data" wajib ada agar browser mau mengirimkan data berupa file gambar ke PHP ($_FILES) -->
    <div class="mb-3">
      <label class="form-label">Judul Pengumuman</label>
      <input type="text" name="tjudul" class="form-control" maxlength="50" required value="<?= htmlspecialchars($nilaiJudul) ?>"> <!-- Kolom input judul (tjudul) yang dibatasi maksimal 50 karakter (maxlength="50") dan wajib diisi (required). Atribut value otomatis terisi dengan $nilaiJudul (baik data lama saat mode Ubah, maupun ketikan terakhir saat gagal validasi).-->
    </div>
    <div class="mb-3">
      <label class="form-label">Isi Pengumuman</label>
      <textarea name="tisi" class="form-control" rows="4" maxlength="255" required><?= htmlspecialchars($nilaiIsi) ?></textarea>   <!-- Kolom teks panjang untuk isi pengumuman (tisi) dengan batas maksimal 255 karakter dan wajib diisi. Nilai bawaannya diletakkan di antara tag pembuka dan penutup <textarea>. -->
    </div>
    <div class="mb-3">
      <label class="form-label">Gambar (opsional)</label>
      <?php if ($gambarLama != '' && is_file("../assets/img2/" . basename($gambarLama))): ?>   <!-- Mengecek apakah data ini memiliki nama gambar lama di database dan file fisiknya benar-benar masih ada di folder server. Jika ya, blok pratinjau di dalamnya akan ditampilkan-->
        <div class="mb-2">
          <img src="../assets/img2/<?= rawurlencode(basename($gambarLama)) ?>" alt="Gambar saat ini" class="rounded" style="height:90px; max-width:160px; object-fit:cover"> <!--• Menampilkan gambar saat ini berukuran kecil (thumbnail). Fungsi rawurlencode() memastikan nama file yang mungkin mengandung spasi atau simbol tetap bisa dibaca dengan benar sebagai alamat URL oleh browser.-->
          <div class="form-check mt-2">
            <input class="form-check-input" type="checkbox" name="thapusgambar" id="thapusgambar"> <!--Kotak centang (thapusgambar) yang memberi opsi kepada pengguna untuk menghapus gambar lama tanpa harus menggantinya dengan gambar baru.-->
            <label class="form-check-label" for="thapusgambar">Hapus gambar ini</label> 
          </div>
        </div>
        <div class="form-text mb-1">Pilih file di bawah hanya jika ingin mengganti gambar.</div>
      <?php endif; ?>
      <input type="file" name="tfile" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">   <!-- accept: pembuka jendela pilih file hanya menampilkan gambar -->
      <div class="form-text">Format JPG, PNG, GIF, atau WEBP. Maksimal 2 MB.</div>
    </div>
    <input type="submit" name="csimpan" value="Simpan" class="btn btn-kc">
    <a href="./?page=pengumuman" class="btn btn-light">Batal</a>
  </form>
</div>