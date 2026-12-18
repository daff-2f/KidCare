<?php
$data = $db->sql("select judul, isipengumuman, waktu, gambar from pengumuman order by waktu desc");   // semua pengumuman, terbaru di atas
?>
<h1 class="h4 fw-bold mb-4">Pengumuman</h1>
<?php if (count($data) == 0): ?> <!--Jika belum ada pengumuman di tabel pengumuman-->
  <div class="kartu p-3 text-muted">Belum ada pengumuman.</div> <!--Pesan bila belum ada pengumuman-->
<?php endif; ?> <!--Menutup pengecekan pengumuman kosong-->
<div class="row g-3"> <!--Grid daftar kartu pengumuman-->
  <?php foreach ($data as $d):                                                         // Loop untuk setiap baris pengumuman ($d).
    $adaGambar = ($d['gambar'] != '' && is_file("../assets/img2/" . basename($d['gambar'])));   // Mengecek apakah nama file gambar tidak kosong dan file tersebut benar-benar ada di ../assets/img2/
  ?>
    <div class="col-12"> <!--Kolom penuh per kartu pengumuman-->
      <div class="kartu p-3"> <!--Kartu pengumuman-->
        <div class="d-flex flex-wrap gap-3">                                          <!-- gambar di kiri, teks di kanan -->
          <?php if ($adaGambar): ?>                                                    <!-- tampilkan gambar kalau ada -->
            <img src="../assets/img2/<?= rawurlencode(basename($d['gambar'])) ?>" alt="<?= htmlspecialchars($d['judul']) ?>" class="rounded" style="height:110px; max-width:180px; object-fit:cover">
          <?php endif; ?>
          <div class="flex-grow-1">                                                    <!-- teks mengisi sisa lebar -->
            <div class="fw-bold"><?= htmlspecialchars($d['judul']) ?></div>            <!-- judul -->
            <div class="small text-muted mb-2"><?= date('d/m/Y H:i', strtotime($d['waktu'])) ?></div>   <!-- Tanggal dan waktu publikasi pengumuman -->
            <div><?= nl2br(htmlspecialchars($d['isipengumuman'])) ?></div>             <!-- isi; nl2br mengubah baris baru menjadi <br>, htmlspecialchars mengamankan HTML -->
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>