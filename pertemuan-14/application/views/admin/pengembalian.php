<?php
require APPPATH . 'views/templates/header.php';
require APPPATH . 'views/templates/sidebar.php';
$daftarPengembalian = $daftarPengembalian ?? [];
$flash = $flash ?? null;
$e = static fn($value): string => htmlspecialchars(
(string) $value,
ENT_QUOTES,
'UTF-8'
);
?>
<div class="content-wrapper">
<section class="content-header">
<h1>
Pengembalian Kendaraan
<small>Daftar transaksi yang siap dikembalikan</small>
</h1>
<ol class="breadcrumb">
<li>
<a href="<?= $e(site_url('admin')) ?>">
<i class="fa fa-dashboard"></i> Dashboard
</a>
</li>
<li class="active">Pengembalian Kendaraan</li>
</ol>
</section>
<section class="content">
<?php if (is_array($flash) && !empty($flash['message'])): ?>
<?php
$jenisFlash = ($flash['type'] ?? '') === 'success'
? 'success'
: (($flash['type'] ?? '') === 'info' ? 'info' : 'danger');
?>
<div class="alert alert-<?= $e($jenisFlash) ?> alert-dismissible">
<button type="button" class="close" data-dismiss="alert">
&times;
</button>
<?= $e($flash['message']) ?>
</div>
<?php endif; ?>
<div class="box">
<div class="box-header with-border">
<h3 class="box-title">Daftar Transaksi Siap Dikembalikan</h3>
</div>
<div class="box-body">
<div class="alert alert-info">
Daftar ini hanya menampilkan transaksi berstatus
<strong>lunas</strong> yang telah memiliki pembayaran DP dan
pelunasan berstatus <strong>valid</strong>, serta belum tercatat
pengembaliannya.
Pengembalian kendaraan dicatat berdasarkan kondisi aktual saat kendaraan diterima oleh admin.
</div>
<div class="table-responsive">
<table class="table table-bordered table-striped">
<thead>
<tr>
<th>No.</th>
<th>Kode Transaksi</th>
<th>Nama Penyewa</th>
<th>Nomor HP</th>
<th>Periode Sewa</th>
<th>Kode Pelunasan</th>
<th>Nominal Pelunasan</th>
<th>Jumlah Kendaraan</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
<?php if (!$daftarPengembalian): ?>
<tr>
<td colspan="9" class="text-center">
Tidak ada transaksi yang siap diproses
pengembaliannya.
</td>
</tr>
<?php else: ?>
<?php foreach ($daftarPengembalian as $i => $item): ?>
<?php
$urlDetail = site_url(
'admin/pengembalian/detail/'
. str_replace(
'/',
'~',
(string) ($item['kode_sewa'] ?? '')
)
);
?>
<tr>
<td><?= (int) $i + 1 ?></td>
<td>
<?= $e($item['kode_sewa'] ?? '') ?>
</td>
<td>
<?= $e($item['nm_lngkp'] ?? '') ?>
<br>
<small>
<?= $e($item['user_plg'] ?? '') ?>
</small>
</td>
<td>
<?= $e($item['no_hp'] ?? '') ?>
</td>
<td>
<?= $e($item['tgl_mulai'] ?? '') ?>
<br>
s.d.
<?= $e($item['tgl_selesai'] ?? '') ?>
</td>
<td>
<?= $e($item['kode_bayar'] ?? '') ?>
<br>
<small>
<?= $e($item['tgl_wkt_byr'] ?? '') ?>
</small>
</td>
<td>
Rp <?= number_format(
(float) ($item['nominal_pelunasan'] ?? 0),
0,
',',
'.'
) ?>
</td>
<td>
<?= (int) ($item['jumlah_kendaraan'] ?? 0) ?>
kendaraan
</td>
<td>
<a
class="btn btn-primary btn-xs"
href="<?= $e($urlDetail) ?>">
<i class="fa fa-search"></i>
Detail / Proses
</a>
</td>
</tr>
<?php endforeach; ?>
<?php endif; ?>
</tbody>
</table>
</div>
</div>
</div>
</section>
</div>
<?php require APPPATH . 'views/templates/footer.php'; ?>