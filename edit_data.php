<?php
require_once 'proteksi.php';
require_once 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    header('Location: tampil_data.php');
    exit;
}

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $umur = trim($_POST['umur'] ?? '');

    if ($nama === '' || $umur === '') {
        $pesan = 'Nama dan umur wajib diisi.';
    } elseif (!ctype_digit($umur) || (int)$umur < 1 || (int)$umur > 100) {
        $pesan = 'Umur harus berupa angka 1–100.';
    } else {
        $umur_int = (int)$umur;
        $stmt = mysqli_prepare($koneksi, 'UPDATE siswa SET nama = ?, umur = ? WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'sii', $nama, $umur_int, $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header('Location: tampil_data.php?pesan=edit');
            exit;
        }

        $pesan = 'Data gagal diubah: ' . mysqli_error($koneksi);
        mysqli_stmt_close($stmt);
    }
} else {
    $stmt = mysqli_prepare($koneksi, 'SELECT nama, umur FROM siswa WHERE id = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $siswa = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$siswa) {
        header('Location: tampil_data.php');
        exit;
    }

    $nama = $siswa['nama'];
    $umur = (string)$siswa['umur'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app-shell narrow-shell">
    <div class="page-card">
        <div class="page-heading">
            <div>
                <h1>✏️ Edit Data Siswa</h1>
                <p class="subtitle compact">Ubah data siswa ID #<?= $id; ?>.</p>
            </div>
            <a class="btn btn-outline" href="tampil_data.php">← Kembali</a>
        </div>

        <?php if ($pesan !== ''): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($pesan); ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="id" value="<?= $id; ?>">

            <div class="form-group">
                <label for="nama">Nama Siswa</label>
                <input id="nama" type="text" name="nama" value="<?= htmlspecialchars($nama); ?>" required>
            </div>

            <div class="form-group">
                <label for="umur">Umur</label>
                <input id="umur" type="number" name="umur" value="<?= htmlspecialchars($umur); ?>" min="1" max="100" required>
            </div>

            <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
        </form>
    </div>
</div>
</body>
</html>
