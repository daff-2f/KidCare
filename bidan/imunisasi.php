<script>
// Dipanggil saat tombol Hapus ditekan: tanya dulu, kalau OK baru pindah ke halaman hapus
function konfirmasi(id) { //Mendefinisikan fungsi konfirmasi dengan parameter id.
  if (confirm("Apakah catatan imunisasi ini akan dihapus?") == true) { //Menampilkan dialog konfirmasi hapus imunisasi; jika ditekan OK (true), masuk ke blok if.
    window.location.assign("./?page=hapus-imunisasi&id=" + id);   // pindah ke alamat hapus bersama id imunisasi
  }
}
</script>

<?php
$fa = (int)($_GET['anak'] ?? 0);                   // kalau dibuka dari tombol "Imunisasi" di Data Anak, hanya tampilkan anak ini
$tcari = $_POST['tcari'] ?? '';                    // Mengambil kata kunci pencarian dari $_POST['tcari'].
$tcariSql = addslashes($tcari);                    // Mengamankan karakter/petik pada $tcari untuk query SQL.

//Bagian SELECT query untuk mengambil kolom imunisasi, nama anak, dan nama ibu.
$sql = "select i.id, i.jenis, i.tanggal, i.catatan, a.nama as nama_anak, u.nama as nama_ibu 
        from imunisasi i
        join anak a on a.id = i.id_anak
        join users u on u.id = a.id_user
        where 1=1";
/*
Penjelasan kode di atas:
- select ... : Memilih kolom data imunisasi, nama anak, dan nama ibu
- from imunisasi i : Menentukan tabel utama imunisasi dengan alias 'i'
- join anak a ... : Menggabungkan tabel anak ('a') berdasarkan kecocokan id_anak
- join users u ... : Menggabungkan tabel users ('u') berdasarkan kecocokan id_user untuk mendapat nama ibu
- where 1=1 : Syarat awal selalu benar agar mudah disambung dengan filter 'and' di bawahnya
*/
if ($fa > 0) { //Jika ada filter ID anak (> 0), masuk ke blok if.
  $sql .= " and i.id_anak = '$fa'";                // Menambahkan filter berdasarkan ID anak terpilih.
}
if (!empty($tcari)) {  //Jika kata kunci pencarian tidak kosong, masuk ke blok if.
  $sql .= " and (a.nama like '%$tcariSql%' or u.nama like '%$tcariSql%' or i.jenis like '%$tcariSql%')";   // Menambahkan filter pencarian yang cocok di nama anak, nama ibu, atau jenis imunisasi.
}
$sql .= " order by i.tanggal desc, a.nama limit 200"; //Mengurutkan hasil dari tanggal terbaru (desc) lalu nama anak, dibatasi maksimal 200 baris
$data = $db->sql($sql); //Menjalankan query $sql dan menyimpan hasilnya ke $data.

$namaAnak = '';  //Menyiapkan variabel kosong untuk menyimpan nama anak jika sedang difilter.
if ($fa > 0) { //Jika halaman difilter untuk satu anak ($fa > 0), masuk ke blok if.
  $x = $db->get("anak", ['id' => $fa]); //Mengambil data anak dari tabel anak berdasarkan ID $fa.
  if ($x) { $namaAnak = $x['nama']; }  //Jika data anak ditemukan, simpan namanya ke $namaAnak.
}
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h4 fw-bold mb-0">Imunisasi<?= $namaAnak != '' ? ': ' . htmlspecialchars($namaAnak) : '' ?></h1> <!--Judul halaman Imunisasi, ditambah : nama anak jika halaman difilter ke satu anak-->
  <a href="./?page=tambah-imunisasi<?= $fa > 0 ? '&anak=' . $fa : '' ?>" class="btn btn-kc"><i class="bi bi-plus-lg"></i> Tambah Imunisasi</a> <!--Tombol menuju form tambah imunisasi (membawa &anak=... jika sedang difilter).-->
