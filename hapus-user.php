<?php
require_once 'function.php';
wajib('admin');

$id = $_GET['id'] ?? '';
if ($id === '') {
    echo "<script>alert('ID user tidak valid!');location.href='users.php';</script>";
    exit;
}

if ((string)$id === (string)($_SESSION['id_user'] ?? '')) {
    echo "<script>alert('Tidak bisa menghapus akun sendiri yang sedang login!');location.href='users.php';</script>";
    exit;
}

$ok = hapus_user($id) > 0;
$msg = $ok ? 'User berhasil dihapus!' : 'User gagal dihapus!';
echo "<script>alert('$msg');location.href='users.php';</script>";
exit;
