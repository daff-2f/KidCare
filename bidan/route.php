<?php

// Mengambil nilai parameter page dari URL.
$p = $_GET['page'] ?? '';


// Memilih halaman berdasarkan parameter page.
switch ($p) {

    //Ibu
    // Menampilkan daftar ibu.
    case 'ibu':
        require_once 'ibu.php';
        break;

    // Menampilkan form tambah ibu.
    case 'tambah-ibu':
        require_once 'form-ibu.php';
        break;

    // Menampilkan form edit ibu.
    case 'edit-ibu':
        require_once 'form-ibu.php';
        break;

    // Memproses penghapusan ibu.
    case 'hapus-ibu':
        require_once 'del-ibu.php';
        break;

    //Anak
    // Menampilkan daftar anak.
    case 'anak':
        require_once 'anak.php';
        break;

    // Menampilkan form tambah anak.
    case 'tambah-anak':
        require_once 'form-anak.php';
        break;

    // Menampilkan form edit anak.
    case 'edit-anak':
        require_once 'form-anak.php';
        break;

    // Memproses penghapusan anak.
    case 'hapus-anak':
        require_once 'del-anak.php';
        break;

    //Pemeriksaan
    // Menampilkan daftar pemeriksaan.
    case 'pemeriksaan':
        require_once 'pemeriksaan.php';
        break;
        
    // Skrining
// Menampilkan hasil skrining pertumbuhan anak.
case 'skrining':
    require_once 'skrining.php';
    break;

    // Menampilkan form tambah pemeriksaan.
    case 'tambah-pemeriksaan':
        require_once 'form-pemeriksaan.php';
        break;

    // Menampilkan form edit pemeriksaan.
    case 'edit-pemeriksaan':
        require_once 'form-pemeriksaan.php';
        break;

    // Memproses penghapusan pemeriksaan.
    case 'hapus-pemeriksaan':
        require_once 'del-pemeriksaan.php';
        break;

    // Imunisasi
    // Menampilkan daftar imunisasi.
    case 'imunisasi':
        require_once 'imunisasi.php';
        break;

    // Menampilkan form tambah imunisasi.
    case 'tambah-imunisasi':
        require_once 'form-imunisasi.php';
        break;

    // Menampilkan form edit imunisasi.
    case 'edit-imunisasi':
        require_once 'form-imunisasi.php';
        break;

    // Memproses penghapusan imunisasi.
    case 'hapus-imunisasi':
        require_once 'del-imunisasi.php';
        break;

    // Pengumuman
    // Menampilkan daftar pengumuman.
    case 'pengumuman':
        require_once 'pengumuman.php';
        break;

    // Menampilkan form tambah pengumuman.
    case 'tambah-pengumuman':
        require_once 'form-pengumuman.php';
        break;

    // Menampilkan form edit pengumuman.
    case 'edit-pengumuman':
        require_once 'form-pengumuman.php';
        break;

    // Memproses penghapusan pengumuman.
    case 'hapus-pengumuman':
        require_once 'del-pengumuman.php';
        break;

    // Setting Akun

    // Menampilkan halaman pengaturan akun Bidan.
    case 'akun':
        require_once 'akun.php';
        break;


    // Jika parameter tidak dikenali, tampilkan dashboard.
    default:
        require_once 'dashboard.php';
        break;
}
?>