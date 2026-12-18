<?php

require_once __DIR__ . '/fungsi-kategori.php';

// Mengambil data pemeriksaan dan hasil skrining.
$dataSkrining = $db->sql("
    SELECT
        p.id,
        p.tanggal,
        p.bb,
        p.tb,
        p.ukur,

        a.nama AS nama_anak,
        a.jk,

        u.nama AS nama_ibu,

        hs.usia_hari,
        hs.usia_bulan,

        hs.zscore_tbu,
        hs.zscore_bbu,
        hs.zscore_bbtb,

        hs.status_tbu,
        hs.status_bbu,
        hs.status_bbtb,

        hs.perlu_perhatian,
        hs.status_proses,
        hs.catatan_skrining

    FROM pemeriksaan p

    JOIN anak a
        ON a.id = p.id_anak

    JOIN users u
        ON u.id = a.id_user

    LEFT JOIN hasil_skrining hs
        ON hs.id_pemeriksaan = p.id

    ORDER BY p.tanggal DESC, a.nama

    LIMIT 300
");

?>

<h1 class="h4 fw-bold mb-1">
    Hasil Skrining Anak
</h1>

<p class="text-muted mb-3">
    Hasil perhitungan indikator pertumbuhan anak.
</p>

<div class="alert alert-warning small">
    <strong>Catatan:</strong>
    Z-Score menggunakan referensi simulasi internal KidCare.
    Hasil hanya untuk demonstrasi aplikasi, bukan standar WHO/Kemenkes
    dan bukan diagnosis medis.
</div>

<div class="kartu p-3">

    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Anak</th>
                    <th>Ibu</th>
                    <th>Usia</th>
                    <th>TB/U atau PB/U</th>
                    <th>BB/U</th>
                    <th>BB/TB atau BB/PB</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!$dataSkrining): ?>

                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            Belum ada data pemeriksaan.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($dataSkrining as $s): ?>

                        <tr>

                            <td>
                                <?= date('d/m/Y', strtotime($s['tanggal'])) ?>
                            </td>

                            <td class="fw-semibold">
                                <?= htmlspecialchars($s['nama_anak']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($s['nama_ibu']) ?>
                            </td>

                            <td>
                                <?= $s['usia_bulan'] !== null
                                    ? (int)$s['usia_bulan'] . ' bln'
                                    : 'Belum dihitung' ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($s['status_tbu'] ?: 'Belum tersedia') ?>

                                <?php if ($s['zscore_tbu'] !== null): ?>
                                    <br>
                                    <small class="text-muted">
                                        Z: <?= number_format((float)$s['zscore_tbu'], 2) ?>
                                    </small>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($s['status_bbu'] ?: 'Belum tersedia') ?>

                                <?php if ($s['zscore_bbu'] !== null): ?>
                                    <br>
                                    <small class="text-muted">
                                        Z: <?= number_format((float)$s['zscore_bbu'], 2) ?>
                                    </small>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($s['status_bbtb'] ?: 'Belum tersedia') ?>

                                <?php if ($s['zscore_bbtb'] !== null): ?>
                                    <br>
                                    <small class="text-muted">
                                        Z: <?= number_format((float)$s['zscore_bbtb'], 2) ?>
                                    </small>
                                <?php endif; ?>
                            </td>

                            <td>

                                <?php if ($s['status_proses'] === 'selesai'): ?>

                                    <?php if (hasilPerluDitinjau(
                                        $s['zscore_tbu'],
                                        $s['zscore_bbu'],
                                        $s['zscore_bbtb']
                                    )): ?>

                                        <span class="badge text-bg-danger">
                                            Perlu ditinjau
                                        </span>

                                    <?php else: ?>

                                        <span class="badge text-bg-success">
                                            Selesai
                                        </span>

                                    <?php endif; ?>

                                <?php elseif ($s['status_proses'] === 'tidak_memenuhi_syarat'): ?>

                                    <span class="badge text-bg-secondary">
                                        Di luar rentang
                                    </span>

                                <?php else: ?>

                                    <span class="badge text-bg-warning">
                                        Belum tersedia
                                    </span>

                                <?php endif; ?>

                            </td>

                        </tr>

                        <?php if (!empty($s['catatan_skrining'])): ?>

                            <tr class="table-light">
                                <td colspan="8" class="small text-muted">
                                    Catatan:
                                    <?= htmlspecialchars($s['catatan_skrining']) ?>
                                </td>
                            </tr>

                        <?php endif; ?>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>