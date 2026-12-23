<?php
require APPPATH . 'views/templates/header.php';
require APPPATH . 'views/templates/sidebar.php';
$detail = $detail ?? [];
$daftarKendaraan = $daftarKendaraan ?? [];
$flash = $flash ?? null;
$e = static fn($value): string => htmlspecialchars(
(string) $value,
ENT_QUOTES,
'UTF-8'
);
$kodeSewa = (string) ($detail['kode_sewa'] ?? '');
$statusSewa = (string) ($detail['status_sewa'] ?? '');
$kodeBayar = (string) ($detail['kode_bayar'] ?? '');
$urlProses = site_url(
'admin/pengembalian/proses/'
. str_replace('/', '~', $kodeSewa)
);
?>
<div class="content-wrapper">
<section class="content-header">
<h1>
Detail Pengembalian Kendaraan
<small>Informasi transaksi dan pencatatan kondisi pengembalian</small>
</h1>
<ol class="breadcrumb">
<li>
<a href="<?= $e(site_url('admin')) ?>">
<i class="fa fa-dashboard"></i> Dashboard
</a>
</li>
<li>
<a href="<?= $e(site_url('admin/pengembalian')) ?>">
Pengembalian Kendaraan
</a>
</li>
<li class="active">Detail</li>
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
<h3 class="box-title">Informasi Transaksi dan Penyewa</h3>
</div>
<div class="box-body">
<dl class="dl-horizontal">
<dt>Kode transaksi</dt>
<dd><?= $e($kodeSewa) ?></dd>
<dt>Nama penyewa</dt>
<dd><?= $e($detail['nm_lngkp'] ?? '') ?></dd>
<dt>Username</dt>
<dd><?= $e($detail['user_plg'] ?? '') ?></dd>
<dt>NIK</dt>
<dd><?= $e($detail['nik'] ?? '') ?></dd>
<dt>Nomor HP</dt>
<dd><?= $e($detail['no_hp'] ?? '') ?></dd>
<dt>Alamat</dt>
<dd><?= nl2br($e($detail['almt_lngkp'] ?? '')) ?></dd>
<dt>Periode sewa</dt>
<dd>
<?= $e($detail['tgl_mulai'] ?? '') ?>
s.d.
<?= $e($detail['tgl_selesai'] ?? '') ?>
</dd>
<dt>Tanggal pengambilan</dt>
<dd><?= $e($detail['tgl_mulai'] ?? '') ?></dd>
<dt>Waktu pengambilan</dt>
<dd><?= $e($detail['wkt_ambil'] ?? '') ?></dd>
<dt>Status transaksi</dt>
<dd>
<span class="label label-<?= $statusSewa === 'lunas'

? 'success'
: 'default' ?>">

