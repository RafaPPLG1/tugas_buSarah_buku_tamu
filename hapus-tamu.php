<?php
require_once 'function.php';
wajib();

$role = $_SESSION['role'] ?? '';
if (!in_array($role, ['operator', 'admin'], true)) {
    echo "<script>alert('Anda tidak memiliki akses!');location.href='buku-tamu.php';</script>";
    exit;
}

$id = $_GET['id'] ?? '';
if ($id === '') {
    echo "<script>alert('ID tamu tidak valid!');location.href='buku-tamu.php';</script>";
    exit;
}

$rows = query("SELECT gambar FROM buku_tamu WHERE id_tamu = ?", 's', [$id]);
if (empty($rows)) {
    echo "<script>alert('Data tamu tidak ditemukan!');location.href='buku-tamu.php';</script>";
    exit;
}

$foto = $rows[0]['gambar'] ?? '';
$affected = hapus_tamu($id);

if ($affected > 0) {
    if ($foto !== '') {
        $pathFoto = __DIR__ . '/assets/upload_gambar/' . basename($foto);
        if (file_exists($pathFoto)) {
            @unlink($pathFoto);
        }
    }
    echo "<script>alert('Data berhasil dihapus!');location.href='buku-tamu.php';</script>";
} else {
    echo "<script>alert('Data gagal dihapus!');location.href='buku-tamu.php';</script>";
}
exit;
