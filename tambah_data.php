<?php
require_once 'proteksi.php';
require_once 'koneksi.php';

$pesan = '';
$nama = '';
$umur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $umur = trim($_POST['umur'] ?? '');

    if ($nama === '' || $umur === '') {
        $pesan = 'Nama dan umur wajib diisi.';
    } elseif (!ctype_digit($umur) || (int)$umur < 1 || (int)$umur > 100) {
        $pesan = 'Umur harus berupa angka 1–100.';
    } else {
        $umur_int = (int)$umur;
        $stmt = mysqli_prepare($koneksi, 'INSERT INTO siswa (nama, umur) VALUES (?, ?)');
        mysqli_stmt_bind_param($stmt, 'si', $nama, $umur_int);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header('Location: tampil_data.php?pesan=tambah');
            exit;
        }

        $pesan = 'Data gagal disimpan: ' . mysqli_error($koneksi);
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app-shell narrow-shell">
    <div class="page-card">
        <div class="page-heading">
            <div>
                <h1>➕ Tambah Data Siswa</h1>
                <p class="subtitle compact">Masukkan data siswa baru.</p>
            </div>
            <a class="btn btn-outline" href="tampil_data.php">← Kembali</a>
        </div>

        <?php if ($pesan !== ''): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($pesan); ?></div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <div class="form-group">
                <label for="nama">Nama Siswa</label>
                <input id="nama" type="text" name="nama" value="<?= htmlspecialchars($nama); ?>" placeholder="Contoh: Nabil Rachman" required>
            </div>

            <div class="form-group">
                <label for="umur">Umur</label>
                <input id="umur" type="number" name="umur" value="<?= htmlspecialchars($umur); ?>" min="1" max="100" placeholder="Contoh: 17" required>
            </div>

            <button class="btn btn-primary" type="submit">Simpan Data</button>
        </form>
    </div>
</div>
</body>
</html>
