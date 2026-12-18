<?php
/**
 * KIDCARE - FUNGSI KATEGORI ANTROPOMETRI
 *
 * Catatan penting:
 * Batas kategori antropometri menggunakan Z-Score (SD).
 * Z-Score diperoleh dari data referensi sesuai umur,
 * jenis kelamin, dan indeks antropometri.
 *
 * Fungsi ini hanya mengklasifikasikan Z-Score yang sudah dihitung.
 * Referensi yang digunakan aplikasi saat ini masih berupa data
 * simulasi/internal dan belum menjadi standar resmi WHO atau Kemenkes.
 */
function kategoriKemenkes(float $z, string $indeks): string
{
    switch ($indeks) {
        case 'bbu': // Berat Badan menurut Umur, 0-60 bulan
            if ($z < -3) return 'Berat badan sangat kurang';
            if ($z < -2) return 'Berat badan kurang';
            if ($z <= 1) return 'Berat badan normal';
            return 'Risiko berat badan lebih';

        case 'tbu': // Panjang/Tinggi Badan menurut Umur, 0-60 bulan
            if ($z < -3) return 'Sangat pendek';
            if ($z < -2) return 'Pendek';
            if ($z <= 3) return 'Normal';
            return 'Tinggi';

        case 'bbtb': // Berat Badan menurut Panjang/Tinggi Badan, 0-60 bulan
            if ($z < -3) return 'Gizi buruk';
            if ($z < -2) return 'Gizi kurang';
            if ($z <= 1) return 'Gizi baik';
            if ($z <= 2) return 'Berisiko gizi lebih';
            if ($z <= 3) return 'Gizi lebih';
            return 'Obesitas';
    }
    return 'Indeks tidak dikenal';
}

function perluTinjauanBidan(?float $zBbu, ?float $zTbu, ?float $zBbtb): bool
{
    // Penanda tindak lanjut; bukan diagnosis dan bukan pengganti pemeriksaan tenaga kesehatan.
    return ($zBbu !== null && $zBbu < -2)
        || ($zTbu !== null && $zTbu < -2)
        || ($zBbtb !== null && ($zBbtb < -2 || $zBbtb > 1));
}

// Alias nama fungsi yang dipakai halaman hasil skrining.
function kategoriZScore($z, string $indeks): string
{
    if ($z === null || $z === '') return 'Belum tersedia';
    return kategoriKemenkes((float)$z, $indeks);
}

function hasilPerluDitinjau($zTbu, $zBbu, $zBbtb): bool
{
    if ($zTbu === null || $zTbu === '') $zTbu = null;
    if ($zBbu === null || $zBbu === '') $zBbu = null;
    if ($zBbtb === null || $zBbtb === '') $zBbtb = null;
    return perluTinjauanBidan(
        $zBbu === null ? null : (float)$zBbu,
        $zTbu === null ? null : (float)$zTbu,
        $zBbtb === null ? null : (float)$zBbtb
    );
}
