<?php
require_once 'koneksi.php';

$pesan = '';
$tipe_pesan = 'danger';

if (isset($_POST['tombol_register'])) {
    $username = trim($_POST['username'] ?? '');
    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '' || $nama_lengkap === '') {
        $pesan = 'Semua kolom wajib diisi!';
    } else {
        $stmt = mysqli_prepare($koneksi, 'SELECT id_user FROM users WHERE username = ?');
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $pesan = 'Username sudah terdaftar, gunakan username lain!';
        } else {
            $password_aman = password_hash($password, PASSWORD_DEFAULT);

            $insert = mysqli_prepare($koneksi, 'INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)');
            mysqli_stmt_bind_param($insert, 'sss', $username, $password_aman, $nama_lengkap);

            if (mysqli_stmt_execute($insert)) {
                $tipe_pesan = 'success';
                $pesan = 'Registrasi berhasil! Silakan login.';
            } else {
                $pesan = 'Gagal mendaftar: ' . mysqli_error($koneksi);
            }
            mysqli_stmt_close($insert);
        }

        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-page">
    <main class="auth-card">
        <div class="brand">
            <span class="brand-badge">🔐</span>
            Auth Sekolah
        </div>

        <h2>Buat akun baru</h2>
        <p class="subtitle">Isi data di bawah untuk membuat akun pengguna.</p>

        <?php if ($pesan !== ''): ?>
            <div class="alert alert-<?= $tipe_pesan; ?>"><?= $pesan; ?></div>
        <?php endif; ?>

        <form action="" method="POST" autocomplete="off">
            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap</label>
                <input id="nama_lengkap" type="text" name="nama_lengkap" placeholder="Contoh: Nabil Rachman" required>
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" placeholder="Masukkan username" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" placeholder="Masukkan password" required>
            </div>

            <button class="btn btn-primary" type="submit" name="tombol_register">Daftar Akun</button>
        </form>

        <div class="auth-footer">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </div>
    </main>
</div>
</body>
</html>
