<?php
require APPPATH . '/views/templates/header.php';
require APPPATH . '/views/templates/sidebar.php';
$filter = $filter ?? ['tanggal_mulai'=>'','tanggal_selesai'=>''];
$errors = $errors ?? [];
$laporan = $laporan ?? [];
$totalPembayaranSewa = (float)($total_pembayaran_sewa ?? 0);
$totalDenda = (float)($total_denda ?? 0);
$jumlahTransaksi = (int)($jumlah_transaksi ?? count($laporan));
$e = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$fmtTanggal = static function($v) {
    if (!$v) return '';
    $d = DateTime::createFromFormat('Y-m-d', (string)$v);
    return $d ? $d->format('d-m-Y') : (string)$v;
};
?>
<style>
.laporan-cetak { background:#fff; padding:25px; }
.laporan-cetak .judul { text-align:center; margin:0 0 8px; font-size:24px; font-weight:bold; }
.laporan-cetak .subjudul { text-align:center; margin-bottom:22px; color:#555; }
.laporan-cetak .periode { margin:12px 0 18px; font-weight:bold; }
.laporan-cetak .ringkasan { display:flex; gap:15px; margin-bottom:18px; }
.laporan-cetak .ringkasan-item { flex:1; border:1px solid #aaa; padding:12px; min-width:0; }
.laporan-cetak .ringkasan-item small { display:block; margin-bottom:5px; }
.laporan-cetak .ringkasan-item strong { font-size:17px; }
.laporan-cetak table { width:100%; border-collapse:collapse; font-size:12px; }
.laporan-cetak th,.laporan-cetak td { border:1px solid #777; padding:7px 5px; vertical-align:top; }
.laporan-cetak th { background:#eee; text-align:center; }
.tombol-cetak { text-align:center; margin:20px 0; }
@media print {
 @page { size:landscape; margin:12mm; }
 body { background:#fff !important; -webkit-print-color-adjust:exact; print-color-adjust:exact; }
 .main-header,.main-sidebar,.main-footer,.control-sidebar,.content-header,.tombol-cetak { display:none !important; }
 .content-wrapper { margin:0 !important; min-height:0 !important; background:#fff !important; }
 .laporan-cetak { padding:0 !important; }
 .laporan-cetak table { font-size:10px; }
 .laporan-cetak th { background:#eee !important; }
}
@media screen and (max-width:767px) { .laporan-cetak .ringkasan { display:block; } .laporan-cetak .ringkasan-item { margin-bottom:8px; } }
</style>
<div class="content-wrapper">
 <section class="content-header"><h1>Cetak Laporan Sewa</h1></section>
 <section class="content">
  <div class="box box-default">
   <div class="box-body laporan-cetak">
    <h2 class="judul">LAPORAN SEWA KENDARAAN</h2>
    <div class="subjudul">Rekapitulasi transaksi penyewaan kendaraan</div>
    <div class="periode">Periode: <?= $e($fmtTanggal($filter['tanggal_mulai'])) ?> s.d. <?= $e($fmtTanggal($filter['tanggal_selesai'])) ?></div>
    <?php if ($errors): ?><div class="alert alert-danger"><?php foreach($errors as $pesan): ?><div><?= $e($pesan) ?></div><?php endforeach; ?></div><?php else: ?>
    <div class="ringkasan">
     <div class="ringkasan-item"><small>Total Pembayaran Sewa (Valid)</small><strong>Rp <?= number_format($totalPembayaranSewa,0,',','.') ?></strong></div>
     <div class="ringkasan-item"><small>Total Denda</small><strong>Rp <?= number_format($totalDenda,0,',','.') ?></strong></div>
     <div class="ringkasan-item"><small>Jumlah Transaksi</small><strong><?= number_format($jumlahTransaksi,0,',','.') ?> transaksi</strong></div>
    </div>
    <table>
     <thead><tr><th>No.</th><th>Kode Sewa</th><th>Penyewa</th><th>Tanggal Mulai</th><th>Tanggal Selesai</th><th>Waktu Ambil</th><th>Jumlah Kendaraan</th><th>Status</th><th>Pembayaran Valid</th><th>Total Denda</th></tr></thead>
     <tbody>
      <?php if (!$laporan): ?><tr><td colspan="10" style="text-align:center">Tidak terdapat transaksi sewa pada periode yang dipilih.</td></tr>
      <?php else: foreach($laporan as $i=>$baris): ?><tr>
       <td><?= $i+1 ?></td><td><?= $e($baris['kode_sewa'] ?? '') ?></td>
       <td><?= $e($baris['nm_lngkp'] ?? '') ?><br><?= $e($baris['user_plg'] ?? '') ?></td>
       <td><?= $e($baris['tgl_mulai'] ?? '') ?></td><td><?= $e($baris['tgl_selesai'] ?? '') ?></td><td><?= $e($baris['wkt_ambil'] ?? '') ?></td>
       <td style="text-align:center"><?= (int)($baris['jumlah_kendaraan'] ?? 0) ?></td><td><?= $e($baris['status_sewa'] ?? '') ?></td>
       <td style="text-align:right">Rp <?= number_format((float)($baris['total_pembayaran_valid'] ?? 0),0,',','.') ?></td>
       <td style="text-align:right">Rp <?= number_format((float)($baris['total_denda'] ?? 0),0,',','.') ?></td>
      </tr><?php endforeach; endif; ?>
     </tbody>
    </table>
    <?php endif; ?>
   </div>
   <div class="box-footer tombol-cetak">
    <button type="button" class="btn btn-primary" onclick="window.print()"><i class="fa fa-print"></i> Cetak / Simpan sebagai PDF</button>
    <a class="btn btn-default" href="<?= $e(site_url('admin/laporan/sewa') . '?' . http_build_query($filter)) ?>"><i class="fa fa-arrow-left"></i> Kembali ke Laporan</a>
   </div>
  </div>
 </section>
</div>
<?php require APPPATH . '/views/templates/footer.php'; ?>
