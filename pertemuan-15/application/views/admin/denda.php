<?php
require APPPATH . 'views/templates/header.php';
require APPPATH . 'views/templates/sidebar.php';
$daftarDenda = $daftarDenda ?? [];
$daftarDendaTercatat = $daftarDendaTercatat ?? [];
$flash = $flash ?? null;
$e = static fn($value): string => htmlspecialchars(
(string) $value,
ENT_QUOTES,
'UTF-8'
);
$formatDurasi = static function ($detik): string {
$detik = max(0, (int) $detik);
$jam = intdiv($detik, 3600);
$menit = intdiv($detik % 3600, 60);
$sisaDetik = $detik % 60;
return $jam . ' jam ' . $menit . ' menit ' . $sisaDetik . ' detik';
};
?>
<div class="content-wrapper">
<section class="content-header">
<h1>
Denda Keterlambatan
<small>Pengelolaan denda pengembalian kendaraan</small>
</h1>
<ol class="breadcrumb">
<li><a href="<?= $e(site_url('admin')) ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
<li class="active">Denda Keterlambatan</li>
</ol>
</section>
<section class="content">
<?php if (is_array($flash) && !empty($flash['message'])): ?>
<?php $jenisFlash = ($flash['type'] ?? '') === 'success' ? 'success' : (($flash['type'] ?? '') ===
'info' ? 'info' : 'danger'); ?>
<div class="alert alert-<?= $e($jenisFlash) ?> alert-dismissible">
<button type="button" class="close" data-dismiss="alert">&times;</button>
<?= $e($flash['message']) ?>
</div>
<?php endif; ?>
<div class="box box-warning">
<div class="box-header with-border">
<h3 class="box-title">Daftar Pengembalian Terlambat</h3>
</div>
<div class="box-body">
<div class="alert alert-info">
Pengembalian berstatus <strong>terlambat</strong>, pelunasan berstatus
<strong>valid</strong>, transaksi berstatus <strong>lunas</strong>,
dan belum memiliki catatan denda. Selisih waktu hanya informasi;
admin menentukan jumlah jam dan tarif denda.
</div>
<div class="table-responsive">
<table class="table table-bordered table-striped">
<thead>
<tr>
<th>No.</th>
<th>Kode Transaksi</th>
<th>Nama Penyewa</th>
<th>Waktu Seharusnya</th>
<th>Waktu Aktual</th>
<th>Selisih Waktu</th>
<th>Kode Pelunasan</th>
<th>Jumlah Kendaraan</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
<?php if (!$daftarDenda): ?>
<tr>
<td colspan="9" class="text-center">Tidak ada pengembalian terlambat yang siap diproses

sebagai denda.</td>
</tr>
<?php else: ?>
<?php foreach ($daftarDenda as $i => $item): ?>
<?php
$kodeKembali = (string) ($item['kode_kembali'] ?? '');
$urlDetail = site_url('admin/denda/detail/' . str_replace('/', '~', $kodeKembali));
$waktuSeharusnya = trim((string) ($item['tgl_selesai'] ?? '') . ' ' . (string)

($item['wkt_ambil'] ?? ''));
?>
<tr>
<td><?= (int) $i + 1 ?></td>
<td><?= $e($item['kode_sewa'] ?? '') ?></td>
<td><?= $e($item['nm_lngkp'] ?? '') ?><br><small><?= $e($item['user_plg'] ?? '')

?></small></td>

<td><?= $e($waktuSeharusnya) ?></td>
<td><?= $e($item['tgl_wkt_blk'] ?? '') ?></td>
<td><?= $e($formatDurasi($item['keterlambatan_detik'] ?? 0)) ?></td>
<td><?= $e($item['kode_bayar'] ?? '') ?></td>
<td><?= (int) ($item['jumlah_kendaraan'] ?? 0) ?> kendaraan</td>

<td><a class="btn btn-primary btn-xs" href="<?= $e($urlDetail) ?>"><i class="fa fa-
search"></i> Detail / Proses</a></td>

</tr>
<?php endforeach; ?>
<?php endif; ?>
</tbody>
</table>
</div>
</div>
</div>
<div class="box box-success">
<div class="box-header with-border">
<h3 class="box-title">Daftar Pengembalian Terlambat Sudah Didenda</h3>
</div>
<div class="box-body">
<div class="alert alert-success">
Denda pada daftar ini sudah tercatat. Status transaksi telah diproses
menjadi <strong>selesai</strong> dan kendaraan dikembalikan ke status
<strong>tersedia</strong> melalui proses pencatatan denda.
</div>
<div class="table-responsive">
<table class="table table-bordered table-striped">
<thead>
<tr>
<th>No.</th>
<th>Kode Denda</th>
<th>Kode Transaksi</th>
<th>Nama Penyewa</th>
<th>Kode Pengembalian</th>
<th>Jumlah Jam</th>
<th>Tarif per Jam</th>
<th>Total Denda</th>
<th>Status Sewa</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
<?php if (!$daftarDendaTercatat): ?>
<tr>
<td colspan="10" class="text-center">Belum ada denda yang dicatat.</td>
</tr>
<?php else: ?>
<?php foreach ($daftarDendaTercatat as $i => $item): ?>
<?php $urlCetak = site_url('admin/denda/cetak/' . str_replace('/', '~', (string)

($item['kode_denda'] ?? ''))); ?>

<tr>
<td><?= (int) $i + 1 ?></td>
<td><?= $e($item['kode_denda'] ?? '') ?></td>
<td><?= $e($item['kode_sewa'] ?? '') ?></td>
<td><?= $e($item['nm_lngkp'] ?? '') ?><br><small><?= $e($item['user_plg'] ?? '')

?></small></td>

<td><?= $e($item['kode_kembali'] ?? '') ?></td>
<td><?= (int) ($item['telat_jam'] ?? 0) ?></td>
<td>Rp<?= number_format((int) ($item['tarif_per_jam'] ?? 0), 0, ',', '.') ?></td>
<td><strong>Rp<?= number_format((int) ($item['total_denda'] ?? 0), 0, ',', '.')

?></strong></td>

<td><span class="label label-success"><?= $e($item['status_sewa'] ?? '')

?></span></td>

<td><a class="btn btn-default btn-xs" target="_blank" rel="noopener" href="<?=

$e($urlCetak) ?>"><i class="fa fa-print"></i> Cetak Bukti Denda</a></td>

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