<?php

// Memanggil fungsi untuk menghitung usia anak.
require_once __DIR__ . '/fungsi-usia.php';

// Memanggil fungsi untuk menentukan kategori Z-Score.
require_once __DIR__ . '/fungsi-kategori.php';


// Mengambil data referensi simulasi langsung dari PHP.

function ambilReferensi($indeks, $jk, $nilai)
{
    // Menyamakan format jenis kelamin.
    $jk = strtoupper(trim($jk));

    if (in_array($jk, ['LAKI-LAKI', 'LAKI LAKI', 'MALE', '1'])) {
        $jk = 'L';
    } elseif (in_array($jk, ['PEREMPUAN', 'FEMALE', '2'])) {
        $jk = 'P';
    }

    // Memastikan nilai pengukuran tersedia.
    if (!is_numeric($nilai)) {
        return null;
    }

    $nilai = (float)$nilai;

    // Referensi simulasi berdasarkan usia.
    if ($indeks == 'bbu') {

        if ($nilai < 0 || $nilai > 60) {
            return null;
        }

        $median = ($jk == 'L')
            ? 3.3 + (0.55 * $nilai)
            : 3.2 + (0.50 * $nilai);

        return [
            'median' => $median,
            'sd' => 1.2
        ];
    }

    // Referensi simulasi tinggi/panjang badan menurut usia.
    if ($indeks == 'tbu') {

        if ($nilai < 0 || $nilai > 60) {
            return null;
        }

        $median = ($jk == 'L')
            ? 49.9 + (2.2 * $nilai)
            : 49.1 + (2.1 * $nilai);

        return [
            'median' => $median,
            'sd' => 3.5
        ];
    }

    // Referensi simulasi berat badan menurut tinggi badan.
    if ($indeks == 'bbtb') {

        if ($nilai < 45 || $nilai > 120) {
            return null;
        }

        $median = 2.5 + (0.09 * ($nilai - 45));

        return [
            'median' => $median,
            'sd' => 1.2
        ];
    }

    return null;
}


// Menghitung nilai Z-Score.

function hitungZ($nilai, $median, $sd)
{
    // Menghitung Z-Score menggunakan rumus:
    // Z = (Nilai pengukuran - Median) / Standar Deviasi.

    // Memastikan standar deviasi lebih besar dari nol.
    return $sd > 0
        ? round(($nilai - $median) / $sd, 3)
        : null;
}


// Menghitung seluruh hasil skrining.

function hitungSkrining($anak, $periksa)
{
    // Mengambil jenis kelamin anak.
    $jk = strtoupper(trim($anak['jk']));

    // Menghitung usia anak berdasarkan tanggal lahir
    // dan tanggal pemeriksaan.
    $usia = hitungUsiaSaatPemeriksaan(
        $anak['tgl_lahir'],
        $periksa['tanggal']
    );

    // Mengambil usia anak dalam bulan.
    $bulan = $usia['bulan'];

    // Mengambil berat badan anak.
    $bb = (float)$periksa['bb'];

    // Mengambil tinggi atau panjang badan anak.
    $tb = (float)$periksa['tb'];

    // Menyesuaikan hasil pengukuran berdasarkan posisi anak.
    // Anak di bawah 24 bulan seharusnya diukur berbaring.
    if ($bulan < 24 && $periksa['ukur'] == 'berdiri') {
        $tb += 0.7;

    // Anak berusia 24 bulan ke atas seharusnya diukur berdiri.
    } elseif ($bulan >= 24 && $periksa['ukur'] == 'berbaring') {
        $tb -= 0.7;
    }

    // Mengambil referensi berat badan menurut umur (BB/U).
    $bbu = ambilReferensi('bbu', $jk, $bulan);

    // Mengambil referensi tinggi badan menurut umur (TB/U atau PB/U).
    $tbu = ambilReferensi('tbu', $jk, $bulan);

    // Mengambil referensi berat badan menurut tinggi badan (BB/TB atau BB/PB).
    $bbtb = ambilReferensi('bbtb', $jk, $tb);

    // Memastikan ketiga referensi berhasil ditemukan.
    if (!$bbu || !$tbu || !$bbtb) {

        // Menentukan alasan skrining tidak dapat dilanjutkan.
        $catatan = 'Usia di luar rentang atau data pengukuran tidak valid.';

        // Mengembalikan status jika referensi tidak tersedia.
        return [
            'status' => 'tidak_memenuhi_syarat',
            'usia' => $usia,
            'catatan_skrining' => $catatan
        ];
    }

    // Menghitung Z-Score berat badan menurut umur.
    $zBbu = hitungZ(
        $bb,
        $bbu['median'],
        $bbu['sd']
    );

    // Menghitung Z-Score tinggi badan menurut umur.
    $zTbu = hitungZ(
        $tb,
        $tbu['median'],
        $tbu['sd']
    );

    // Menghitung Z-Score berat badan menurut tinggi badan.
    $zBbtb = hitungZ(
        $bb,
        $bbtb['median'],
        $bbtb['sd']
    );

    // Mengembalikan seluruh hasil perhitungan skrining.
    return [
        'status' => 'selesai',

        // Menyimpan informasi usia anak.
        'usia' => $usia,

        // Menyimpan hasil Z-Score setiap indikator.
        'zscore_bbu' => $zBbu,
        'zscore_tbu' => $zTbu,
        'zscore_bbtb' => $zBbtb,

        // Menentukan kategori berdasarkan hasil Z-Score.
        'status_bbu' => kategoriZScore($zBbu, 'bbu'),
        'status_tbu' => kategoriZScore($zTbu, 'tbu'),
        'status_bbtb' => kategoriZScore($zBbtb, 'bbtb'),

        // Menentukan apakah hasil perlu ditinjau bidan.
        'perlu_perhatian' => hasilPerluDitinjau(
            $zTbu,
            $zBbu,
            $zBbtb
        ) ? 1 : 0,

        // Mengosongkan catatan jika skrining berhasil.
        'catatan_skrining' => null
    ];
}


