<?php
$id = (int)($_GET['id'] ?? 0);                    // Mengambil nomor id pengumuman dari URL sebagai angka bulat.

if ($id > 0) {                                    // jika id valid (>0)
  $d1 = $db->get("pengumuman", ['id' => $id]);    // Mengambil data pengumuman terlebih dahulu agar tahu nama file gambar yang tersimpan
  if ($d1) {                                      // Mengecek apakah pengumuman ini punya nama file gambar (tidak kosong).
    if ($d1['gambar'] != '') {                    // Menyusun lokasi file gambar di folder ../assets/img2/; basename() dipakai untuk mengambil nama filenya saja agar path tetap aman.
      $file = "../assets/img2/" . basename($d1['gambar']);   // alamat file gambar. basename = nama file saja
      if (is_file($file)) { unlink($file); }      // Memastikan file memang ada di folder lalu menghapus file fisik gambar tersebut dengan unlink().
    }
    $db->del("pengumuman", ['id' => $id]);        // Menghapus baris data pengumuman dari tabel pengumuman.
  }
}
echo "<script>window.location.assign('./?page=pengumuman');</script>";   // kembali ke halaman daftar pengumuman
?>