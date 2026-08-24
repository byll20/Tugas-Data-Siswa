<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: login.php');
    exit;
}

$nama = htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Pengguna');
$role = htmlspecialchars($_SESSION['role'] ?? 'siswa');
$inisial = strtoupper(substr($_SESSION['nama_lengkap'] ?? 'U', 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app-shell">
    <header class="topbar">
        <div class="brand">
            <span class="brand-badge">🔐</span>
            Auth Sekolah
        </div>

        <div class="user-box">
            <div class="avatar"><?= htmlspecialchars($inisial); ?></div>
            <div>
                <strong><?= $nama; ?></strong><br>
                <span>@<?= htmlspecialchars($_SESSION['username'] ?? 'user'); ?></span>
            </div>
        </div>
    </header>

    <section class="hero">
        <h1>Selamat datang, <?= $nama; ?>! 👋</h1>
        <p class="subtitle">Kamu sudah berhasil login dan session sedang aktif.</p>
        <span class="role-badge">Role: <?= $role; ?></span>
    </section>

    <section class="grid">
        <a class="menu-card" href="tampil_data.php">
            <div class="menu-icon">📋</div>
            <h3>Data Siswa</h3>
            <p>Buka halaman pengelolaan data siswa.</p>
        </a>

        <a class="menu-card" href="tambah_data.php">
            <div class="menu-icon">➕</div>
            <h3>Tambah Data</h3>
            <p>Masuk ke halaman tambah data siswa.</p>
        </a>

        <a class="menu-card" href="logout.php" onclick="return confirm('Yakin ingin keluar?');">
            <div class="menu-icon">🚪</div>
            <h3>Logout</h3>
            <p>Keluar dan hapus session yang sedang aktif.</p>
        </a>
    </section>

    <div class="info-card">
        🔒 Halaman ini diproteksi. Pengguna yang belum login akan diarahkan kembali ke halaman login.
    </div>
</div>
</body>
</html>
