<?php

// Mengambil ID Bidan yang sedang login dari session.
$id = (int)$_SESSION['id'];

// Mengambil data akun Bidan berdasarkan ID dan role.
$data = $db->get("users", [
    'id' => $id,
    'role' => 'bidan'
]);

// Jika akun tidak ditemukan, hentikan proses.
if (!$data) {
    echo "<div class='alert alert-danger'>Akun tidak ditemukan.</div>";
    return;
}


// Menyiapkan nilai awal form berdasarkan database.
$nilaiNama = $data['nama'];
$nilaiUser = $data['user'];

// Menyiapkan array untuk menampung pesan kesalahan.
$error = [];


// Jika tombol Simpan ditekan.
if (isset($_POST['csimpan'])) {

    // Mengambil nama dan username dari form.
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

        // Jika username sudah digunakan, tampilkan error.
        if (!empty($usernameDipakai)) {
            $error[] = 'Username sudah digunakan.';
        }
    }


    // Jika password baru diisi, lakukan pemeriksaan password lama.
    if ($passBaru != '') {

        // Password lama wajib diisi.
        if ($passLama == '') {

            $error[] = 'Masukkan password lama untuk mengganti password.';

        // Memeriksa kesesuaian password lama dengan database.
        } elseif (md5($passLama) !== $data['pass']) {

            $error[] = 'Password lama tidak sesuai.';
        }

        // Memeriksa panjang password baru.
        if (strlen($passBaru) < 6 || strlen($passBaru) > 100) {
            $error[] = 'Password baru harus 6-100 karakter.';
        }
    }


    // Jika tidak ada kesalahan, simpan perubahan.
    if (empty($error)) {

        // Menyiapkan data nama dan username.
        $ubah = [
            'nama' => addslashes($tnama),
            'user' => addslashes($tuser)
        ];

        // Jika password baru diisi, simpan dalam bentuk MD5.
        if ($passBaru != '') {
            $ubah['pass'] = md5($passBaru);
        }

        // Memperbarui akun Bidan berdasarkan ID sendiri.
        $ok = $db->save("users", $ubah, [
            'id' => $id,
            'role' => 'bidan'
        ]);


        // Jika proses penyimpanan berhasil.
        if ($ok) {

            // Memperbarui nama pada session.
            $_SESSION['nama'] = $tnama;

            // Menampilkan pesan berhasil dan memuat ulang halaman.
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
        Ubah informasi akun Bidan yang sedang digunakan.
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