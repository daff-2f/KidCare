<?php
$id = (int)($_GET['id'] ?? 0);                    // Mengambil nomor id anak dari alamat URL ($_GET['id']), default 0 jika tidak ada, lalu dipaksa jadi angka bulat dengan (int).

if ($id > 0) {                                    // Hanya menjalankan proses hapus jika $id valid (lebih besar dari 0).
  $db->del("anak", ['id' => $id]);                // Menghapus data anak dengan id tersebut dari tabel anak (data pemeriksaan dan imunisasi terkait juga ikut terhapus otomatis karena relasi database memakai ON DELETE CASCADE).
}
echo "<script>window.location.assign('./?page=anak');</script>";   // Mengarahkan browser kembali ke halaman daftar anak.
?>