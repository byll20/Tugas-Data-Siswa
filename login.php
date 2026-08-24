<?php
session_start();
require_once 'koneksi.php';

if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$logout_berhasil = isset($_GET['pesan']) && $_GET['pesan'] === 'logout_berhasil';

if (isset($_POST['tombol_login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($koneksi, 'SELECT id_user, username, password, nama_lengkap, role FROM users WHERE username = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row['password'])) {
            session_regenerate_id(true);

            $_SESSION['login'] = true;
            $_SESSION['id_user'] = $row['id_user'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            $_SESSION['role'] = $row['role'];

            header('Location: dashboard.php');
            exit;
        }

        $error = 'Password yang Anda masukkan salah!';
    } else {
        $error = 'Username tidak ditemukan!';
    }

    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-page">
    <main class="auth-card">
        <div class="brand">
            <span class="brand-badge">🔐</span>
            Auth Sekolah
        </div>

        <h2>Selamat datang 👋</h2>
        <p class="subtitle">Masuk menggunakan akun yang sudah terdaftar.</p>

        <?php if ($logout_berhasil): ?>
            <div class="alert alert-success">Anda telah berhasil keluar dari sistem.</div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" placeholder="Masukkan username" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" placeholder="Masukkan password" required>
            </div>

            <button class="btn btn-primary" type="submit" name="tombol_login">Masuk</button>
        </form>

        <div class="auth-footer">
            Belum punya akun? <a href="register.php">Daftar di sini</a>
        </div>
    </main>
</div>
</body>
</html>
