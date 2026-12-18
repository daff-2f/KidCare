<?php
// Dashboard ibu: anak milik ibu yang login + pemeriksaan terakhirnya.
// Yang dipakai adalah id akun dari session ($_SESSION['id']), BUKAN dari alamat/URL, jadi ibu tidak bisa melihat anak orang lain.
$anak = $db->getWhere("anak", ['id_user' => (int)$_SESSION['id']]);   // mencari dan mengambil semua data anak milik ibu yang sedang login dari tabel anak, lalu menyimpannya ke variabel $anak.
?>
<h1 class="h4 fw-bold mb-4">Halo, <?= htmlspecialchars($_SESSION['nama']) ?></h1> <!-- Menampilkan sapaan "Halo, [Nama Ibu]" secara aman. -->
<h2 class="h6 fw-bold">Anak saya</h2>
<div class="row g-3">
  <?php if (count($anak) == 0): ?> <!-- Jika ibu belum memiliki data anak yang terhubung (0 baris), tampilkan pesan info. -->
    <div class="col-12"><div class="kartu p-3 text-muted">Belum ada anak yang terhubung ke akun Anda. Hubungi bidan di Posyandu.</div></div>
  <?php endif; ?>

  <?php foreach ($anak as $a):
      // umur (selisih bulan) dan pemeriksaan terakhir anak ini. (int) memastikan id berupa angka sebelum masuk ke SQL
      $u = $db->sql("select timestampdiff(month, tgl_lahir, curdate()) as bln from anak where id = '" . (int)$a['id'] . "'"); //Menghitung selisih bulan antara tgl_lahir anak dan tanggal hari ini (curdate()) sebagai bln.
      $bln = $u[0]['bln']; //Mengambil nilai umur dalam bulan dari hasil query pertama.
      $r = $db->sql("select tanggal, bb, tb, lk, ukur, catatan from pemeriksaan where id_anak = '" . (int)$a['id'] . "' order by tanggal desc limit 1"); //Mengambil 1 data pemeriksaan terakhir anak berdasarkan tanggal terbaru.
      $pm = $r[0] ?? null;                                                // null jika belum pernah diperiksa
  ?>
    <div class="col-md-6 col-lg-4">
      <div class="kartu p-3 h-100">
        <div class="fw-bold"><?= htmlspecialchars($a['nama']) ?></div>
        <div class="small text-muted mb-2"><?= $a['jk'] == 'L' ? 'Laki-laki' : 'Perempuan' ?> &middot; <?= floor($bln / 12) ?> th <?= $bln % 12 ?> bln</div> <!-- Menampilkan jenis kelamin ("Laki-laki" jika 'L', selain itu "Perempuan") serta umur dalam format tahun dan bulan. -->
        <?php if ($pm): ?>
          <div class="small text-muted">Pemeriksaan terakhir (<?= date('d/m/Y', strtotime($pm['tanggal'])) ?>)</div>
          <div>BB <strong><?= $pm['bb'] ?? '-' ?></strong> kg &middot; <?= ($pm['ukur'] == 'berbaring') ? 'PB' : 'TB' ?> <strong><?= $pm['tb'] ?? '-' ?></strong> cm</div> <!-- Menampilkan berat badan (BB) dan panjang/tinggi badan (PB jika ukur bernilai 'berbaring', selain itu TB).-->
          <?php if ($pm['lk'] !== null): ?><div class="small">Lingkar kepala: <?= $pm['lk'] ?> cm</div><?php endif; ?> <!--Jika lingkar kepala (lk) tidak null, tampilkan nilainya dalam cm. -->
          <?php if ($pm['catatan']): ?><div class="small mt-1">Catatan: <?= htmlspecialchars($pm['catatan']) ?></div><?php endif; ?> <!-- Jika ada catatan pemeriksaan -->
        <?php else: ?>
          <div class="small text-muted">Belum ada data pemeriksaan.</div> <!-- Menampilkan teks bahwa belum ada data pemeriksaan.-->
        <?php endif; ?>
        <a href="./?page=anak&id=<?= (int)$a['id'] ?>" class="btn btn-sm btn-kc mt-3">Lihat riwayat dan grafik</a>   <!-- Tombol menuju halaman detail riwayat dan grafik anak tersebut -->
      </div>
    </div>
  <?php endforeach; ?> <!-- Menutup loop $anak-->
</div>

<?php
// Pengumuman terbaru dari Posyandu (2 teratas)
$umum = $db->sql("select judul, isipengumuman, waktu from pengumuman order by waktu desc limit 2");   // 2 pengumuman paling baru
?>
<div class="kartu p-3 mt-4">                                                      <!-- kotak pengumuman terbaru -->
  <div class="d-flex justify-content-between align-items-center mb-2">
    <h2 class="h6 fw-bold mb-0">Pengumuman terbaru</h2>
    <a href="./?page=pengumuman" class="small">Lihat semua</a>                         <!-- ke halaman semua pengumuman -->
  </div>
  <?php if (count($umum) == 0): ?><p class="text-muted small mb-0">Belum ada pengumuman.</p><?php endif; ?> <!-- Menampilkan pesan jika belum ada pengumuman sama sekali. -->
  <?php foreach ($umum as $u): ?>                                                     <!-- Melakukan loop untuk setiap pengumuman di $umum. -->
    <div class="mb-2">
      <div class="fw-semibold"><?= htmlspecialchars($u['judul']) ?></div>             <!-- judul -->
      <div class="small text-muted"><?= date('d/m/Y H:i', strtotime($u['waktu'])) ?></div>   <!-- waktu -->
      <div class="small"><?= htmlspecialchars($u['isipengumuman']) ?></div>           <!-- Menampilkan isi pengumuman secara aman -->
    </div>
  <?php endforeach; ?>
</div>