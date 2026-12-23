<?php
$e = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$rp = static fn($v): string => 'Rp ' . number_format((float) $v, 0, ',', '.');
$labels = [
'keranjang' => 'Keranjang',
'diajukan' => 'Diajukan',
'disetujui' => 'Disetujui',
'aktif' => 'Aktif',
'lunas' => 'Lunas',
'selesai' => 'Selesai',
'ditolak' => 'Ditolak',
'batal' => 'Batal'
];
$colors = [
'keranjang' => 'secondary',
'diajukan' => 'warning',
'disetujui' => 'info',
'aktif' => 'primary',
'lunas' => 'success',
'selesai' => 'success',
'ditolak' => 'danger',
'batal' => 'dark'
];
require __DIR__ . '/../katalog/header.php';
require __DIR__ . '/../katalog/navbar.php';
?>
<section class="bg-success py-5">
<div class="container text-center">
<h1 class="h2 text-white mt-3">Riwayat Transaksi</h1>
<p class="text-white mb-0">
Informasi transaksi, pembayaran, pengembalian, dan denda.
</p>
</div>
</section>
<section class="container py-5">
<?php if (empty($riwayat)): ?>
<div class="alert alert-info">
Belum terdapat transaksi pada akun Anda.
</div>
<?php else: ?>
<h2 class="h4 mb-4">
Daftar Transaksi (<?= count($riwayat) ?>)
</h2>
<?php foreach ($riwayat as $i => $trx): ?>
<?php
$status = (string) ($trx['status_sewa'] ?? '');
$id = 'detail-transaksi-' . $i;
?>
<article class="card shadow-sm mb-4">
<div class="card-header bg-light d-flex flex-wrap justify-content-between align-items-center">
<div>
<strong><?= $e($trx['kode_sewa'] ?? '') ?></strong>
<div class="small text-muted">
<?= $e($trx['tgl_mulai'] ?? '') ?>
sampai
<?= $e($trx['tgl_selesai'] ?? '') ?>
| Pengambilan
<?= $e($trx['wkt_ambil'] ?? '') ?>
</div>
</div>
<span class="badge bg-<?= $e($colors[$status] ?? 'secondary') ?>">
<?= $e($labels[$status] ?? $status) ?>
</span>
</div>
<div class="card-body">
<h3 class="h6">Kendaraan</h3>
<?php if (empty($trx['kendaraan'])): ?>
<p class="small text-muted">
Belum ada rincian kendaraan.
</p>
<?php else: ?>
<div class="table-responsive">
<table class="table table-sm table-bordered align-middle">
<thead class="table-light">
<tr>
<th>Nama kendaraan</th>
<th>Nomor polisi</th>
<th class="text-end">Harga/hari</th>
<th>Hari</th>
<th class="text-end">Subtotal</th>
</tr>
</thead>
<tbody>
<?php foreach ($trx['kendaraan'] as $m): ?>
<tr>
<td><?= $e($m['nm_mobil'] ?? '') ?></td>
<td><?= $e($m['no_plat'] ?? '') ?></td>
<td class="text-end">
<?= $rp($m['hrg_sewa'] ?? 0) ?>
</td>
<td><?= (int) ($m['n_hari'] ?? 0) ?></td>
<td class="text-end">
<?= $rp(
(int) ($m['hrg_sewa'] ?? 0) *
(int) ($m['n_hari'] ?? 0)
) ?>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php endif; ?>
<button
class="btn btn-outline-success btn-sm"
type="button"
data-bs-toggle="collapse"
data-bs-target="#<?= $e($id) ?>"
aria-expanded="false"
aria-controls="<?= $e($id) ?>">
Lihat pembayaran dan proses transaksi
</button>
<div class="collapse mt-4" id="<?= $e($id) ?>">
<h3 class="h6">Riwayat Pembayaran</h3>
<?php if (empty($trx['pembayaran'])): ?>
<p class="small text-muted">
Belum ada pembayaran.
</p>
<?php else: ?>
<div class="table-responsive">
<table class="table table-sm table-bordered">
<thead class="table-light">
<tr>
<th>Kode</th>
<th>Jenis</th>
<th>Tanggal</th>
<th>Metode</th>
<th class="text-end">Nominal</th>
<th>Status</th>
</tr>
</thead>
<tbody>
<?php foreach ($trx['pembayaran'] as $b): ?>
<tr>
<td><?= $e($b['kode_bayar'] ?? '') ?></td>
<td>
<?= $e(strtoupper((string) ($b['jns_byr'] ?? '-'))) ?>
</td>
<td><?= $e($b['tgl_wkt_byr'] ?? '') ?></td>
<td>
<?= $e(ucfirst((string) ($b['mtode_byr'] ?? '-'))) ?>
</td>
<td class="text-end">
<?= $rp($b['nominal'] ?? 0) ?>
</td>
<td>
<?= $e(ucfirst((string) ($b['sttus_byr'] ?? '-'))) ?>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php endif; ?>
<h3 class="h6 mt-3">Pengembalian Kendaraan</h3>
<?php if (empty($trx['pengembalian'])): ?>
<p class="small text-muted">
Belum terdapat data pengembalian.
</p>
<?php else: ?>
<div class="table-responsive">
<table class="table table-sm table-bordered">
<thead class="table-light">
<tr>
<th>Kode</th>
<th>Tanggal/waktu</th>
<th>Status</th>
</tr>
</thead>
<tbody>
<?php foreach ($trx['pengembalian'] as $k): ?>
<tr>
<td><?= $e($k['kode_kembali'] ?? '') ?></td>
<td><?= $e($k['tgl_wkt_blk'] ?? '') ?></td>
<td><?= $e($k['stts_blk'] ?? '') ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php endif; ?>
<h3 class="h6 mt-3">Denda Keterlambatan</h3>
<?php if (empty($trx['denda'])): ?>
<p class="small text-muted">
Tidak ada pencatatan denda.
</p>
<?php else: ?>
<div class="table-responsive">
<table class="table table-sm table-bordered">
<thead class="table-light">
<tr>
<th>Kode denda</th>
<th>Jam</th>
<th class="text-end">Tarif/jam</th>
<th class="text-end">Total</th>
</tr>
</thead>
<tbody>
<?php foreach ($trx['denda'] as $d): ?>
<tr>
<td><?= $e($d['kode_denda'] ?? '') ?></td>
<td><?= (int) ($d['telat_jam'] ?? 0) ?></td>
<td class="text-end">
<?= $rp($d['tarif_per_jam'] ?? 0) ?>
</td>
<td class="text-end">
<?= $rp($d['total_denda'] ?? 0) ?>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php endif; ?>
</div>
</div>
</article>
<?php endforeach; ?>
<?php endif; ?>
</section>
<?php require __DIR__ . '/../katalog/footer.php'; ?>