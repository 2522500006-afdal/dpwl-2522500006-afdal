<?php
require APPPATH . 'views/templates/header.php';
require APPPATH . 'views/templates/sidebar.php';
$detail = $detail ?? [];
$daftarKendaraan = $detail['daftar_kendaraan'] ?? [];
$e = static fn($value): string => htmlspecialchars(
(string) $value,
ENT_QUOTES,
'UTF-8'
);
$rupiah = static fn($value): string => 'Rp ' . number_format(
(float) $value,
0,
',',
'.'
);
$waktuKembali = (string) ($detail['tgl_wkt_blk'] ?? '');
$waktuBayar = (string) ($detail['tgl_wkt_byr'] ?? '');
$totalDenda = (int) ($detail['telat_jam'] ?? 0)
* (int) ($detail['tarif_per_jam'] ?? 0);
?>
<style>
@media print {
.main-header,
.main-sidebar,
.main-footer,
.content-header,
.no-print {
display: none !important;
}
.content-wrapper {
margin-left: 0 !important;
min-height: 0 !important;
}
.wrapper {
min-height: 0 !important;
}
.content {
padding: 0 !important;
}
.box {
border-top: 0 !important;
box-shadow: none !important;
}
body {
background: #fff !important;
}
}
.bukti-denda {
max-width: 850px;
margin: 0 auto;
padding: 24px;
color: #222;
background: #fff;
}
.bukti-denda h2,
.bukti-denda h3 {
margin-top: 0;
}
.bukti-denda .identitas {
text-align: center;
border-bottom: 2px solid #222;
padding-bottom: 14px;
margin-bottom: 20px;
}
.bukti-denda .nilai-total {
border: 2px solid #222;
padding: 14px;
text-align: center;
margin: 20px 0;
}
.bukti-denda .nilai-total strong {
font-size: 24px;
}
.bukti-denda table {
width: 100%;
}
.bukti-denda .tanda-tangan {
margin-top: 24px;
text-align: right;
}
@page {
size: A4 portrait;
margin: 8mm;
}
@media print {
html,
body {
font-size: 9px !important;
line-height: 1.15 !important;
}
.content-wrapper,
.content,
.box,
.box-body {
margin: 0 !important;
padding: 0 !important;
border: 0 !important;
min-height: 0 !important;
box-shadow: none !important;
}
.bukti-denda {
max-width: none !important;
margin: 0 !important;
padding: 0 !important;
font-size: 9px !important;
line-height: 1.15 !important;
}
.bukti-denda .identitas {
padding-bottom: 6px !important;
margin-bottom: 8px !important;
}
.bukti-denda h2 {
font-size: 15px !important;
margin: 0 0 3px !important;
}
.bukti-denda h3 {
font-size: 11px !important;
margin: 0 0 3px !important;
}
.bukti-denda h4 {
font-size: 10px !important;
margin: 7px 0 3px !important;
}
.bukti-denda p {
margin: 3px 0 !important;
}
.bukti-denda .table {
margin-bottom: 5px !important;
font-size: 8.5px !important;
}
.bukti-denda .table>thead>tr>th,
.bukti-denda .table>tbody>tr>th,
.bukti-denda .table>tbody>tr>td {
padding: 3px 5px !important;
line-height: 1.1 !important;
}
.bukti-denda .nilai-total {
padding: 6px !important;
margin: 7px 0 !important;
}
.bukti-denda .nilai-total strong {
font-size: 14px !important;
}
.bukti-denda .tanda-tangan {
margin-top: 10px !important;
}
.bukti-denda .tanda-tangan br {
display: none;
}
.bukti-denda .tanda-tangan p {
margin: 3px 0 !important;
}
}
</style>
<div class="content-wrapper">
<section class="content">
<div class="box box-default">
<div class="box-body">
<div class="bukti-denda">
<div class="identitas">
<h2><strong>BUKTI PENCATATAN DENDA</strong></h2>
<h3>Denda Keterlambatan Pengembalian Kendaraan</h3>
<p>Dokumen pencatatan denda transaksi penyewaan kendaraan</p>
</div>
<table class="table table-bordered">
<tbody>
<tr>
<th style="width: 32%">Kode denda</th>
<td><?= $e($detail['kode_denda'] ?? '') ?></td>
</tr>
<tr>
<th>Kode pengembalian</th>
<td><?= $e($detail['kode_kembali'] ?? '') ?></td>
</tr>
<tr>
<th>Kode transaksi</th>
<td><?= $e($detail['kode_sewa'] ?? '') ?></td>
</tr>
<tr>
<th>Tanggal dan waktu pengembalian</th>
<td><?= $e($waktuKembali) ?></td>
</tr>
</tbody>
</table>
<h4><strong>Identitas Penyewa</strong></h4>
<table class="table table-bordered">
<tbody>
<tr>
<th style="width: 32%">Nama</th>
<td><?= $e($detail['nm_lngkp'] ?? '') ?></td>
</tr>
<tr>
<th>NIK</th>
<td><?= $e($detail['nik'] ?? '') ?></td>
</tr>
<tr>
<th>Nomor telepon</th>
<td><?= $e($detail['no_hp'] ?? '') ?></td>
</tr>
<tr>
<th>Alamat</th>
<td><?= nl2br($e($detail['almt_lngkp'] ?? '')) ?></td>
</tr>
</tbody>
</table>
<h4><strong>Rincian Kendaraan</strong></h4>
<table class="table table-bordered">
<thead>
<tr>
<th style="width: 6%">No.</th>
<th>Nama kendaraan</th>
<th>Nomor polisi</th>
</tr>
</thead>
<tbody>
<?php if ($daftarKendaraan === []): ?>
<tr>
<td colspan="3" class="text-center">
Data kendaraan tidak tersedia.
</td>
</tr>
<?php else: ?>
<?php foreach ($daftarKendaraan as $i => $kendaraan): ?>
<tr>
<td><?= (int) $i + 1 ?></td>
<td><?= $e($kendaraan['nm_mobil'] ?? '') ?></td>
<td><?= $e($kendaraan['no_plat'] ?? '') ?></td>
</tr>
<?php endforeach; ?>
<?php endif; ?>
</tbody>
</table>
<h4><strong>Rincian Denda</strong></h4>
<table class="table table-bordered">
<tbody>
<tr>
<th style="width: 55%">Jumlah jam keterlambatan yang ditetapkan</th>
<td>
<?= number_format(
(int) ($detail['telat_jam'] ?? 0),
0,
',',
'.'
) ?> jam
</td>
</tr>
<tr>
<th>Tarif denda per jam</th>
<td><?= $rupiah($detail['tarif_per_jam'] ?? 0) ?></td>
</tr>
</tbody>
</table>
<div class="nilai-total">
<div><strong>TOTAL DENDA</strong></div>
<strong><?= $rupiah($totalDenda) ?></strong>
</div>
<h4><strong>Informasi Pelunasan Transaksi</strong></h4>
<table class="table table-bordered">
<tbody>
<tr>
<th style="width: 32%">Kode pembayaran</th>
<td><?= $e($detail['kode_bayar'] ?? '') ?></td>
</tr>
<tr>
<th>Tanggal pembayaran</th>
<td><?= $e($waktuBayar) ?></td>
</tr>
<tr>
<th>Metode pembayaran</th>
<td><?= $e($detail['mtode_byr'] ?? '') ?></td>
</tr>
<tr>
<th>Status pembayaran</th>
<td><?= $e($detail['sttus_byr'] ?? '') ?></td>
</tr>
</tbody>
</table>
<p>
Bukti ini memuat pencatatan denda keterlambatan berdasarkan
jumlah jam dan tarif yang ditetapkan oleh admin.
</p>
<div class="tanda-tangan">
<p>Admin,</p>
<br><br><br>
<p>____________________________</p>
</div>
</div>
<div class="no-print text-center">
<button
type="button"
class="btn btn-primary"
onclick="window.print()">
<i class="fa fa-print"></i> Cetak Bukti Denda
</button>
<a href="<?= $e(site_url('admin/denda')) ?>" class="btn btn-default">
<i class="fa fa-arrow-left"></i> Kembali
</a>
</div>
</div>
</div>
</section>
</div>
<?php require APPPATH . 'views/templates/footer.php'; ?>