<?php
require_once 'proteksi.php';
require_once 'koneksi.php';

$data_siswa = mysqli_query($koneksi, 'SELECT id, nama, umur FROM siswa ORDER BY id DESC');
if (!$data_siswa) {
    die('Gagal membaca data siswa: ' . mysqli_error($koneksi));
}

$pesan = $_GET['pesan'] ?? '';
$notifikasi = [
    'tambah' => '✅ Data siswa berhasil ditambahkan.',
    'edit'   => '✅ Data siswa berhasil diubah.',
    'hapus'  => '🗑️ Data siswa berhasil dihapus.'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app-shell">
    <div class="page-card">
        <div class="page-heading">
            <div>
                <h1>📋 Data Siswa</h1>
                <p class="subtitle compact">Kelola data siswa: tambah, edit, dan hapus.</p>
            </div>
            <div class="page-actions">
                <a class="btn btn-outline" href="dashboard.php">← Dashboard</a>
                <a class="btn btn-primary btn-auto" href="tambah_data.php">+ Tambah Siswa</a>
            </div>
        </div>

        <?php if (isset($notifikasi[$pesan])): ?>
            <div class="alert alert-success"><?= $notifikasi[$pesan]; ?></div>
        <?php endif; ?>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Siswa</th>
                        <th>Umur</th>
                        <th class="aksi-col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (mysqli_num_rows($data_siswa) > 0): ?>
                    <?php while ($siswa = mysqli_fetch_assoc($data_siswa)): ?>
                        <tr>
                            <td>#<?= (int)$siswa['id']; ?></td>
                            <td><strong><?= htmlspecialchars($siswa['nama']); ?></strong></td>
                            <td><?= (int)$siswa['umur']; ?> tahun</td>
                            <td>
                                <div class="row-actions">
                                    <a class="btn-small btn-edit" href="edit_data.php?id=<?= (int)$siswa['id']; ?>">✏️ Edit</a>

                                    <form action="hapus_data.php" method="POST" onsubmit="return confirm('Yakin mau menghapus data <?= htmlspecialchars(addslashes($siswa['nama'])); ?>?');">
                                        <input type="hidden" name="id" value="<?= (int)$siswa['id']; ?>">
                                        <button class="btn-small btn-delete" type="submit">🗑️ Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="empty-state">
                            Belum ada data siswa. Klik <strong>+ Tambah Siswa</strong> untuk mulai.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
