<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'koneksi.php';

function e($s)
{
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

function query($sql, $t = '', $p = [])
{
    global $koneksi;
    $s = mysqli_prepare($koneksi, $sql);
    if (!$s) {
        die('Query prepare gagal: ' . mysqli_error($koneksi));
    }
    if ($p) mysqli_stmt_bind_param($s, $t, ...$p);
    mysqli_stmt_execute($s);
    $r = mysqli_stmt_get_result($s);
    $rows = [];
    while ($r && $row = mysqli_fetch_assoc($r)) $rows[] = $row;
    return $rows;
}

function run($sql, $t, $p)
{
    global $koneksi;
    $s = mysqli_prepare($koneksi, $sql);
    if (!$s) {
        die('Statement prepare gagal: ' . mysqli_error($koneksi));
    }
    mysqli_stmt_bind_param($s, $t, ...$p);
    mysqli_stmt_execute($s);
    return mysqli_stmt_affected_rows($s);
}

function kode($tabel, $kol, $huruf, $pad)
{
    $len = strlen($huruf) + 1;
    $rows = query(
        "SELECT MAX(CAST(SUBSTRING(`$kol`, ?) AS UNSIGNED)) AS max_num FROM `$tabel` WHERE LOWER(`$kol`) LIKE LOWER(?)",
        'is',
        [$len, $huruf . '%']
    );
    $next = (int)($rows[0]['max_num'] ?? 0) + 1;
    return $huruf . sprintf("%0{$pad}d", $next);
}

function wajib($role = null)
{
    if (!isset($_SESSION['login'])) {
        header('Location: login.php');
        exit;
    }
    if ($role && ($_SESSION['role'] ?? '') !== $role) {
        echo "<script>alert('anda tidak memiliki akses');location.href='index.php'</script>";
        exit;
    }
}

function uploadGambar()
{
    if (!isset($_FILES['gambar'])) {
        echo "<script>alert('Input file gambar tidak ditemukan!')</script>";
        return false;
    }

    $f = $_FILES['gambar'];
    $err = $f['error'];
    if ($err === UPLOAD_ERR_NO_FILE) {
        echo "<script>alert('pilih gambar terlebih dahulu!')</script>";
        return false;
    }
    if ($err !== UPLOAD_ERR_OK) {
        echo "<script>alert('Upload gagal! Kode error PHP: {$err}')</script>";
        return false;
    }

    $eks = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($eks, ['jpg', 'jpeg', 'png'], true)) {
        echo "<script>alert('File yang diunggah harus JPG, JPEG, atau PNG!')</script>";
        return false;
    }
    if ($f['size'] > 1000000) {
        echo "<script>alert('Ukuran gambar terlalu besar (maks. 1 MB)!')</script>";
        return false;
    }

    $folder = __DIR__ . '/assets/upload_gambar';
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $baru = uniqid('tamu_', true) . '.' . $eks;
    if (!move_uploaded_file($f['tmp_name'], $folder . '/' . $baru)) {
        echo "<script>alert('Gagal memindahkan file ke assets/upload_gambar!')</script>";
        return false;
    }

    return $baru;
}

function tambah_tamu($d)
{
    $g = uploadGambar();
    if (!$g) return false;

    $id = kode('buku_tamu', 'id_tamu', 'zt', 3);
    while (!empty(query("SELECT id_tamu FROM buku_tamu WHERE id_tamu = ?", 's', [$id]))) {
        $num = (int)substr($id, 2) + 1;
        $id = 'zt' . sprintf('%03d', $num);
    }

    return run(
        "INSERT INTO buku_tamu (id_tamu, tanggal, nama_tamu, alamat, no_hp, bertemu, kepentingan, gambar) VALUES (?,?,?,?,?,?,?,?)",
        'ssssssss',
        [$id, date('Y-m-d'), $d['nama_tamu'], $d['alamat'], $d['no_hp'], $d['bertemu'], $d['kepentingan'], $g]
    );
}

function ubah_tamu($d)
{
    $g = (($_FILES['gambar']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE)
        ? ($d['gambarLama'] ?? '')
        : uploadGambar();
    if (!$g) return false;
    return run(
        "UPDATE buku_tamu SET nama_tamu=?, alamat=?, no_hp=?, bertemu=?, kepentingan=?, gambar=? WHERE id_tamu=?",
        'sssssss',
        [$d['nama_tamu'], $d['alamat'], $d['no_hp'], $d['bertemu'], $d['kepentingan'], $g, $d['id_tamu']]
    );
}

function hapus_tamu($id)
{
    return run("DELETE FROM buku_tamu WHERE id_tamu=?", 's', [$id]);
}

function tambah_user($d)
{
    return run(
        "INSERT INTO users (username, password, user_role) VALUES (?,?,?)",
        'sss',
        [$d['username'], password_hash($d['password'], PASSWORD_DEFAULT), $d['user_role']]
    );
}

function ubah_user($d)
{
    return run("UPDATE users SET username=?, user_role=? WHERE id_user=?", 'sss', [$d['username'], $d['user_role'], $d['id_user']]);
}

function hapus_user($id)
{
    return run("DELETE FROM users WHERE id_user=?", 's', [$id]);
}

function ganti_password($d)
{
    if (strlen($d['password']) < 8) {
        echo "<div class='alert alert-danger'>Password harus minimal 8 karakter!</div>";
        return false;
    }
    return run("UPDATE users SET password=? WHERE id_user=?", 'ss', [password_hash($d['password'], PASSWORD_DEFAULT), $d['id_user']]);
}

function alert($ok, $pesanOk, $pesanGagal)
{
    echo $ok ? "<div class='alert alert-success'>$pesanOk</div>" : "<div class='alert alert-danger'>$pesanGagal</div>";
}