<?= $e($statusSewa) ?>
</span>
</dd>
</dl>
</div>
</div>
<div class="box">
<div class="box-header with-border">
<h3 class="box-title">Informasi Pembayaran Pelunasan</h3>
</div>
<div class="box-body">
<dl class="dl-horizontal">
<dt>Kode pembayaran</dt>
<dd><?= $e($kodeBayar) ?></dd>
<dt>Tanggal pembayaran</dt>
<dd><?= $e($detail['tgl_wkt_byr'] ?? '-') ?></dd>
<dt>Nominal pelunasan</dt>
<dd>
Rp <?= number_format(
(float) ($detail['nominal_pelunasan'] ?? 0),
0,
',',
'.'
) ?>
</dd>
<dt>Metode pembayaran</dt>
<dd><?= $e($detail['mtode_byr'] ?? '-') ?></dd>
<dt>Status pembayaran</dt>
<dd>
<span class="label label-success">
<?= $e($detail['sttus_byr'] ?? '-') ?>
</span>
</dd>
</dl>
<div class="alert alert-info">
Pembayaran pelunasan telah berstatus valid.
Kode pembayaran ini akan menjadi referensi pencatatan
pengembalian kendaraan.
</div>
</div>
</div>
<div class="box">
<div class="box-header with-border">
<h3 class="box-title">Daftar Kendaraan yang Dikembalikan</h3>
</div>
<div class="box-body table-responsive">
<table class="table table-bordered table-striped">
<thead>
<tr>
<th>No.</th>
<th>No. Polisi</th>
<th>Nama Kendaraan</th>
<th>Tarif Snapshot / Hari</th>
<th>Lama Sewa</th>
<th>Status Kendaraan</th>
</tr>
</thead>
<tbody>
<?php if (!$daftarKendaraan): ?>
<tr>
<td colspan="6" class="text-center">
Data kendaraan tidak ditemukan.
</td>
</tr>
<?php else: ?>
<?php foreach ($daftarKendaraan as $i => $kendaraan): ?>
<tr>
<td><?= (int) $i + 1 ?></td>
<td><?= $e($kendaraan['no_plat'] ?? '') ?></td>
<td><?= $e($kendaraan['nm_mobil'] ?? '') ?></td>
<td>
Rp <?= number_format(
(float) ($kendaraan['hrg_sewa'] ?? 0),
0,
',',
'.'
) ?>
</td>
<td>
<?= (int) ($kendaraan['n_hari'] ?? 0) ?>
hari
</td>
<td><?= $e($kendaraan['status_unit'] ?? '') ?></td>
</tr>
<?php endforeach; ?>
<?php endif; ?>
</tbody>
</table>
<div class="alert alert-info">
Pencatatan pengembalian dilakukan untuk seluruh kendaraan
dalam satu transaksi. Jika salah satu kendaraan dinyatakan
rusak, seluruh kendaraan dalam transaksi sementara berstatus
tidak tersedia. Admin dapat menyesuaikan status kendaraan
yang tidak bermasalah melalui Manajemen Kendaraan.
</div>
</div>
</div>
<div class="box box-primary">
<div class="box-header with-border">
<h3 class="box-title">Pencatatan Pengembalian Kendaraan</h3>
</div>
<div class="box-body">
<?php if ($statusSewa !== 'lunas'): ?>
<div class="alert alert-warning">
Transaksi tidak berstatus lunas.
Pencatatan pengembalian hanya dapat dilakukan untuk transaksi
yang pembayaran DP dan pelunasannya telah valid.
</div>
<?php elseif (!$kodeBayar || !$daftarKendaraan): ?>
<div class="alert alert-warning">
Data pembayaran pelunasan atau kendaraan tidak tersedia.
Pengembalian belum dapat diproses.
</div>
<?php else: ?>
<div class="alert alert-warning">
Pastikan seluruh kendaraan telah diterima secara fisik.
Periksa kondisi kendaraan sebelum menentukan status
pengembalian dan mengisi keterangan.
<ul>
<li>
<strong>Normal:</strong> status transaksi menjadi
<strong>selesai</strong> dan kendaraan menjadi
<strong>tersedia</strong>.
</li>
<li>
<strong>Terlambat:</strong> status transaksi tetap
<strong>lunas</strong> sampai denda diterbitkan dan dibayar
pada P13; kendaraan menjadi <strong>tersedia</strong>.
</li>
<li>
<strong>Rusak:</strong> status transaksi menjadi
<strong>selesai</strong> dan seluruh kendaraan dalam
transaksi menjadi <strong>tidak tersedia</strong>.
</li>
</ul>
</div>
<form
method="post"
action="<?= $e($urlProses) ?>"
id="form-pengembalian">
<input
type="hidden"
name="kode_bayar"
value="<?= $e($kodeBayar) ?>">
<div class="form-group">
<label for="stts_blk">Kondisi Pengembalian</label>
<select
name="stts_blk"
id="stts_blk"
class="form-control"
required>
<option value="">-- Pilih kondisi pengembalian --</option>
<option value="normal">Normal</option>
<option value="terlambat">Terlambat</option>
<option value="rusak">Rusak</option>
</select>
<p class="help-block">
Pilih kondisi berdasarkan pemeriksaan aktual
saat kendaraan dikembalikan.
</p>
</div>
<div class="form-group">
<label for="ket_blk">Keterangan Kondisi Pengembalian</label>
<textarea
name="ket_blk"
id="ket_blk"
class="form-control"
rows="4"
maxlength="255"
required
placeholder="Tuliskan kondisi kendaraan dan catatan terkait penyewa..."></textarea>
<p class="help-block">
Wajib diisi, maksimal 255 karakter.
Catat kondisi kendaraan dan hal penting terkait
pengembalian atau perilaku penyewa.
</p>
</div>
<div class="alert alert-danger">
Pastikan status dan keterangan sesuai kondisi aktual.
Proses pengembalian tidak dapat diulang setelah berhasil
dicatat.
</div>
<button
type="submit"
class="btn btn-success"
onclick="return confirm('Apakah Anda yakin akan mencatat pengembalian seluruh kendaraan pada

transaksi ini? Setelah berhasil dicatat, pengembalian tidak dapat diproses ulang.')">

<i class="fa fa-check"></i>
Proses Pengembalian
</button>
</form>
<?php endif; ?>
</div>
</div>
<a
href="<?= $e(site_url('admin/pengembalian')) ?>"
class="btn btn-default">
<i class="fa fa-arrow-left"></i>
Kembali ke daftar pengembalian
</a>
</section>
</div>
<?php require APPPATH . 'views/templates/footer.php'; ?>