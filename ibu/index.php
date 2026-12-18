<?php

// Menyembunyikan pesan error PHP pada tampilan pengguna.
error_reporting(0);

// Memulai session.
session_start();

// Mengatur zona waktu WIB.
date_default_timezone_set("asia/jakarta");


// Memastikan pengguna sudah login sebagai Ibu.
if (!isset($_SESSION['ibu'])) {

    // Jika belum login sebagai Ibu, kembali ke halaman login.
    header("location: ../");
    exit;
}


// Memuat class Database dari folder utama.
require_once '../config.php';

// Membuat objek koneksi database.
$db = new Database();


// Mengambil parameter halaman dari URL.
$p = $_GET['page'] ?? '';


// Menyiapkan daftar menu sidebar Ibu.
$menu = [

    // Menu dashboard.
    ['', 'Dashboard', 'bi-speedometer2'],

    // Menu anak milik ibu.
    ['anak', 'Anak Saya', 'bi-emoji-smile'],

    // Menu pengumuman.
    ['pengumuman', 'Pengumuman', 'bi-megaphone'],

    // Menu baru untuk pengaturan akun Ibu.
    ['akun', 'Pengaturan Akun', 'bi-person-gear']

];

?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KidCare - Ibu</title>
    <!-- Memuat Bootstrap 5. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Memuat Bootstrap Icons. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Memuat CSS utama KidCare. -->
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="d-lg-flex">

    <!-- Sidebar untuk laptop -->
    <aside class="sidebar d-none d-lg-flex flex-column p-3">

        <!-- Logo KidCare. -->
        <a class="brand mb-4" href="./">
            <i class="bi bi-balloon-heart-fill"></i> KidCare
        </a>

        <!-- Daftar menu sidebar. -->
        <ul class="nav flex-column">
            <?php foreach ($menu as $m): ?>
                <li class="nav-item">
                    <a
                        class="nav-link <?= ($p == $m[0]) ? 'active' : '' ?>"
                        href="./<?= $m[0] == '' ? '' : '?page=' . $m[0] ?>"
                    >
                        <i class="bi <?= $m[2] ?> me-2"></i>
                        <?= $m[1] ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

        <!-- Informasi akun Ibu di bagian bawah sidebar. -->
        <div class="mt-auto pt-3 border-top">
            <div class="small text-muted">
                Ibu
            </div>
            <div class="fw-semibold mb-2">
                <?= htmlspecialchars($_SESSION['nama']) ?>
            </div>

            <!-- Tombol logout. -->
            <a class="btn btn-kc-outline btn-sm w-100" href="../logout.php">
                <i class="bi bi-box-arrow-right me-1"></i>
                Keluar
            </a>
        </div>
    </aside>

    <!-- Bar atas untuk hp -->
    <div class="topbar-mobile d-lg-none d-flex align-items-center justify-content-between p-3">

        <!-- Logo KidCare. -->
        <a class="brand" href="./">
            <i class="bi bi-balloon-heart-fill"></i> KidCare
        </a>

        <!-- Tombol membuka menu HP. -->
        <button
            class="btn btn-kc-outline btn-sm"
            data-bs-toggle="offcanvas"
            data-bs-target="#menuHP"
        >
            <i class="bi bi-list fs-5"></i>
        </button>
    </div>

    <!-- Menu geser untuk hp -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="menuHP">
        <div class="offcanvas-header">
            <span class="brand">KidCare</span>
            <button class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">

            <!-- Daftar menu versi HP. -->
            <ul class="nav flex-column">
                <?php foreach ($menu as $m): ?>
                    <li class="nav-item">
                        <a
                            class="nav-link <?= ($p == $m[0]) ? 'active' : '' ?>"
                            href="./<?= $m[0] == '' ? '' : '?page=' . $m[0] ?>"
                        >

                            <i class="bi <?= $m[2] ?> me-2"></i>
                            <?= $m[1] ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>


            <!-- Informasi akun Ibu versi HP. -->
            <div class="mt-auto pt-3 border-top">
                <div class="fw-semibold mb-2">
                    <?= htmlspecialchars($_SESSION['nama']) ?>
                </div>
                <a class="btn btn-kc-outline btn-sm w-100" href="../logout.php">
                    Keluar
                </a>
            </div>
        </div>
    </div>

    <!-- Isi halaman -->
    <main class="app-main">
        <div class="container-fluid p-3 p-lg-4">
            <?php
            // Memuat halaman sesuai parameter page melalui route.php.
            require_once 'route.php';
            ?>


            <!-- Disclaimer KidCare. -->
            <p class="small text-muted mt-4 mb-0">
                KidCare adalah pendamping Buku KIA,
                bukan pengganti dokumen resmi dan bukan alat diagnosis medis.
            </p>
        </div>
    </main>
</div>


<!-- Memuat JavaScript Bootstrap agar offcanvas berfungsi. -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>