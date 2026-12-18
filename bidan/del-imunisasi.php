<?php
$id = (int)($_GET['id'] ?? 0);                    // Mengambil nomor id catatan imunisasi dari URL sebagai angka bulat.

if ($id > 0) { //Jika $id valid(>0)
  $db->del("imunisasi", ['id' => $id]);           // Menghapus satu baris catatan imunisasi dari tabel imunisasi berdasarkan id
}
echo "<script>window.location.assign('./?page=imunisasi');</script>";   // kembali ke halaman daftar imunisasi
?>