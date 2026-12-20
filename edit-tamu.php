<?php
require_once 'function.php';
wajib();
include_once('templates/header.php');

$role = $_SESSION['role'] ?? '';
$bisaKelola = in_array($role, ['operator', 'admin'], true);

if (!$bisaKelola) {
  echo "<div class='alert alert-danger'>Anda tidak memiliki akses untuk mengubah data tamu.</div>";
  include_once('templates/footer.php');
  exit;
}

$id = $_GET['id'] ?? '';
if ($id === '') {
  echo "<div class='alert alert-danger'>ID tamu tidak ditemukan.</div>";
  include_once('templates/footer.php');
  exit;
}

$rows = query("SELECT * FROM buku_tamu WHERE id_tamu = ?", 's', [$id]);
if (empty($rows)) {
  echo "<div class='alert alert-danger'>Data tamu tidak ditemukan.</div>";
  include_once('templates/footer.php');
  exit;
}

$tamu = $rows[0];
$hasilUbah = null;

if (isset($_POST['simpan'])) {
  $_POST['id_tamu'] = $tamu['id_tamu'];
  $hasilUbah = ubah_tamu($_POST) >= 0;

  if ($hasilUbah) {
    $rows = query("SELECT * FROM buku_tamu WHERE id_tamu = ?", 's', [$id]);
    if (!empty($rows)) {
      $tamu = $rows[0];
    }
  }
}

$fotoSaatIni = $tamu['gambar'] ?? '';
$pathFoto = 'assets/upload_gambar/' . basename($fotoSaatIni);
$adaFoto = $fotoSaatIni !== '' && file_exists(__DIR__ . '/' . $pathFoto);
?>

<h1 class="h3 mb-4 text-gray-800">Ubah Data Tamu</h1>

<?php if ($hasilUbah !== null): ?>
  <?php alert($hasilUbah, 'Data tamu berhasil diubah!', 'Data tamu gagal diubah! Periksa format/ukuran foto.'); ?>
<?php endif; ?>

<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">Form Ubah Tamu (<?= e($tamu['id_tamu']) ?>)</h6>
  </div>
  <div class="card-body">
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="id_tamu" value="<?= e($tamu['id_tamu']) ?>">
      <input type="hidden" name="gambarLama" value="<?= e($fotoSaatIni) ?>">

      <div class="form-group row">
        <label class="col-sm-3 col-form-label">Nama Tamu</label>
        <div class="col-sm-8">
          <input type="text" class="form-control" name="nama_tamu" value="<?= e($tamu['nama_tamu']) ?>" required>
        </div>
      </div>

      <div class="form-group row">
        <label class="col-sm-3 col-form-label">Alamat</label>
        <div class="col-sm-8">
          <textarea class="form-control" name="alamat" required><?= e($tamu['alamat']) ?></textarea>
        </div>
      </div>

      <div class="form-group row">
        <label class="col-sm-3 col-form-label">No. Telepon</label>
        <div class="col-sm-8">
          <input type="text" class="form-control" name="no_hp" maxlength="13" value="<?= e($tamu['no_hp']) ?>">
        </div>
      </div>

      <div class="form-group row">
        <label class="col-sm-3 col-form-label">Bertemu dg.</label>
        <div class="col-sm-8">
          <input type="text" class="form-control" name="bertemu" value="<?= e($tamu['bertemu']) ?>" required>
        </div>
      </div>

      <div class="form-group row">
        <label class="col-sm-3 col-form-label">Kepentingan</label>
        <div class="col-sm-8">
          <input type="text" class="form-control" name="kepentingan" value="<?= e($tamu['kepentingan']) ?>" required>
        </div>
      </div>

      <div class="form-group row">
        <label class="col-sm-3 col-form-label">Foto Saat Ini</label>
        <div class="col-sm-8">
          <?php if ($adaFoto): ?>
            <img src="<?= e($pathFoto) ?>" alt="Foto <?= e($tamu['nama_tamu']) ?>" style="width:90px;height:90px;object-fit:cover;border-radius:6px;">
          <?php else: ?>
            <span class="text-muted small">Tidak ada foto</span>
          <?php endif; ?>
        </div>
      </div>

      <div class="form-group row">
        <label class="col-sm-3 col-form-label">Ganti Foto (Opsional)</label>
        <div class="col-sm-8">
          <input type="file" class="form-control-file" name="gambar" accept=".jpg,.jpeg,.png">
          <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
        </div>
      </div>

      <div class="form-group row">
        <div class="col-sm-8 offset-sm-3">
          <a href="buku-tamu.php" class="btn btn-secondary">Kembali</a>
          <button type="submit" name="simpan" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php include_once('templates/footer.php'); ?>