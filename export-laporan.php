<?php
require_once 'function.php';
wajib();
require_once 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

$ss = new Spreadsheet();
$sh = $ss->getActiveSheet();

// Judul (merge & center)
$sh->setCellValue('A1', 'LAPORAN BUKU TAMU');
$sh->mergeCells('A1:G1');
$sh->getStyle('A1')->getAlignment()
    ->setHorizontal(Alignment::HORIZONTAL_CENTER)
    ->setVertical(Alignment::VERTICAL_CENTER);
$sh->getStyle('A1')->getFont()->setBold(true)->setSize(14);

// Header kolom (baris 2, di bawah judul)
foreach (['No', 'TANGGAL', 'NAMA TAMU', 'ALAMAT', 'NO TELEPON/HP', 'BERTEMU DENGAN', 'KEPENTINGAN'] as $i => $h) {
    $sh->setCellValue(chr(65 + $i) . '2', $h);
}

if (isset($_GET['cari'], $_GET['p_awal'], $_GET['p_akhir']) && $_GET['p_awal'] !== '' && $_GET['p_akhir'] !== '') {
    $data = query("SELECT * FROM buku_tamu WHERE tanggal BETWEEN ? AND ? ORDER BY tanggal DESC", 'ss', [$_GET['p_awal'], $_GET['p_akhir']]);
} else {
    $data = query("SELECT * FROM buku_tamu ORDER BY tanggal DESC");
}

// Data mulai baris 3, berurutan
$i = 3;
$no = 1;
foreach ($data as $d) {
    foreach ([$no++, $d['tanggal'], $d['nama_tamu'], $d['alamat'], $d['no_hp'], $d['bertemu'], $d['kepentingan']] as $k => $v) {
        $sh->setCellValue(chr(65 + $k) . $i, $v);
    }
    $i++;
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="Laporan Buku Tamu.xlsx"');
(new Xlsx($ss))->save('php://output');