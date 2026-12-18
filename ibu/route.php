<?php

// Mengambil parameter page dari URL.
$p = $_GET['page'] ?? '';


// Memilih halaman berdasarkan parameter page.
switch ($p) {

    // Menampilkan halaman anak milik ibu.
    case 'anak':
        require_once 'anak.php';
        break;


    // Menampilkan halaman pengumuman.
    case 'pengumuman':
        require_once 'pengumuman.php';
        break;


    // Menampilkan halaman pengaturan akun ibu.
    case 'akun':
        require_once 'akun.php';
        break;


    // Jika parameter tidak dikenali, tampilkan dashboard.
    default:
        require_once 'dashboard.php';
        break;
}
?>