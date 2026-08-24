<?php
require_once 'proteksi.php';
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: tampil_data.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    header('Location: tampil_data.php');
    exit;
}

$stmt = mysqli_prepare($koneksi, 'DELETE FROM siswa WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header('Location: tampil_data.php?pesan=hapus');
exit;