</div>
<?php if ($fa > 0): ?> <!--Jika sedang memfilter satu anak, tampilkan tautan untuk menghapus filter.-->
  <p class="mb-3"><a href="./?page=imunisasi">&larr; Tampilkan semua anak</a></p> <!--Tautan untuk kembali menampilkan data imunisasi semua anak.-->
<?php endif; ?> <!--Menutup kondisi $fa > 0.-->

<form method="post" action="#" class="mb-3"> <!--Form pencarian POST ke halaman saat ini.-->
  <div class="input-group" style="max-width:420px">
    <input type="text" name="tcari" class="form-control" placeholder="Cari anak, ibu, atau jenis imunisasi" value="<?= htmlspecialchars($tcari) ?>">
    <input type="submit" name="ccari" value="Cari" class="btn btn-kc-outline"> <!--Tombol submit untuk menjalankan pencarian.-->
  </div>
</form>

<div class="kartu p-3">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <tr><th>No</th><th>Tanggal</th><th>Anak</th><th>Ibu</th><th>Jenis Imunisasi</th><th>Catatan</th><th>Opsi</th></tr> <!--Baris header kolom tabel imunisasi.-->
      <?php //membuka blok php perulangan
      $n = 0; //Menginisialisasi nomor urut dari 0.
      foreach ($data as $d): //Memulai perulangan untuk tiap baris data imunisasi $d.
        $n++; //Menambah nomor urut sebanyak 1.
      ?>
        <tr>
          <td><?= $n ?></td> <!--Menampilkan nomor urut.-->
          <td><?= date('d/m/Y', strtotime($d['tanggal'])) ?></td> <!--Menampilkan tanggal imunisasi dalam format hari/bulan/tahun.-->
          <td class="fw-semibold"><?= htmlspecialchars($d['nama_anak']) ?></td> <!--Menampilkan nama anak dengan huruf agak tebal secara aman.-->
          <td><?= htmlspecialchars($d['nama_ibu']) ?></td> <!--Menampilkan nama ibu secara aman.-->
          <td><?= htmlspecialchars($d['jenis']) ?></td> <!--Menampilkan jenis imunisasi secara aman.-->
          <td><?= htmlspecialchars($d['catatan'] ?? '') ?></td> <!--Menampilkan catatan imunisasi (atau kosong jika null) secara aman.-->
          <td class="text-nowrap"> <!--Sel opsi dengan text-nowrap agar tombol tidak turun baris.-->
            <a href="./?page=edit-imunisasi&id=<?= (int)$d['id'] ?>" class="btn btn-sm btn-kc-outline">Edit</a> <!--Tombol menuju form edit imunisasi sesuai id.-->
            <a href="javascript:konfirmasi(<?= (int)$d['id'] ?>)" class="btn btn-sm btn-outline-danger">Hapus</a> <!--Tombol hapus yang memanggil fungsi konfirmasi(id).-->
          </td>
        </tr>
      <?php endforeach; ?> <!--Mengakhiri perulangan foreach.-->
      <?php if ($n == 0): ?>
        <tr><td colspan="7" class="text-center text-muted">Tidak ditemukan data<?= !empty($tcari) ? ' untuk kata kunci <b>' . htmlspecialchars($tcari) . '</b>' : '' ?>.</td></tr> <!--Baris pesan bahwa data tidak ditemukan.-->
      <?php elseif (!empty($tcari)): ?> <!--Jika ada data dan sedang memakai kata kunci pencarian.-->
        <tr><td colspan="7" class="text-center text-muted">Ditemukan <b><?= $n ?></b> data untuk kata kunci <b><?= htmlspecialchars($tcari) ?></b>.</td></tr> <!--Baris ringkasan jumlah hasil pencarian-->
      <?php else: ?> <!--Jika ada data tanpa pencarian.-->
        <tr><td colspan="7" class="text-center text-muted">Ditampilkan <b><?= $n ?></b> data.</td></tr> <!--Baris ringkasan jumlah data yang ditampilkan.-->
      <?php endif; ?> <!--Menutup kondisi ringkasan tabel.-->
    </table>
  </div>
</div>