<?php

// Mengambil ID Ibu yang sedang login.
$id = (int)$_SESSION['id'];

// Mengambil data akun berdasarkan ID dan memastikan role-nya ibu.
$data = $db->get("users", [
    'id' => $id,
    'role' => 'ibu'
]);

// Jika akun tidak ditemukan, hentikan proses.
if (!$data) {
    echo "<div class='alert alert-danger'>Akun tidak ditemukan.</div>";
    return;
}


// Menyiapkan nilai awal form.
$nilaiNama = $data['nama'];
$nilaiUser = $data['user'];

// Menyiapkan array pesan kesalahan.
$error = [];


// Jika tombol Simpan ditekan.
if (isset($_POST['csimpan'])) {

    // Mengambil input nama dan username.
    $tnama = trim($_POST['tnama'] ?? '');
    $tuser = trim($_POST['tuser'] ?? '');

    // Mengambil password lama dan password baru.
    $passLama = $_POST['pass_lama'] ?? '';
    $passBaru = $_POST['pass_baru'] ?? '';


    // Memeriksa nama lengkap.
    if ($tnama == '' || strlen($tnama) > 100) {
        $error[] = 'Nama wajib diisi maksimal 100 karakter.';
    }


    // Memeriksa format username.
    if (!preg_match('/^[a-z0-9_]{3,20}$/', $tuser)) {

        $error[] = 'Username harus 3-20 karakter, huruf kecil, angka, atau underscore.';

    } else {

        // Memeriksa apakah username sudah digunakan akun lain.
        $usernameDipakai = $db->sql("
            SELECT id FROM users
            WHERE user = '" . addslashes($tuser) . "'
            AND id <> '$id'
            LIMIT 1
        ");

        // Jika username sudah digunakan, tampilkan pesan kesalahan.
        if (!empty($usernameDipakai)) {
            $error[] = 'Username sudah digunakan.';
        }
    }


    // Jika password baru diisi, lakukan verifikasi password lama.
    if ($passBaru != '') {

        // Password lama wajib diisi.
        if ($passLama == '') {

            $error[] = 'Masukkan password lama terlebih dahulu.';

        // Memeriksa apakah password lama sesuai.
        } elseif (md5($passLama) !== $data['pass']) {

            $error[] = 'Password lama tidak sesuai.';
        }

        // Memeriksa panjang password baru.
        if (strlen($passBaru) < 6 || strlen($passBaru) > 100) {
            $error[] = 'Password baru harus 6-100 karakter.';
        }
    }


    // Jika semua validasi berhasil, simpan perubahan.
    if (empty($error)) {

        // Menyiapkan data nama dan username.
        $ubah = [
            'nama' => addslashes($tnama),
            'user' => addslashes($tuser)
        ];

        // Jika password baru diisi, simpan menggunakan MD5.
        if ($passBaru != '') {
            $ubah['pass'] = md5($passBaru);
        }

        // Memperbarui akun ibu berdasarkan ID sendiri.
        $ok = $db->save("users", $ubah, [
            'id' => $id,
            'role' => 'ibu'
        ]);


        // Jika penyimpanan berhasil.
        if ($ok) {

            // Memperbarui nama pada session.
            $_SESSION['nama'] = $tnama;

            // Menampilkan pesan berhasil.
            echo "<script>
                alert('Pengaturan akun berhasil diperbarui.');
                window.location.assign('./?page=akun');
            </script>";

            return;

        } else {

            // Jika penyimpanan gagal.
            $error[] = 'Gagal memperbarui akun.';
        }
    }


    // Mengembalikan isian form jika terjadi kesalahan.
    $nilaiNama = $tnama;
    $nilaiUser = $tuser;
}

?>


<!-- Judul halaman. -->
<h1 class="h4 fw-bold mb-3">Pengaturan Akun</h1>


<!-- Kotak utama pengaturan akun. -->
<div class="kartu p-4" style="max-width:600px">

    <p class="text-muted">
        Ubah informasi akun pribadi Anda.
    </p>


    <!-- Menampilkan pesan kesalahan. -->
    <?php foreach ($error as $e): ?>

        <div class="alert alert-danger py-2">
            <?= htmlspecialchars($e) ?>
        </div>

    <?php endforeach; ?>


    <!-- Form pengaturan akun. -->
    <form method="post" action="#">


        <!-- Input nama lengkap. -->
        <div class="mb-3">

            <label class="form-label">Nama Lengkap</label>

            <input
                type="text"
                name="tnama"
                class="form-control"
                maxlength="100"
                required
                value="<?= htmlspecialchars($nilaiNama) ?>"
            >

        </div>


        <!-- Input username. -->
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


        <hr>


        <!-- Bagian penggantian password. -->
        <h2 class="h6 fw-bold">Ganti Password</h2>

        <p class="small text-muted">
            Kosongkan jika tidak ingin mengganti password.
        </p>


        <!-- Input password lama. -->
        <div class="mb-3">

            <label class="form-label">Password Lama</label>

            <input
                type="text"
                name="pass_lama"
                class="form-control"
                autocomplete="current-password"
            >

        </div>


        <!-- Input password baru. -->
        <div class="mb-3">

            <label class="form-label">Password Baru</label>

            <input
                type="text"
                name="pass_baru"
                class="form-control"
                minlength="6"
                maxlength="100"
                autocomplete="new-password"
            >

        </div>


        <!-- Tombol menyimpan perubahan. -->
        <button type="submit" name="csimpan" class="btn btn-kc">
            Simpan Perubahan
        </button>

    </form>

</div>