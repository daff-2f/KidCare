<?php
$id = (int)($_GET['id'] ?? 0);                    // Mengambil nomor id pemeriksaan dari URL sebagai angka bulat.

if ($id > 0) {                                    // jika id valid (>0)
  $db->del("pemeriksaan", ['id' => $id]);         // Menghapus satu baris data pemeriksaan dari tabel pemeriksaan berdasarkan id
}
echo "<script>window.location.assign('./?page=pemeriksaan');</script>";   // kembali ke halaman daftar pemeriksaan
?>