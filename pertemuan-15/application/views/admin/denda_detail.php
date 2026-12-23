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
$kodeKembali = (string) ($detail['kode_kembali'] ?? '');
$kodeSewa = (string) ($detail['kode_sewa'] ?? '');
$kodeBayar = (string) ($detail['kode_bayar'] ?? '');
$waktuTerjadwal = trim(
(string) ($detail['tgl_selesai'] ?? '') . ' ' .
(string) ($detail['wkt_ambil'] ?? '')
);
$waktuAktual = (string) ($detail['tgl_wkt_blk'] ?? '');
$keterlambatanDetik = (int) ($detail['keterlambatan_detik'] ?? 0);
$detikAbsolut = abs($keterlambatanDetik);
$jam = intdiv($detikAbsolut, 3600);
$menit = intdiv($detikAbsolut % 3600, 60);
$detik = $detikAbsolut % 60;
$durasiTerlambat = sprintf(
'%d jam %d menit %d detik',
$jam,
$menit,
$detik
);
if ($keterlambatanDetik < 0) {
$durasiTerlambat = 'Lebih awal ' . $durasiTerlambat;
}
$rekomendasiJam = $keterlambatanDetik > 0
? (int) ceil($keterlambatanDetik / 3600)
: 0;
$tarifDefault = 50000;
$urlProses = site_url(
'admin/denda/proses/' . str_replace('/', '~', $kodeKembali)
);
?>
<div class="content-wrapper">
<section class="content-header">
<h1>
Detail Denda Keterlambatan
<small>Informasi transaksi dan pencatatan denda</small>
</h1>
<ol class="breadcrumb">
<li>
<a href="<?= $e(site_url('admin')) ?>">
<i class="fa fa-dashboard"></i> Dashboard
</a>
</li>
<li>
<a href="<?= $e(site_url('admin/denda')) ?>">
Denda Keterlambatan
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
<button type="button" class="close" data-dismiss="alert">&times;</button>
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
<dt>Waktu pengambilan</dt>
<dd><?= $e($detail['wkt_ambil'] ?? '') ?></dd>
<dt>Status transaksi</dt>
<dd>
<span class="label label-success">
<?= $e($detail['status_sewa'] ?? '') ?>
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
</div>
</div>
<div class="box">
<div class="box-header with-border">
<h3 class="box-title">Informasi Pengembalian Kendaraan</h3>
</div>
<div class="box-body">
<dl class="dl-horizontal">
<dt>Kode pengembalian</dt>
<dd><?= $e($kodeKembali) ?></dd>
<dt>Waktu pengembalian terjadwal</dt>
<dd><?= $e($waktuTerjadwal) ?></dd>
<dt>Waktu pengembalian aktual</dt>
<dd><?= $e($waktuAktual) ?></dd>
<dt>Status pengembalian</dt>
<dd>
<span class="label label-warning">
<?= $e($detail['stts_blk'] ?? '') ?>
</span>
</dd>
<dt>Keterangan</dt>
<dd><?= nl2br($e($detail['ket_blk'] ?? '-')) ?></dd>
<dt>Durasi keterlambatan</dt>
<dd>
<strong class="text-danger"><?= $e($durasiTerlambat) ?></strong>
</dd>
</dl>
</div>
</div>
<div class="box">
<div class="box-header with-border">
<h3 class="box-title">Daftar Kendaraan dalam Transaksi</h3>
</div>
<div class="box-body table-responsive">
<table class="table table-bordered table-striped">
<thead>
<tr>
<th>No.</th>
<th>No. Polisi</th>
<th>Nama Kendaraan</th>
<th>Tarif Sewa / Hari</th>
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
<td><?= (int) ($kendaraan['n_hari'] ?? 0) ?> hari</td>
<td><?= $e($kendaraan['status_unit'] ?? '') ?></td>
</tr>
<?php endforeach; ?>
<?php endif; ?>
</tbody>
</table>
</div>
</div>
<div class="box box-primary">
<div class="box-header with-border">
<h3 class="box-title">Pencatatan Denda Keterlambatan</h3>
</div>
<div class="box-body">
<div class="alert alert-warning">
<strong>Perhatian:</strong>
Sistem memberikan rekomendasi jumlah jam berdasarkan durasi
keterlambatan. Admin bertanggung jawab menentukan jumlah jam
dan tarif akhir sebelum denda disimpan.
<ul>
<li>Jumlah jam dapat disesuaikan oleh admin.</li>
<li>Tarif awal yang disarankan adalah Rp50.000 per jam.</li>
<li>Jumlah jam atau tarif dapat diisi 0 jika denda tidak dikenakan.</li>
<li>Total denda dihitung dari jumlah jam dikalikan tarif per jam.</li>
</ul>
</div>
<form method="post" action="<?= $e($urlProses) ?>" id="form-denda">
<div class="form-group">
<label for="telat_jam">
Jumlah Jam Keterlambatan yang Dikenakan
</label>
<input
type="number"
name="telat_jam"
id="telat_jam"
class="form-control"
min="0"
max="127"
step="1"
value="<?= $rekomendasiJam ?>"
required>
<p class="help-block">
Rekomendasi sistem:
<strong><?= $rekomendasiJam ?> jam</strong>,
berdasarkan pembulatan ke atas dari durasi keterlambatan.
Admin dapat mengubah nilai ini.
</p>
</div>
<div class="form-group">
<label for="tarif_per_jam">Tarif Denda per Jam (Rupiah)</label>
<input
type="number"
name="tarif_per_jam"
id="tarif_per_jam"
class="form-control"
min="0"
max="8388607"
step="1"
value="<?= $tarifDefault ?>"
required>
<p class="help-block">
Tarif awal Rp50.000 per jam. Nilai akhir ditentukan admin.
</p>
</div>
<div class="well">
<h4><strong>Estimasi Total Denda</strong></h4>
<h3 class="text-danger" id="total-denda">
Rp <?= number_format(
$rekomendasiJam * $tarifDefault,
0,
',',
'.'
) ?>
</h3>
<small>Jumlah jam × tarif denda per jam.</small>
</div>
<div class="alert alert-danger">
Pastikan jumlah jam dan tarif denda telah sesuai dengan
keputusan admin. Setelah berhasil disimpan, pencatatan denda
untuk pengembalian ini tidak dapat dilakukan kembali.
</div>
<button
type="submit"
class="btn btn-primary"
onclick="return confirm('Apakah Anda yakin akan menyimpan denda dengan jumlah jam dan tarif

tersebut?')">

<i class="fa fa-save"></i> Simpan Denda
</button>
</form>
</div>
</div>
<a href="<?= $e(site_url('admin/denda')) ?>" class="btn btn-default">
<i class="fa fa-arrow-left"></i> Kembali ke daftar denda
</a>
</section>
</div>
<script>
(function() {
const inputJam = document.getElementById('telat_jam');
const inputTarif = document.getElementById('tarif_per_jam');
const totalDenda = document.getElementById('total-denda');
function hitungTotalDenda() {
const jam = Number(inputJam.value) || 0;
const tarif = Number(inputTarif.value) || 0;
const total = jam * tarif;
totalDenda.textContent = 'Rp ' + new Intl.NumberFormat('id-ID', {
maximumFractionDigits: 0
}).format(total);
}
inputJam.addEventListener('input', hitungTotalDenda);
inputTarif.addEventListener('input', hitungTotalDenda);
})();
</script>
<?php require APPPATH . 'views/templates/footer.php'; ?>