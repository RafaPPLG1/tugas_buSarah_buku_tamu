<?php
require_once 'function.php';
wajib('admin');
include_once('templates/header.php');

$id = $_GET['id'] ?? '';
$rows = query("SELECT id_user, username, user_role FROM users WHERE id_user = ?", 's', [$id]);
if (!$id || empty($rows)) {
  echo "<div class='alert alert-danger'>User tidak ditemukan.</div>";
  include_once('templates/footer.php');
  exit;
}
$user = $rows[0];
$pesan = '';

if (isset($_POST['simpan'])) {
  $_POST['id_user'] = $user['id_user'];
  $ok = ubah_user($_POST) >= 0;
  $pesan = $ok ? "<div class='alert alert-success'>User berhasil diubah!</div>"
    : "<div class='alert alert-danger'>User gagal diubah!</div>";
  $user = query("SELECT id_user, username, user_role FROM users WHERE id_user = ?", 's', [$id])[0];
}
?>

<h1 class="h3 mb-4 text-gray-800">Ubah User</h1>
<?= $pesan ?>

<div class="card shadow mb-4">
  <div class="card-body">
    <form method="post">
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" class="form-control" value="<?= e($user['username']) ?>" required>
      </div>
      <div class="form-group">
        <label>Role</label>
        <select name="user_role" class="form-control" required>
          <option value="operator" <?= $user['user_role'] === 'operator' ? 'selected' : '' ?>>operator</option>
          <option value="admin" <?= $user['user_role'] === 'admin' ? 'selected' : '' ?>>admin</option>
        </select>
      </div>
      <a href="users.php" class="btn btn-secondary">Kembali</a>
      <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
    </form>
  </div>
</div>

<?php include_once('templates/footer.php'); ?>