// Menyimpan hasil skrining ke database.

function simpanHasilSkrining($db, $id, $anak, $periksa)
{
    // Menghitung seluruh hasil skrining anak.
    $h = hitungSkrining($anak, $periksa);

    // Menghitung usia jika proses skrining tidak berhasil.
    $usia = $h['usia'] ?? hitungUsiaSaatPemeriksaan(
        $anak['tgl_lahir'],
        $periksa['tanggal']
    );

    // Mengambil usia dalam hari dan bulan.
    $hari = (int)$usia['hari'];
    $bulan = (int)$usia['bulan'];

    // Mengambil hasil Z-Score jika tersedia.
    $tbu = $h['zscore_tbu'] ?? null;
    $bbu = $h['zscore_bbu'] ?? null;
    $bbtb = $h['zscore_bbtb'] ?? null;

    // Mengambil kategori masing-masing indikator.
    $stbu = $h['status_tbu'] ?? null;
    $sbbu = $h['status_bbu'] ?? null;
    $sbbtb = $h['status_bbtb'] ?? null;

    // Mengambil status proses skrining.
    $status = $h['status'];

    // Mengambil informasi apakah hasil perlu diperhatikan.
    $perhatian = $h['perlu_perhatian'] ?? 0;

    // Mengambil catatan skrining.
    // Jika skrining berhasil, nilainya NULL agar catatan lama terhapus.
    $catatan = $h['catatan_skrining'] ?? null;

    // Mengubah angka menjadi NULL jika nilainya kosong.
    $nilaiSQL = fn($v) => $v === null
        ? 'NULL'
        : (float)$v;

    // Mengamankan teks sebelum dimasukkan ke query SQL.
    $teksSQL = fn($v) => $v === null
        ? 'NULL'
        : "'" . addslashes($v) . "'";

    // Mengubah hasil angka menjadi format SQL.
    $sqlTbu = $nilaiSQL($tbu);
    $sqlBbu = $nilaiSQL($bbu);
    $sqlBbtb = $nilaiSQL($bbtb);

    // Mengubah kategori menjadi format SQL.
    $sqlStbu = $teksSQL($stbu);
    $sqlSbbu = $teksSQL($sbbu);
    $sqlSbbtb = $teksSQL($sbbtb);

    // Mengubah catatan menjadi format SQL.
    $sqlCatatan = $teksSQL($catatan);

    // Memastikan nilai perhatian berupa angka.
    $perhatian = (int)$perhatian;

    // Menyimpan hasil skrining ke database.
    // Jika ID pemeriksaan sudah ada, hasilnya diperbarui.
    $db->sql("
        INSERT INTO hasil_skrining (
            id_pemeriksaan,
            usia_hari,
            usia_bulan,
            zscore_tbu,
            zscore_bbu,
            zscore_bbtb,
            status_tbu,
            status_bbu,
            status_bbtb,
            perlu_perhatian,
            status_proses,
            catatan_skrining
        )
        VALUES (
            $id,
            $hari,
            $bulan,
            $sqlTbu,
            $sqlBbu,
            $sqlBbtb,
            $sqlStbu,
            $sqlSbbu,
            $sqlSbbtb,
            $perhatian,
            '$status',
            $sqlCatatan
        )
        ON DUPLICATE KEY UPDATE
            usia_hari = VALUES(usia_hari),
            usia_bulan = VALUES(usia_bulan),
            zscore_tbu = VALUES(zscore_tbu),
            zscore_bbu = VALUES(zscore_bbu),
            zscore_bbtb = VALUES(zscore_bbtb),
            status_tbu = VALUES(status_tbu),
            status_bbu = VALUES(status_bbu),
            status_bbtb = VALUES(status_bbtb),
            perlu_perhatian = VALUES(perlu_perhatian),
            status_proses = VALUES(status_proses),
            catatan_skrining = VALUES(catatan_skrining)
    ");

    // Mengembalikan hasil perhitungan kepada pemanggil.
    return $h;
}

?>