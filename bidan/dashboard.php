<?php
// Dashboard bidan: ringkasan data dan daftar anak yang belum diperiksa bulan ini.
$awal = date('Y-m-01');                                // tanggal 1 bulan ini

$r = $db->sql("select count(*) as n from users where role='ibu'");                              // jumlah ibu
$jmlIbu = $r[0]['n'];
$r = $db->sql("select count(*) as n from anak");                                                // jumlah anak
$jmlAnak = $r[0]['n'];
$r = $db->sql("select count(*) as n from pemeriksaan where tanggal >= '$awal'");                // pemeriksaan bulan ini
$jmlPeriksa = $r[0]['n'];

// Anak yang belum punya pemeriksaan bulan ini (NOT EXISTS = "tidak ada baris yang cocok")
$belum = $db->sql("select a.id, a.nama, a.tgl_lahir, u.nama as nama_ibu,
                   timestampdiff(month, a.tgl_lahir, curdate()) as bln
                   from anak a join users u on u.id = a.id_user
                   where not exists (select 1 from pemeriksaan p where p.id_anak = a.id and p.tanggal >= '$awal')
                   order by a.nama");
?>
<h1 class="h4 fw-bold mb-1">Halo, <?= htmlspecialchars($_SESSION['nama']) ?></h1>
<p class="text-muted mb-4">Dashboard bidan</p>

<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3"><div class="kartu p-3 h-100"><div class="small text-muted">Ibu terdaftar</div><div class="angka"><?= $jmlIbu ?></div></div></div>
  <div class="col-6 col-lg-3"><div class="kartu p-3 h-100"><div class="small text-muted">Anak terdaftar</div><div class="angka"><?= $jmlAnak ?></div></div></div>
  <div class="col-6 col-lg-3"><div class="kartu p-3 h-100"><div class="small text-muted">Diperiksa bulan ini</div><div class="angka"><?= $jmlPeriksa ?></div></div></div>
  <div class="col-6 col-lg-3"><div class="kartu p-3 h-100"><div class="small text-muted">Belum diperiksa</div><div class="angka"><?= count($belum) ?></div></div></div>
</div>

<div class="kartu p-3">
  <h2 class="h6 fw-bold">Belum diperiksa bulan ini</h2>
  <?php if (count($belum) == 0): ?><p class="text-muted small mb-0">Semua anak sudah diperiksa bulan ini.</p>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <tr><th>Nama anak</th><th>Umur</th><th>Ibu</th><th></th></tr>
        <?php foreach ($belum as $a): ?>                                  <!-- satu baris tiap anak -->
          <tr>
            <td class="fw-semibold"><?= htmlspecialchars($a['nama']) ?></td>
            <td><?= floor($a['bln'] / 12) ?> th <?= $a['bln'] % 12 ?> bln</td>      <!-- umur dari selisih bulan -->
            <td><?= htmlspecialchars($a['nama_ibu']) ?></td>
            <td class="text-end"><a href="./?page=tambah-pemeriksaan&anak=<?= (int)$a['id'] ?>" class="btn btn-sm btn-kc">Input pemeriksaan</a></td>   <!-- ke form pemeriksaan, anaknya sudah terpilih -->
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  <?php endif; ?>
</div>