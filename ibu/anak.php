<?php //halaman untuk Ibu melihat data dan riwayat anak miliknya
require_once __DIR__ . '/../bidan/fungsi-kategori.php'; // Memakai label kategori yang sama dengan halaman bidan.
$idIbu = (int)$_SESSION['id'];                    // id akun ibu yang sedang login (dari session, BUKAN dari alamat)
$id = (int)($_GET['id'] ?? 0);                    // id anak yang ingin dilihat (0 = tampilkan daftar anak)

// ===== Tanpa ?id= : tampilkan daftar anak milik ibu ini =====
if ($id == 0) { //Jika tidak ada ?id= (0), masuk ke mode tampilan daftar anak
  $daftar = $db->getWhere("anak", ['id_user' => $idIbu]);   // Mengambil semua data anak milik $idIbu.
  ?>
  <h1 class="h4 fw-bold mb-4">Anak Saya</h1>
  <div class="row g-3">
    <?php if (count($daftar) == 0): ?> <!-- Mengecek jika belum ada anak yang terhubung ke akun ibu.-->
      <div class="col-12"><div class="kartu p-3 text-muted">Belum ada anak yang terhubung ke akun Anda. Hubungi bidan di Posyandu.</div></div> <!-- Pesan bila data anak kosong.-->
    <?php endif; ?>
    <?php foreach ($daftar as $k):                                         // satu kartu per anak
      $u = $db->sql("select timestampdiff(month, tgl_lahir, curdate()) as bln from anak where id = '" . (int)$k['id'] . "'");   // Menghitung umur anak dalam bulan hingga hari ini.
      $bln = $u[0]['bln']; //Menyimpan nilai umur dalam bulan ke $bln
    ?>
      <div class="col-md-6 col-lg-4">
        <div class="kartu p-3 h-100">
          <div class="fw-bold"><?= htmlspecialchars($k['nama']) ?></div> <!--Nama anak-->
          <div class="small text-muted mb-3"><?= $k['jk'] == 'L' ? 'Laki-laki' : 'Perempuan' ?> &middot; <?= floor($bln / 12) ?> th <?= $bln % 12 ?> bln</div> <!--Jenis kelamin dan umur (tahun + bulan)-->
          <a href="./?page=anak&id=<?= (int)$k['id'] ?>" class="btn btn-sm btn-kc">Lihat riwayat dan grafik</a> <!-- Link ke halaman detail anak berdasarkan ID-nya-->
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <?php
  return;                                         // selesai: hentikan file ini supaya bagian detail di bawah tidak jalan
}

// ===== Dengan ?id= : tampilkan detail satu anak =====
// Kunci keamanan: anak diambil dengan DUA syarat, id anak DAN id_user = ibu yang login. Anak orang lain tidak akan ditemukan.
$a = $db->get("anak", ['id' => $id, 'id_user' => $idIbu]); //Mengambil 1 data anak dengan syarat id sesuai dan id_user milik ibu yang login.
if (!$a) {                                        // bukan anak milik ibu ini (atau id ngawur)
  echo "<script>window.location.assign('./?page=anak');</script>";   // kembali ke daftar
  return;
}

