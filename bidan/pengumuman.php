<script>
// Dipanggil saat tombol Hapus ditekan: tanya dulu, kalau OK baru pindah ke halaman hapus
function konfirmasi(id) { //Mendefinisikan fungsi JavaScript konfirmasi dengan parameter id.
  if (confirm("Apakah pengumuman ini akan dihapus? Gambarnya juga ikut dihapus.") == true) { //Menampilkan dialog konfirmasi penghapusan pengumuman beserta gambarnya.
    window.location.assign("./?page=hapus-pengumuman&id=" + id);   // Mengarahkan browser ke URL hapus pengumuman sesuai id
  }
}
</script>

<?php
$tcari = $_POST['tcari'] ?? '';                   // kata kunci pencarian (dari POST) dari form (kosong jika belum mencari)
$tcariSql = addslashes($tcari);                   // Mengamankan karakter/petik pada kata kunci untuk SQL.

if (empty($tcari)) {                              // tanpa kata kunci: ambil semua pengumuman, terbaru di atas
  $data = $db->sql("select * from pengumuman order by waktu desc");
} else {                                          // dengan kata kunci: cari di judul atau isi
  $data = $db->sql("select * from pengumuman where judul like '%$tcariSql%' or isipengumuman like '%$tcariSql%' order by waktu desc"); //Mencari pengumuman yang judul atau isipengumuman-nya mengandung kata kunci, diurutkan dari waktu terbaru.
}
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h4 fw-bold mb-0">Pengumuman</h1>
  <a href="./?page=tambah-pengumuman" class="btn btn-kc"><i class="bi bi-plus-lg"></i> Tambah Pengumuman</a>   <!-- Tombol menuju form tambah pengumuman -->
</div>

<form method="post" action="#" class="mb-3">                                           <!-- Form pencarian POST ke halaman saat ini. -->
  <div class="input-group" style="max-width:420px">
    <input type="text" name="tcari" class="form-control" placeholder="Cari judul atau isi pengumuman" value="<?= htmlspecialchars($tcari) ?>"> <!--Kolom input pencarian dengan nilai tetap sesuai $tcari-->
    <input type="submit" name="ccari" value="Cari" class="btn btn-kc-outline"> <!--Tombol submit pencarian.-->
  </div>
</form>

<div class="kartu p-3">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">  <!--Tabel daftar pengumuman.-->
      <tr><th>No</th><th>Judul</th><th>Gambar</th><th>Opsi</th></tr>                  <!-- kolom Gambar tepat di samping kolom Judul -->
      <?php
      $n = 0;                                                                          // Menginisialisasi nomor urut 0.
      foreach ($data as $d):                                                           // Mengulang setiap baris pengumuman $d.
        $n++;  //Menambah nomor urut.
        $adaGambar = ($d['gambar'] != '' && is_file("../assets/img2/" . basename($d['gambar'])));   // Mengecek apakah kolom gambar tidak kosong dan file gambarnya benar-benar ada di folder ../assets/img2/
      ?>
        <tr>
          <td><?= $n ?></td> <!--Menampilkan nomor urut.-->
          <td>
            <div class="fw-semibold"><?= htmlspecialchars($d['judul']) ?></div>        <!-- Menampilkan judul pengumuman dengan huruf tebal sedang. -->
            <div class="small text-muted"><?= date('d/m/Y H:i', strtotime($d['waktu'])) ?></div>   <!-- Menampilkan tanggal dan jam (hari/bulan/tahun jam:menit) dari kolom waktu. -->
          </td>
          <td>
            <?php if ($adaGambar): ?>                                                  <!-- Jika $adaGambar bernilai true -->
              <img src="../assets/img2/<?= rawurlencode(basename($d['gambar'])) ?>" alt="<?= htmlspecialchars($d['judul']) ?>" class="rounded" style="height:56px; max-width:96px; object-fit:cover"> <!-- Menampilkan gambar thumbnail dari ../assets/img2/ dengan nama file di-encode aman untuk URL. -->
            <?php else: ?>         <!--Jika tidak ada gambar.-->
              <span class="small text-muted">Tidak ada gambar</span> <!--Menampilkan teks abu-abu Tidak ada gambar.-->
            <?php endif; ?>
          </td>
          <td class="text-nowrap">
            <a href="./?page=edit-pengumuman&id=<?= (int)$d['id'] ?>" class="btn btn-sm btn-kc-outline">Edit</a> <!-- Tombol menuju form edit pengumuman sesuai id-->
            <a href="javascript:konfirmasi(<?= (int)$d['id'] ?>)" class="btn btn-sm btn-outline-danger">Hapus</a> <!--Tombol hapus yang memanggil konfirmasi(id)-->
          </td>
        </tr>
      <?php endforeach; ?> <!--Menutup perulangan foreach.-->
      <?php if ($n == 0): ?>
        <tr><td colspan="4" class="text-center text-muted">Tidak ditemukan data<?= !empty($tcari) ? ' berdasarkan kata kunci <b>' . htmlspecialchars($tcari) . '</b>' : '' ?>.</td></tr> <!--Baris pesan jika data kosong.-->
      <?php elseif (!empty($tcari)): ?> <!--Jika ada data dari hasil pencarian.-->
        <tr><td colspan="4" class="text-center text-muted">Ditemukan <b><?= $n ?></b> data berdasarkan kata kunci <b><?= htmlspecialchars($tcari) ?></b>.</td></tr> <!--Baris ringkasan jumlah hasil pencarian-->
      <?php else: ?> <!--Jika ada data tanpa pencarian.-->
        <tr><td colspan="4" class="text-center text-muted">Ditampilkan <b><?= $n ?></b> data.</td></tr> <!--Baris ringkasan jumlah data.-->
      <?php endif; ?> <!--Menutup kondisi ringkasan.-->
    </table>
  </div>
</div>