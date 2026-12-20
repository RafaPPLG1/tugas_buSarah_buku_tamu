<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once 'function.php';
wajib();
include_once('templates/header.php');

$role = $_SESSION['role'] ?? '';
$bisaKelola = in_array($role, ['operator', 'admin'], true);

$kodeTamu = kode('buku_tamu', 'id_tamu', 'zt', 3);
$hasilSimpan = null;

if (isset($_POST['simpan'])) {
  if (!$bisaKelola) {
    $hasilSimpan = false;
  } else {
    $hasilSimpan = tambah_tamu($_POST) > 0;
  }
}

$daftarTamu = query("SELECT * FROM buku_tamu ORDER BY tanggal DESC, id_tamu DESC");
?>
<h1 class="h3 mb-4 text-gray-800">Buku Tamu</h1>

<?php if ($hasilSimpan !== null): ?>
  <?php alert($hasilSimpan, 'Data berhasil disimpan!', 'Data gagal disimpan! Pastikan foto berformat JPG/PNG (maks. 1 MB) dan folder assets/upload_gambar/ sudah ada.'); ?>
<?php endif; ?>

<div class="card shadow mb-4">
  <div class="card-header py-3 d-flex justify-content-between align-items-center">
    <?php if ($bisaKelola): ?>
      <button type="button" class="btn btn-primary btn-icon-split" data-toggle="modal" data-target="#tambahModal">
        <span class="icon text-white-50"><i class="fas fa-plus"></i></span>
        <span class="text">Data Tamu</span>
      </button>
    <?php else: ?>
      <span class="text-muted small">Mode lihat saja</span>
    <?php endif; ?>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered" id="dataTable" width="100%">
        <thead>
          <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Foto</th>
            <th>Nama Tamu</th>
            <th>Alamat</th>
            <th>No. Telp/HP</th>
            <th>Bertemu Dengan</th>
            <th>Kepentingan</th>
            <?php if ($bisaKelola): ?>
              <th>Aksi</th>
            <?php endif; ?>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; ?>
          <?php foreach ($daftarTamu as $t): ?>
            <?php
            $foto = $t['gambar'] ?? '';
            $pathFoto = 'assets/upload_gambar/' . basename($foto);
            $adaFoto = $foto !== '' && file_exists(__DIR__ . '/' . $pathFoto);
            ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= e($t['tanggal']) ?></td>
              <td>
                <?php if ($adaFoto): ?>
                  <img src="<?= e($pathFoto) ?>" alt="Foto <?= e($t['nama_tamu']) ?>" style="width:56px;height:56px;object-fit:cover;border-radius:4px;">
                <?php else: ?>
                  <span class="text-muted small">-</span>
                <?php endif; ?>
              </td>
              <td><?= e($t['nama_tamu']) ?></td>
              <td><?= e($t['alamat']) ?></td>
              <td><?= e($t['no_hp']) ?></td>
              <td><?= e($t['bertemu']) ?></td>
              <td><?= e($t['kepentingan']) ?></td>
              <?php if ($bisaKelola): ?>
                <td class="text-nowrap">
                  <a class="btn btn-sm btn-success" href="edit-tamu.php?id=<?= urlencode($t['id_tamu']) ?>">Ubah</a>
                  <a onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')" class="btn btn-sm btn-danger" href="hapus-tamu.php?id=<?= urlencode($t['id_tamu']) ?>">Hapus</a>
                </td>
              <?php endif; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php if ($bisaKelola): ?>
  <div class="modal fade" id="tambahModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Data Tamu</h5>
          <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        </div>
        <form method="post" enctype="multipart/form-data">
          <div class="modal-body">
            <input type="hidden" name="id_tamu" value="<?= e($kodeTamu) ?>">
            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Nama Tamu</label>
              <div class="col-sm-9"><input type="text" class="form-control" name="nama_tamu" required></div>
            </div>
            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Alamat</label>
              <div class="col-sm-9"><textarea class="form-control" name="alamat" required></textarea></div>
            </div>
            <div class="form-group row">
              <label class="col-sm-3 col-form-label">No. Telepon</label>
              <div class="col-sm-9"><input type="text" class="form-control" name="no_hp" maxlength="13"></div>
            </div>
            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Bertemu dg.</label>
              <div class="col-sm-9"><input type="text" class="form-control" name="bertemu" required></div>
            </div>
            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Kepentingan</label>
              <div class="col-sm-9"><input type="text" class="form-control" name="kepentingan" required></div>
            </div>
            <div class="form-group row">
              <label class="col-sm-3 col-form-label">Unggah Foto</label>
              <div class="col-sm-9"><input type="file" class="form-control-file" name="gambar" accept=".jpg,.jpeg,.png" required></div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Keluar</button>
            <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
<?php endif; ?>

<?php include_once('templates/footer.php'); ?>