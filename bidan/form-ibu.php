<?php

// Mengambil ID dari URL.
// Jika ID = 0 berarti menambah akun baru.
// Jika ID > 0 berarti mengedit akun yang sudah ada.
$id = (int)($_GET['id'] ?? 0);

// Menyiapkan array untuk menyimpan data akun ibu.
$data = [];

// Menyiapkan array untuk menampung pesan kesalahan.
$error = [];


// Jika ID lebih dari 0, berarti sedang mengedit akun ibu.
if ($id > 0) {

    // Mengambil data akun berdasarkan ID dan memastikan role-nya ibu.
    $data = $db->get("users", [
        'id' => $id,
        'role' => 'ibu'
    ]);

    // Jika akun tidak ditemukan, kembali ke halaman Data Ibu.
    if (!$data) {
        echo "<script>window.location.assign('./?page=ibu');</script>";
        return;
    }
}


// Menyiapkan nilai awal kolom form berdasarkan data database.
$nilaiNama = $data['nama'] ?? '';
$nilaiUser = $data['user'] ?? '';


// Jika tombol Simpan ditekan.
if (isset($_POST['csimpan'])) {

    // Mengambil input nama dan menghapus spasi di bagian tepi.
    $tnama = trim($_POST['tnama'] ?? '');

    // Mengambil input username.
    $tuser = trim($_POST['tuser'] ?? '');

    // Mengambil input password tanpa menghapus spasi.
    $tpass = $_POST['tpass'] ?? '';


    // Memeriksa nama agar tidak kosong dan maksimal 100 karakter.
    if ($tnama == '' || strlen($tnama) > 100) {
        $error[] = 'Nama ibu wajib diisi (maksimal 100 karakter).';
    }


    // Memeriksa format username.
    // Username hanya boleh menggunakan huruf kecil, angka, dan underscore.
    if (!preg_match('/^[a-z0-9_]{3,20}$/', $tuser)) {

        $error[] = 'Username 3-20 karakter: huruf kecil, angka, atau underscore.';

    } else {

        // Memeriksa apakah username sudah digunakan akun lain.
        // ID akun yang sedang diedit dikecualikan dari pencarian.
        $usernameDipakai = $db->sql("
            SELECT id FROM users
            WHERE user = '" . addslashes($tuser) . "'
            AND id <> '$id'
            LIMIT 1
        ");

        // Jika ditemukan username yang sama, tampilkan pesan error.
        if (!empty($usernameDipakai)) {
            $error[] = 'Username sudah dipakai.';
        }
    }


    // Jika sedang menambah akun baru.
    if ($id == 0) {

        // Password wajib diisi dengan panjang 6-100 karakter.
        if (strlen($tpass) < 6 || strlen($tpass) > 100) {
            $error[] = 'Password wajib diisi (6-100 karakter).';
        }

    } else {

        // Jika sedang mengedit, password boleh dikosongkan.
        // Jika diisi, panjangnya harus 6-100 karakter.
        if ($tpass != '' && (strlen($tpass) < 6 || strlen($tpass) > 100)) {
            $error[] = 'Password baru harus 6-100 karakter.';
        }
    }


    // Jika tidak ada kesalahan, lanjutkan proses penyimpanan.
    if (empty($error)) {

        // Jika ID = 0, berarti menambahkan akun ibu baru.
        if ($id == 0) {

            // Menambahkan akun baru ke tabel users.
            $ok = $db->insert("users", [

                // Menyimpan username ibu.
                'user' => $tuser,

                // Menyimpan password dalam bentuk MD5.
                'pass' => md5($tpass),

                // Menyimpan nama lengkap ibu.
                'nama' => $tnama,

                // Role otomatis diatur menjadi ibu.
                'role' => 'ibu'
            ]);

        } else {

            // Menyiapkan data nama dan username yang akan diperbarui.
            $ubah = [
                'nama' => addslashes($tnama),
                'user' => addslashes($tuser)
            ];

            // Jika password diisi, tambahkan password baru ke data perubahan.
            if ($tpass != '') {
                $ubah['pass'] = md5($tpass);
            }

            // Memperbarui akun ibu berdasarkan ID.
            $ok = $db->save("users", $ubah, [
                'id' => $id,
                'role' => 'ibu'
            ]);
        }


        // Jika proses penyimpanan berhasil.
        if ($ok) {

            // Jika akun yang diedit adalah akun yang sedang login,
            // perbarui nama di session agar langsung berubah.
            if ($id == (int)($_SESSION['id'] ?? 0)) {
                $_SESSION['nama'] = $tnama;
            }

            // Kembali ke halaman Data Ibu.
            echo "<script>window.location.assign('./?page=ibu');</script>";
            return;
        }

        // Jika penyimpanan gagal.
        $error[] = 'Data gagal disimpan. Silakan coba lagi.';
    }


    // Mengembalikan isian form jika terjadi kesalahan.
    $nilaiNama = $tnama;
    $nilaiUser = $tuser;
}
?>

<!-- Judul halaman menyesuaikan mode tambah atau edit. -->
<h1 class="h4 fw-bold mb-3">
    <?= $id > 0 ? 'Ubah Data Ibu' : 'Tambah Ibu' ?>
</h1>
<!-- Kotak utama form. -->
<div class="kartu p-4" style="max-width:600px">

    <!-- Menampilkan seluruh pesan kesalahan. -->
    <?php foreach ($error as $e): ?>
        <div class="alert alert-danger py-2">
            <?= htmlspecialchars($e) ?>
        </div>

    <?php endforeach; ?>

    <!-- Form tambah atau edit akun ibu. -->
    <form method="post" action="#">

        <!-- Input nama lengkap ibu. -->
        <div class="mb-3">
            <label class="form-label">Nama Ibu</label>
            <input
                type="text"
                name="tnama"
                class="form-control"
                maxlength="100"
                required
                value="<?= htmlspecialchars($nilaiNama) ?>"
            >
        </div>

        <!-- Input username ibu. -->
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input
                type="text"
                name="tuser"
                class="form-control"
                maxlength="20"
                required
                pattern="[a-z0-9_]{3,20}"
                value="<?= htmlspecialchars($nilaiUser) ?>"
            >
            <div class="form-text">
                Username 3-20 karakter: huruf kecil, angka, atau underscore.
            </div>
        </div>

        <!-- Input password ibu. -->
        <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group">
                <input
                    type="text"
                    name="tpass"
                    id="tpassIbu"
                    class="form-control"
                    autocomplete="new-password"
                    <?= $id == 0 ? 'required' : '' ?>
                >
                <!-- Tombol untuk menampilkan atau menyembunyikan password. -->
                <button
                    type="button"
                    class="btn btn-outline-secondary"
                    id="mataIbu"
                    aria-label="Tampilkan atau sembunyikan password"
                >
                    <i class="bi bi-eye" id="ikonIbu"></i>
                </button>
            </div>
            <!-- Keterangan password menyesuaikan mode tambah atau edit. -->
            <div class="form-text">
                <?= $id > 0
                    ? 'Kosongkan jika tidak ingin mengganti password.'
                    : 'Minimal 6 karakter. Berikan password ini kepada ibu.' ?>
            </div>
        </div>
        <!-- Tombol menyimpan data. -->
        <input
            type="submit"
            name="csimpan"
            value="Simpan"
            class="btn btn-kc"
        >
        <!-- Tombol kembali ke daftar ibu. -->
        <a href="./?page=ibu" class="btn btn-light">
            Batal
        </a>
    </form>
</div>
<script>

// Ikon mata digunakan untuk menampilkan atau menyembunyikan password.
document.getElementById('mataIbu').addEventListener('click', function () {

    // Mengambil kolom password.
    var kolom = document.getElementById('tpassIbu');

    // Memeriksa apakah password sedang disembunyikan.
    var tampil = kolom.type === 'password';

    // Mengubah tipe kolom password.
    kolom.type = tampil ? 'text' : 'password';

    // Mengubah ikon mata sesuai kondisi password.
    document.getElementById('ikonIbu').className =
        tampil ? 'bi bi-eye-slash' : 'bi bi-eye';

});

</script>