// Riwayat pemeriksaan (urut dari yang paling lama) + umur anak saat diperiksa dalam bulan
$riwayat = $db->sql("select p.id, p.tanggal, p.bb, p.tb, p.lk, p.ukur, p.catatan, timestampdiff(month, a.tgl_lahir, p.tanggal) as bln,
                     hs.usia_bulan, hs.zscore_tbu, hs.zscore_bbu, hs.zscore_bbtb, hs.status_tbu, hs.status_bbu, hs.status_bbtb, hs.status_proses, hs.catatan_skrining
                     from pemeriksaan p join anak a on a.id = p.id_anak
                     left join hasil_skrining hs on hs.id_pemeriksaan = p.id
                     where p.id_anak = '" . (int)$a['id'] . "' order by p.tanggal");
$imun = $db->sql("select jenis, tanggal, catatan from imunisasi where id_anak = '" . (int)$a['id'] . "' order by tanggal desc");   // riwayat imunisasi, terbaru di atas
$umur = $db->sql("select timestampdiff(month, tgl_lahir, curdate()) as bln from anak where id = '" . (int)$a['id'] . "'");
$bln = $umur[0]['bln'];                           // umur sekarang dalam bulan


// Titik-titik grafik: x = umur (bulan), y = nilai. Hanya yang datanya ada.
$titikBB = [];                                    // Menyiapkan array kosong untuk titik data grafik berat badan.
$titikTB = [];                                    // Menyiapkan array kosong untuk titik data grafik tinggi/panjang badan.
foreach ($riwayat as $r) {   //Loop data pemeriksaan untuk membentuk titik grafik.
  if ($r['bb'] !== null) { $titikBB[] = ['x' => (int)$r['bln'], 'y' => (float)$r['bb']]; } //Jika bb ada (!== null), tambahkan titik {x: umur bulan, y: berat badan} ke $titikBB.
  if ($r['tb'] !== null) { $titikTB[] = ['x' => (int)$r['bln'], 'y' => (float)$r['tb']]; } //Jika tb ada (!== null), tambahkan titik {x: umur bulan, y: tinggi/panjang badan} ke $titikTB
} //Menutup loop pembentukan titik grafik.
$riwayatTabel = array_reverse($riwayat);          // Membalik urutan $riwayat agar pada tabel pemeriksaan data terbaru tampil di atas.
?>
<a href="./?page=anak" class="text-decoration-none small">&larr; Kembali</a> <!-- Link kembali ke daftar anak-->
<h1 class="h4 fw-bold mt-1"><?= htmlspecialchars($a['nama']) ?></h1>
<p class="text-muted"><?= $a['jk'] == 'L' ? 'Laki-laki' : 'Perempuan' ?> &middot; lahir <?= date('d/m/Y', strtotime($a['tgl_lahir'])) ?> &middot; umur <?= floor($bln / 12) ?> th <?= $bln % 12 ?> bln</p> <!--Info ringkas jenis kelamin, tanggal lahir, dan umur anak saat ini-->

<?php if (count($riwayat) == 0): ?> <!--Jika belum ada riwayat pemeriksaan-->
  <div class="kartu p-3 text-muted mb-4">Belum ada data pemeriksaan untuk anak ini.</div> <!--Pesan bahwa pemeriksaan belum ada-->
<?php else: ?> <!--Jika ada data pemeriksaan, tampilkan grafik dan tabel riwayat pemeriksaan.-->
  <div class="row g-3 mb-4">                                                    <!-- dua grafik berdampingan di laptop -->
    <div class="col-lg-6"><div class="kartu p-3 h-100"> <!--Kolom kiri untuk grafik berat badan-->
      <h2 class="h6 fw-bold">Berat badan menurut umur</h2> <!--Judul grafik berat badan-->
      <canvas id="grafikBB" height="220"></canvas>                               <!-- Elemen kanvas tempat Chart.js menggambar grafik BB-->
    </div></div> <!--Menutup kartu dan kolom kiri-->
    <div class="col-lg-6"><div class="kartu p-3 h-100"> <!--Kolom kanan untuk grafik tinggi/panjang badan-->
      <h2 class="h6 fw-bold">Tinggi/panjang badan menurut umur</h2> <!--Judul grafik tinggi/panjang badan-->
      <canvas id="grafikTB" height="220"></canvas> <!--Elemen kanvas tempat Chart.js menggambar grafik TB-->
    </div></div>
  </div>
  <p class="small text-muted">Grafik hanya menampilkan hasil pengukuran yang dicatat bidan. KidCare tidak memberi penilaian gizi atau diagnosis. Tanyakan hasilnya kepada bidan.</p> <!--Keterangan mengenai grafik dan batasan aplikasi-->

  <div class="kartu p-3 mb-4">
    <h2 class="h6 fw-bold">Riwayat pemeriksaan</h2>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <tr><th>Tanggal</th><th>Umur</th><th class="text-end">BB (kg)</th><th class="text-end">TB/PB (cm)</th><th class="text-end">LK (cm)</th><th>Catatan</th></tr> <!--Baris header kolom tabel pemeriksaan-->
        <?php foreach ($riwayatTabel as $r): ?>
          <tr>
            <td><?= date('d/m/Y', strtotime($r['tanggal'])) ?></td> <!--Tanggal pemeriksaan-->
            <td><?= (int)$r['bln'] ?> bln</td>                                      <!-- umur anak dalam bulan saat diperiksa -->
            <td class="text-end"><?= $r['bb'] !== null ? number_format((float)$r['bb'], 2, ',', '.') : '-' ?></td> <!--Berat badan dengan 2 angka desimal koma Indonesia (atau - jika null)-->
            <td class="text-end"><?= $r['tb'] !== null ? number_format((float)$r['tb'], 1, ',', '.') : '-' ?> <small class="text-muted"><?= $r['ukur'] == 'berbaring' ? 'PB' : ($r['ukur'] == 'berdiri' ? 'TB' : '') ?></small></td> <!--Tinggi/panjang badan 1 desimal beserta label PB atau TB sesuai cara ukur-->
            <td class="text-end"><?= $r['lk'] !== null ? number_format((float)$r['lk'], 1, ',', '.') : '-' ?></td> <!--Lingkar kepala 1 desimal (atau - jika null)-->
            <td><?= htmlspecialchars($r['catatan'] ?? '') ?></td> <!--Catatan pemeriksaan-->
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>
  <!-- Ringkasan skrining disimpan per pemeriksaan; status menunggu bukan diagnosis. -->
  <div class="kartu p-3 mb-4">
    <h2 class="h6 fw-bold">Riwayat skrining pertumbuhan</h2>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <tr><th>Tanggal</th><th>Usia</th><th>TB/U atau PB/U</th><th>BB/U</th><th>BB/TB atau BB/PB</th><th>Status Pengecekan</th></tr>
        <?php foreach ($riwayatTabel as $r): ?>
          <tr>
            <td><?= date('d/m/Y', strtotime($r['tanggal'])) ?></td>
            <td><?= $r['usia_bulan'] !== null ? (int)$r['usia_bulan'] . ' bln' : (int)$r['bln'] . ' bln' ?></td>
            <td><?= htmlspecialchars($r['status_tbu'] ?: kategoriZScore($r['zscore_tbu'] ?? null, 'tbu')) ?><?php if (($r['zscore_tbu'] ?? null) !== null): ?><br><small class="text-muted">Z: <?= number_format((float)$r['zscore_tbu'],2) ?></small><?php endif; ?></td>
            <td><?= htmlspecialchars($r['status_bbu'] ?: kategoriZScore($r['zscore_bbu'] ?? null, 'bbu')) ?><?php if (($r['zscore_bbu'] ?? null) !== null): ?><br><small class="text-muted">Z: <?= number_format((float)$r['zscore_bbu'],2) ?></small><?php endif; ?></td>
            <td><?= htmlspecialchars($r['status_bbtb'] ?: kategoriZScore($r['zscore_bbtb'] ?? null, 'bbtb')) ?><?php if (($r['zscore_bbtb'] ?? null) !== null): ?><br><small class="text-muted">Z: <?= number_format((float)$r['zscore_bbtb'],2) ?></small><?php endif; ?></td>
            <td><?php if (hasilPerluDitinjau($r['zscore_tbu'] ?? null, $r['zscore_bbu'] ?? null, $r['zscore_bbtb'] ?? null)): ?><span class="badge text-bg-danger">Perlu ditinjau bidan</span><?php elseif (($r['status_proses'] ?? '') === 'selesai'): ?><span class="badge text-bg-success">Selesai</span><?php elseif (($r['status_proses'] ?? '') === 'tidak_memenuhi_syarat'): ?><span class="badge text-bg-secondary">Di luar rentang</span><?php else: ?><span class="badge text-bg-warning">Menunggu standar</span><?php endif; ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
    <p class="small text-muted mt-2 mb-0">Hasil Ini Belum Menggunakan Standar Kesehatan Resmi Seperti WHO</p>
  </div>
<?php endif; ?>

<div class="kartu p-3">
  <h2 class="h6 fw-bold">Riwayat imunisasi</h2>
  <?php if (count($imun) == 0): ?>
    <p class="text-muted small mb-0">Belum ada catatan imunisasi.</p>
  <?php else: ?> <!--Jika ada data imunisasi, tampilkan tabelnya-->
    <div class="table-responsive">
      <table class="table align-middle mb-0"> <!--Tabel imunisasi.-->
        <tr><th>Jenis</th><th>Tanggal</th><th>Catatan</th></tr> <!--Header kolom imunisasi-->
        <?php foreach ($imun as $i): ?> <!--Loop data imunisasi-->
          <tr>
            <td class="fw-semibold"><?= htmlspecialchars($i['jenis']) ?></td> <!--Jenis imunisasi-->
            <td><?= date('d/m/Y', strtotime($i['tanggal'])) ?></td>
            <td><?= htmlspecialchars($i['catatan'] ?? '') ?></td>
          </tr> <!--Menutup baris imunisasi-->
        <?php endforeach; ?> <!--Menutup loop $imun-->
      </table>
    </div> <!--Menutup kartu imunisasi-->
  <?php endif; ?>
</div>

<?php if (count($riwayat) > 0): ?> <!--Memuat Chart.js dan menggambar grafik hanya jika ada data pemeriksaan (> 0)-->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>   <!-- memuat Chart.js (butuh internet) -->
<script>
// Fungsi pembuat grafik garis. id = id kanvas, titik = data [{x: umur bulan, y: nilai}], label & satuan = tulisan
function buatGrafik(id, titik, label, satuan) {
  new Chart(document.getElementById(id), {            // buat grafik baru di kanvas ber-id tersebut
    type: 'line',                                     // jenis grafik: garis
    data: {
      datasets: [{
        label: label,                                 // nama garis (muncul di legenda)
        data: titik,                                  // titik-titik dari PHP
        borderColor: '#406852',                       // warna garis: hijau KidCare
        backgroundColor: '#E8A94A',                   // warna titik: kuning
        pointRadius: 5,                               // besar titik
        tension: 0.2                                  // kelengkungan garis (0 = lurus)
      }]
    },
    options: {
      scales: {
        x: { type: 'linear', title: { display: true, text: 'Umur (bulan)' }, ticks: { precision: 0 } },   // sumbu x: umur dalam bulan
        y: { title: { display: true, text: satuan } } // sumbu y: nilai ukur
      }
    }
  });
}
// Data dari PHP diubah menjadi teks JSON agar bisa dibaca JavaScript
buatGrafik('grafikBB', <?= json_encode($titikBB) ?>, 'Berat badan', 'kg');
buatGrafik('grafikTB', <?= json_encode($titikTB) ?>, 'Tinggi/panjang badan', 'cm');
</script>
<?php endif; ?>