<script>
  //halaman untuk mengelola data anak oleh Bidan.
// Dipanggil saat tombol Hapus ditekan: tanya dulu, kalau OK baru pindah ke halaman hapus
function konfirmasi(id) {
  if (confirm("Apakah data anak akan dihapus? Seluruh riwayat pemeriksaannya juga ikut terhapus.") == true) {
    window.location.assign("./?page=hapus-anak&id=" + id);   // pindah ke alamat hapus bersama id anak
  }
}
</script>

<?php
$tcari = $_POST['tcari'] ?? '';                   // kata kunci pencarian
$tcariSql = addslashes($tcari);                   // versi aman untuk SQL

// Query dasar: anak + nama ibunya (JOIN) + umur dalam bulan
$sql = "select a.id, a.nama, a.jk, a.tgl_lahir, u.nama as nama_ibu,
        timestampdiff(month, a.tgl_lahir, curdate()) as bln
        from anak a join users u on u.id = a.id_user";
if (!empty($tcari)) {                             // kalau ada kata kunci...
  $sql .= " where a.nama like '%$tcariSql%' or u.nama like '%$tcariSql%'";   // ...cari di nama anak atau nama ibu
}
$sql .= " order by a.nama";                       // urut abjad
$data = $db->sql($sql);                           // jalankan query
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h4 fw-bold mb-0">Data Anak</h1>
  <a href="./?page=tambah-anak" class="btn btn-kc"><i class="bi bi-plus-lg"></i> Tambah Anak</a>   <!-- ke form tambah -->
</div>

<form method="post" action="#" class="mb-3">                                           <!-- form pencarian -->
  <div class="input-group" style="max-width:420px">
    <input type="text" name="tcari" class="form-control" placeholder="Cari nama anak atau ibu" value="<?= htmlspecialchars($tcari) ?>">
    <input type="submit" name="ccari" value="Cari" class="btn btn-kc-outline">
  </div>
</form>

<div class="kartu p-3">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <tr><th>No</th><th>Nama Anak</th><th>JK</th><th>Tgl Lahir</th><th>Umur</th><th>Ibu</th><th>Opsi</th></tr>
      <?php
      $n = 0;                                                                           // nomor urut
      foreach ($data as $d):                                                            // untuk setiap anak
        $n++;
      ?>
        <tr>
          <td><?= $n ?></td>
          <td class="fw-semibold"><?= htmlspecialchars($d['nama']) ?></td>              <!-- nama anak -->
          <td><?= $d['jk'] == 'L' ? 'L' : 'P' ?></td>                                   <!-- jenis kelamin -->
          <td><?= date('d/m/Y', strtotime($d['tgl_lahir'])) ?></td>                     <!-- tanggal lahir dalam format hari/bulan/tahun -->
          <td><?= floor($d['bln'] / 12) ?> th <?= $d['bln'] % 12 ?> bln</td>            <!-- umur: tahun penuh + sisa bulan -->
          <td><?= htmlspecialchars($d['nama_ibu']) ?></td>                              <!-- nama ibu -->
          <td class="text-nowrap">
            <a href="./?page=pemeriksaan&anak=<?= (int)$d['id'] ?>" class="btn btn-sm btn-light">Periksa</a>   <!-- riwayat pemeriksaan anak ini -->
            <a href="./?page=imunisasi&anak=<?= (int)$d['id'] ?>" class="btn btn-sm btn-light">Imunisasi</a>   <!-- riwayat imunisasi anak ini -->
            <a href="./?page=edit-anak&id=<?= (int)$d['id'] ?>" class="btn btn-sm btn-kc-outline">Edit</a>
            <a href="javascript:konfirmasi(<?= (int)$d['id'] ?>)" class="btn btn-sm btn-outline-danger">Hapus</a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if ($n == 0): ?>
        <tr><td colspan="7" class="text-center text-muted">Tidak ditemukan data<?= !empty($tcari) ? ' untuk kata kunci <b>' . htmlspecialchars($tcari) . '</b>' : '' ?>.</td></tr>
      <?php elseif (!empty($tcari)): ?>
        <tr><td colspan="7" class="text-center text-muted">Ditemukan <b><?= $n ?></b> data untuk kata kunci <b><?= htmlspecialchars($tcari) ?></b>.</td></tr>
      <?php else: ?>
        <tr><td colspan="7" class="text-center text-muted">Ditampilkan <b><?= $n ?></b> data.</td></tr>
      <?php endif; ?>
    </table>
  </div>
</div>