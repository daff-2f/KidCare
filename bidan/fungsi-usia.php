<?php
// Menghitung usia anak tepat pada tanggal pemeriksaan, bukan tanggal hari ini.
function hitungUsiaSaatPemeriksaan($tanggalLahir, $tanggalPemeriksaan) {
    $lahir = new DateTime($tanggalLahir);
    $periksa = new DateTime($tanggalPemeriksaan);

    // DateTime::diff menghasilkan selisih tahun, bulan, dan hari.
    $selisih = $lahir->diff($periksa);

    // Usia hari dipakai sebagai data detail dan usia bulan penuh untuk standar antropometri.
    return [
        'hari' => (int)$selisih->days,
        'bulan' => ((int)$selisih->y * 12) + (int)$selisih->m,
        'tahun' => (int)$selisih->y,
        'sisa_bulan' => (int)$selisih->m,
        'sisa_hari' => (int)$selisih->d
    ];
}
?>
