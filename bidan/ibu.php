<script>
// Dipanggil saat tombol Hapus ditekan: tanya dulu, kalau dijawab OK baru pindah ke halaman hapus
function konfirmasi(id) { //Mendefinisikan fungsi konfirmasi dengan parameter id.
  if (confirm("Apakah data ibu akan dihapus? Anak dan seluruh riwayat pemeriksaannya juga ikut terhapus.") == true) { //Menampilkan dialog konfirmasi penghapusan; jika ditekan OK (true), masuk ke blok if.
    window.location.assign("./?page=hapus-ibu&id=" + id);   // pindah ke alamat hapus bersama nomor id ibu
  }
}
</script>

<?php
$tcari = $_POST['tcari'] ?? '';                   // kata kunci pencarian dari form (kosong jika belum mencari)
$tcariSql = addslashes($tcari);                   // versi aman untuk dimasukkan ke SQL (tanda petik diberi garis miring)

// Query dasar: semua akun berperan ibu + jumlah anaknya (subquery menghitung baris anak milik ibu itu)
$sql = "select u.id, u.user, u.nama, (select count(*) from anak a where a.id_user = u.id) as jml_anak from users u where u.role = 'ibu'";  //Menyusun query dasar untuk mengambil id, user, nama, dan jumlah anak (jml_anak) dari tabel users yang role-nya 'ibu'.
if (!empty($tcari)) {                             // Jika kata kunci pencarian tidak kosong, masuk ke blok if.
  $sql .= " and (u.nama like '%$tcariSql%' or u.user like '%$tcariSql%')";   // Menambahkan filter pencarian berdasarkan kecocokan pola pada nama atau user.
}
$sql .= " order by u.nama";                       // urutkan sesuai abjad nama (a-z)
$data = $db->sql($sql);                           // Menjalankan query $sql lewat objek $db dan menyimpan hasilnya ke $data
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">   <!-- baris judul: judul di kiri, tombol di kanan -->
  <h1 class="h4 fw-bold mb-0">Data Ibu</h1>                                            <!-- judul halaman -->
  <a href="./?page=tambah-ibu" class="btn btn-kc"><i class="bi bi-plus-lg"></i> Tambah Ibu</a>   <!-- Tombol menuju form tambah akun ibu. -->
</div>

<form method="post" action="#" class="mb-3">                                           <!-- form pencarian, dikirim ke halaman ini lewat POST -->
  <div class="input-group" style="max-width:420px">                                    <!-- kolom dan tombol digabung -->
    <input type="text" name="tcari" class="form-control" placeholder="Cari nama atau username" value="<?= htmlspecialchars($tcari) ?>">   <!-- Kolom input pencarian dengan nilai tetap sesuai $tcari yang di-escape aman HTML-->
    <input type="submit" name="ccari" value="Cari" class="btn btn-kc-outline">          <!-- Tombol submit untuk menjalankan pencarian-->
  </div>
</form>

<div class="kartu p-3">                                                                 <!-- kotak putih pembungkus tabel -->
  <div class="table-responsive">                                                        <!-- tabel bisa digeser di HP -->
    <table class="table table-hover align-middle mb-0">                                 <!-- tabel dengan efek sorot baris -->
      <tr><th>No</th><th>Nama Ibu</th><th>Username</th><th class="text-end">Anak</th><th>Opsi</th></tr>   <!-- baris judul kolom -->
      <?php  //membuka blok php perulangan
      $n = 0;                                                                           // Menginisialisasi nomor urut mulai dari 0
      foreach ($data as $d):                                                            // Memulai perulangan untuk tiap baris data ibu $d.
        $n++;                                                                           // Menambah nomor urut sebanyak 1
      ?>
        <tr>
          <td><?= $n ?></td>                                                            <!-- Menampilkan nomor urut. -->
          <td class="fw-semibold"><?= htmlspecialchars($d['nama']) ?></td>              <!-- Menampilkan nama ibu dengan ketebalan huruf sedang (fw-semibold) secara aman -->
          <td><?= htmlspecialchars($d['user']) ?></td>                                  <!-- Menampilkan username akun ibu secara aman. -->
          <td class="text-end"><?= (int)$d['jml_anak'] ?></td>                          <!-- Menampilkan jumlah anak rata kanan (text-end) sebagai bilangan bulat -->
          <td class="text-nowrap">                                                      <!-- Sel opsi dengan text-nowrap agar tombol tidak terpotong ke baris baru.-->
            <a href="./?page=edit-ibu&id=<?= (int)$d['id'] ?>" class="btn btn-sm btn-kc-outline">Edit</a>   <!-- Tombol menuju halaman edit ibu sesuai id. -->
            <a href="./?page=tambah-anak&ibu=<?= (int)$d['id'] ?>" class="btn btn-sm btn-light">+ Anak</a>   <!-- Tombol menuju form tambah anak dengan parameter ibu sudah terisi ID ibu ini. -->
            <a href="javascript:konfirmasi(<?= (int)$d['id'] ?>)" class="btn btn-sm btn-outline-danger">Hapus</a>   <!-- Tombol hapus yang memanggil fungsi konfirmasi(id). -->
          </td>
        </tr>
      <?php endforeach; ?> <!--Mengakhiri perulangan foreach-->
      <?php if ($n == 0): ?>                                                            <!-- Jika tidak ada baris yang tampil ($n == 0). -->
        <tr><td colspan="5" class="text-center text-muted">Tidak ditemukan data<?= !empty($tcari) ? ' untuk kata kunci <b>' . htmlspecialchars($tcari) . '</b>' : '' ?>.</td></tr> <!--Baris pesan jika tidak ada data yang cocok/tersedia.-->
      <?php elseif (!empty($tcari)): ?>                                                 <!-- Jika ada data dan sedang memakai kata kunci pencarian.-->
        <tr><td colspan="5" class="text-center text-muted">Ditemukan <b><?= $n ?></b> data untuk kata kunci <b><?= htmlspecialchars($tcari) ?></b>.</td></tr> <!-- Baris ringkasan jumlah data hasil pencarian.-->
      <?php else: ?>                                                                    <!-- Jika ada data tanpa pencarian-->
        <tr><td colspan="5" class="text-center text-muted">Ditampilkan <b><?= $n ?></b> data.</td></tr> <!--Baris ringkasan jumlah data yang ditampilkan.-->
      <?php endif; ?>
    </table>
  </div>
</div>