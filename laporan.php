<?php
require_once 'function.php';
wajib();

$tglAwal  = $_GET['tgl_awal'] ?? '';
$tglAkhir = $_GET['tgl_akhir'] ?? '';

if ($tglAwal !== '' && $tglAkhir !== '') {
  $data = query(
    "SELECT * FROM buku_tamu WHERE tanggal BETWEEN ? AND ? ORDER BY tanggal DESC, id_tamu DESC",
    'ss',
    [$tglAwal, $tglAkhir]
  );
} else {
  $data = query("SELECT * FROM buku_tamu ORDER BY tanggal DESC, id_tamu DESC");
}

$exportQuery = http_build_query([
  'tgl_awal'  => $tglAwal,
  'tgl_akhir' => $tglAkhir,
]);

include_once('templates/header.php');
?>

<h1 class="h3 mb-4 text-gray-800">Laporan Buku Tamu</h1>

<div class="card shadow mb-4">
  <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center">
    <h6 class="m-0 font-weight-bold text-primary">Rekap Data Tamu</h6>
    <a href="export-laporan.php<?= $exportQuery ? '?' . e($exportQuery) : '' ?>" class="btn btn-success btn-sm">
      Export Excel
    </a>
  </div>
  <div class="card-body">
    <form method="get" class="form-row align-items-end mb-4">
      <div class="col-md-4 mb-2">
        <label for="tgl_awal">Tanggal Awal</label>
        <input type="date" id="tgl_awal" name="tgl_awal" class="form-control" value="<?= e($tglAwal) ?>">
      </div>
      <div class="col-md-4 mb-2">
        <label for="tgl_akhir">Tanggal Akhir</label>
        <input type="date" id="tgl_akhir" name="tgl_akhir" class="form-control" value="<?= e($tglAkhir) ?>">
      </div>
      <div class="col-md-4 mb-2">
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="laporan.php" class="btn btn-secondary">Reset</a>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
          <tr>
            <th>No</th>
            <th>ID Tamu</th>
            <th>Tanggal</th>
            <th>Nama Tamu</th>
            <th>Alamat</th>
            <th>No. HP</th>
            <th>Bertemu</th>
            <th>Kepentingan</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($data)): ?>
            <tr>
              <td colspan="8" class="text-center text-muted">Belum ada data tamu pada rentang tanggal ini.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($data as $i => $row): ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($row['id_tamu']) ?></td>
                <td><?= e($row['tanggal']) ?></td>
                <td><?= e($row['nama_tamu']) ?></td>
                <td><?= e($row['alamat']) ?></td>
                <td><?= e($row['no_hp']) ?></td>
                <td><?= e($row['bertemu']) ?></td>
                <td><?= e($row['kepentingan']) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include_once('templates/footer.php'); ?>