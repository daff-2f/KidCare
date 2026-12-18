<?php
$id = (int)($_GET['id'] ?? 0);                    // Mengambil nomor id ibu dari URL sebagai angka bulat.
if ($id > 0) {                                    // Hanya memproses jika $id > 0.
  $d1 = $db->get("users", ['id' => $id, 'role' => 'ibu']);   // Mengambil data dari users dengan syarat id sesuai dan perannya 'ibu' (sebagai pengaman agar akun bidan tidak ikut terhapus lewat aksi hapus ibu).
  if ($d1) {                                      // Jika data akun ibu ditemukan:
    $db->del("users", ['id' => $id, 'role' => 'ibu']);       // Menghapus akun ibu tersebut dari tabel users (data anak dan pemeriksaan terkait juga ikut terhapus karena database memakai ON DELETE CASCADE).
  }
}
echo "<script>window.location.assign('./?page=ibu');</script>";   // Kembali ke halaman daftar ibu
?>