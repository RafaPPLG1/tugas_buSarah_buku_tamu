<?php
require_once 'function.php';
wajib('admin');
include_once('templates/header.php');

$pesan = '';
if (isset($_POST['simpan'])) {
  $ok = tambah_user($_POST) > 0;
  $pesan = $ok ? "<div class='alert alert-success'>User berhasil ditambahkan!</div>"
    : "<div class='alert alert-danger'>User gagal ditambahkan!</div>";
}
if (isset($_POST['ganti_password'])) {
  $ok = ganti_password($_POST) >= 0;
  if ($ok) $pesan = "<div class='alert alert-success'>Password berhasil diperbarui!</div>";
}

$users = query("SELECT id_user, username, user_role FROM users ORDER BY id_user DESC");
?>

<h1 class="h3 mb-4 text-gray-800">Manajemen Users</h1>
<?= $pesan ?>

<div class="card shadow mb-4">
  <div class="card-header py-3 d-flex justify-content-between align-items-center">
    <h6 class="m-0 font-weight-bold text-primary">Data Users</h6>
    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambahUser">
      + Tambah User
    </button>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
          <tr>
            <th>No</th>
            <th>Username</th>
            <th>Role</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $i => $u): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><?= e($u['username']) ?></td>
              <td><?= e($u['user_role']) ?></td>
              <td>
                <button type="button" class="btn btn-warning btn-sm btn-pwd"
                  data-id="<?= e($u['id_user']) ?>"
                  data-username="<?= e($u['username']) ?>"
                  data-toggle="modal" data-target="#modalPassword">
                  Ganti Password
                </button>
                <a href="edit-user.php?id=<?= urlencode($u['id_user']) ?>" class="btn btn-success btn-sm">Ubah</a>
                <a href="hapus-user.php?id=<?= urlencode($u['id_user']) ?>" class="btn btn-danger btn-sm"
                  onclick="return confirm('Yakin ingin menghapus user ini?')">Hapus</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Tambah User -->
<div class="modal fade" id="modalTambahUser" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form method="post" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Tambah User</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Username</label>
          <input type="text" name="username" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Password (min. 8 karakter)</label>
          <input type="password" name="password" class="form-control" minlength="8" required>
        </div>
        <div class="form-group">
          <label>Role</label>
          <select name="user_role" class="form-control" required>
            <option value="operator">operator</option>
            <option value="admin">admin</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Ganti Password -->
<div class="modal fade" id="modalPassword" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form method="post" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Ganti Password: <span id="pwdUsername"></span></h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id_user" id="pwdIdUser">
        <div class="form-group">
          <label>Password Baru (min. 8 karakter)</label>
          <input type="password" name="password" class="form-control" minlength="8" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <button type="submit" name="ganti_password" class="btn btn-warning">Update Password</button>
      </div>
    </form>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-pwd').forEach(function(btn) {
      btn.addEventListener('click', function() {
        document.getElementById('pwdIdUser').value = this.dataset.id;
        document.getElementById('pwdUsername').textContent = this.dataset.username;
      });
    });
  });
</script>

<?php include_once('templates/footer.php'); ?>