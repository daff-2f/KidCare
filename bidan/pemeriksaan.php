<script>
// Dipanggil saat tombol Hapus ditekan: tanya dulu, kalau OK baru pindah ke halaman hapus
function konfirmasi(id) {
  if (confirm("Apakah data pemeriksaan ini akan dihapus?") == true) {
    window.location.assign("./?page=hapus-pemeriksaan&id=" + id);   // pindah ke alamat hapus bersama id pemeriksaan
  }
}
</script>

<?php
// Memanggil fungsi untuk menghitung dan menyimpan hasil skrining.
require_once __DIR__ . '/fungsi-skrining.php';

// Mengambil pemeriksaan yang belum memiliki hasil skrining
// atau hasilnya masih menunggu untuk diproses.
$daftarPemeriksaan = $db->sql("
    SELECT
        p.id,
        p.tanggal,
        p.bb,
        p.tb,
        p.ukur,
        a.tgl_lahir,
        a.jk
    FROM pemeriksaan p
    JOIN anak a ON a.id = p.id_anak
    LEFT JOIN hasil_skrining hs ON hs.id_pemeriksaan = p.id
    WHERE hs.id IS NULL
       OR hs.status_proses = 'menunggu_standar'
");

// Memproses setiap pemeriksaan secara otomatis.
foreach ($daftarPemeriksaan as $p) {

    // Menyiapkan data anak untuk perhitungan skrining.
    $dataAnak = [
        'tgl_lahir' => $p['tgl_lahir'],
        'jk' => $p['jk']
    ];

    // Menyiapkan data hasil pemeriksaan.
    $dataPeriksa = [
        'tanggal' => $p['tanggal'],
        'bb' => $p['bb'],
        'tb' => $p['tb'],
        'ukur' => $p['ukur']
    ];

    // Menghitung dan menyimpan hasil skrining secara otomatis.
    simpanHasilSkrining(
        $db,
        (int)$p['id'],
        $dataAnak,
        $dataPeriksa
    );
}
$fa = (int)($_GET['anak'] ?? 0);                   // Mengambil parameter anak dari URL sebagai bilangan bulat untuk menyaring riwayat milik satu anak tertentu (jika 0, tampilkan semua anak).
$tcari = $_POST['tcari'] ?? '';                    // Mengambil kata kunci dari kolom pencarian dan mengamankannya dengan tanda garis miring (\) sebelum dimasukkan ke kueri SQL.
$tcariSql = addslashes($tcari);                    // versi aman untuk dimasukkan ke SQL

// Query: pemeriksaan + nama anak + nama ibu (JOIN menggabungkan tiga tabel). "where 1=1" hanya supaya syarat lain mudah ditambahkan dengan "and"
$sql = "select p.id, p.tanggal, p.bb, p.tb, p.lk, p.ukur, p.catatan, a.nama as nama_anak, u.nama as nama_ibu
        from pemeriksaan p
        join anak a on a.id = p.id_anak
        join users u on u.id = a.id_user
        where 1=1";
if ($fa > 0) {                                     // Menambahkan filter khusus ID anak tertentu (and p.id_anak = '$fa').
  $sql .= " and p.id_anak = '$fa'";                // $fa sudah berupa angka, jadi aman
}
if (!empty($tcari)) {                              // Menambahkan filter pencarian berdasarkan kemiripan nama anak atau nama ibu (like '%$tcariSql%').
  $sql .= " and (a.nama like '%$tcariSql%' or u.nama like '%$tcariSql%')";
}
$sql .= " order by p.tanggal desc, a.nama limit 200";   // Mengurutkan data dari tanggal terbaru dan membatasi tampilan maksimal 200 baris agar halaman tidak berat.
$data = $db->sql($sql);                            // Menjalankan query $sql dan menyimpan hasilnya ke $data.

$namaAnak = '';                                    // Menyiapkan variabel nama anak kosong.
if ($fa > 0) {            //Jika halaman sedang memfilter satu anak ($fa > 0), masuk ke blok if.
  $x = $db->get("anak", ['id' => $fa]);            // Mengambil data anak dari tabel anak berdasarkan ID $fa
  if ($x) { $namaAnak = $x['nama']; }  //Jika data anak ditemukan, simpan namanya ke $namaAnak.
}
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h4 fw-bold mb-0">Pemeriksaan<?= $namaAnak != '' ? ': ' . htmlspecialchars($namaAnak) : '' ?></h1>   <!-- judul, ditambah nama anak kalau difilter -->
  <a href="./?page=tambah-pemeriksaan<?= $fa > 0 ? '&anak=' . $fa : '' ?>" class="btn btn-kc"><i class="bi bi-plus-lg"></i> Tambah Pemeriksaan</a>   <!-- Tombol menuju form tambah pemeriksaan (membawa &anak=... jika sedang difilter).-->
</div>
<?php if ($fa > 0): ?> <!--Jika sedang memfilter satu anak, tampilkan tautan reset filter -->
  <p class="mb-3"><a href="./?page=pemeriksaan">&larr; Tampilkan semua anak</a></p>   <!-- tautan untuk menghapus filter atau untuk menampilkan kembali semua data anak -->
<?php endif; ?>

<form method="post" action="#" class="mb-3">                                           <!-- Form pencarian metode POST ke halaman saat ini. -->
  <div class="input-group" style="max-width:420px">
    <input type="text" name="tcari" class="form-control" placeholder="Cari nama anak atau ibu" value="<?= htmlspecialchars($tcari) ?>"> <!--Tombol submit untuk menjalankan pencarian.-->
    <input type="submit" name="ccari" value="Cari" class="btn btn-kc-outline">
  </div>
</form>

<div class="kartu p-3">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <tr><th>No</th><th>Tanggal</th><th>Anak</th><th>Ibu</th><th class="text-end">BB (kg)</th><th class="text-end">TB/PB (cm)</th><th class="text-end">LK (cm)</th><th>Catatan</th><th>Opsi</th></tr>
      <?php
      $n = 0;                                                                          // nomor urut
      foreach ($data as $d):                                                           // Memulai perulangan untuk tiap baris data $d
        $n++; //Menambah nomor urut sebanyak 1
      ?>
        <tr>
          <td><?= $n ?></td> <!--Menampilkan nomor urut.-->
          <td><?= date('d/m/Y', strtotime($d['tanggal'])) ?></td>                      <!-- Menampilkan tanggal pemeriksaan berformat hari/bulan/tahun.-->
          <td class="fw-semibold"><?= htmlspecialchars($d['nama_anak']) ?></td>  <!--Menampilkan nama anak dengan huruf agak tebal (fw-semibold)-->
          <td><?= htmlspecialchars($d['nama_ibu']) ?></td> <!--Menampilkan nama ibu-->
          <td class="text-end"><?= $d['bb'] !== null ? number_format((float)$d['bb'], 2, ',', '.') : '-' ?></td>   <!--Menampilkan berat badan 2 angka di belakang koma memakai koma desimal (atau - jika null). -->
          <td class="text-end"><?= $d['tb'] !== null ? number_format((float)$d['tb'], 1, ',', '.') : '-' ?> <small class="text-muted"><?= $d['ukur'] == 'berbaring' ? 'PB' : ($d['ukur'] == 'berdiri' ? 'TB' : '') ?></small></td>   <!-- Menampilkan tinggi/panjang badan 1 desimal memakai koma ditambah keterangan PB atau TB.-->
          <td class="text-end"><?= $d['lk'] !== null ? number_format((float)$d['lk'], 1, ',', '.') : '-' ?></td> <!-- Menampilkan lingkar kepala 1 desimal memakai koma (atau - jika null).-->
          <td><?= htmlspecialchars($d['catatan'] ?? '') ?></td>                        <!-- Menampilkan catatan pemeriksaan secara aman. -->
          <td class="text-nowrap">
            <a href="./?page=edit-pemeriksaan&id=<?= (int)$d['id'] ?>" class="btn btn-sm btn-kc-outline">Edit</a> <!--Tombol menuju form edit pemeriksaan sesuai id-->
            <a href="javascript:konfirmasi(<?= (int)$d['id'] ?>)" class="btn btn-sm btn-outline-danger">Hapus</a> <!--tombol hapus yang memanggil fungsi konfirmasi(id)-->
          </td>
        </tr>
      <?php endforeach; ?> <!--Mengakhiri perulangan foreach.-->
      <?php if ($n == 0): ?> <!--Jika tidak ada data yang tampil ($n == 0).-->
        <tr><td colspan="9" class="text-center text-muted">Tidak ditemukan data<?= !empty($tcari) ? ' untuk kata kunci <b>' . htmlspecialchars($tcari) . '</b>' : '' ?>.</td></tr> <!--Baris pesan bahwa data tidak ditemukan.-->
      <?php elseif (!empty($tcari)): ?> <!--Jika ada data dan sedang memakai kata kunci pencarian.-->
        <tr><td colspan="9" class="text-center text-muted">Ditemukan <b><?= $n ?></b> data untuk kata kunci <b><?= htmlspecialchars($tcari) ?></b>.</td></tr> <!--Baris ringkasan jumlah data hasil pencarian.-->
      <?php else: ?> <!--ika ada data tanpa kata kunci pencarian.-->
        <tr><td colspan="9" class="text-center text-muted">Ditampilkan <b><?= $n ?></b> data.</td></tr> <!--Baris ringkasan jumlah data yang ditampilkan.-->
      <?php endif; ?> <!--Menutup kondisi ringkasan tabel.-->
    </table>
  </div>
</div>