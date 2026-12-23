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
$urlCetak = site_url('admin/laporan/sewa/cetak') . '?' . http_build_query($filter);
?>
<div class="content-wrapper">
 <section class="content-header">
  <h1>Laporan Sewa <small>Rekapitulasi transaksi penyewaan kendaraan</small></h1>
  <ol class="breadcrumb"><li><a href="<?= $e(site_url('admin')) ?>"><i class="fa fa-dashboard"></i> Admin</a></li><li>Laporan</li><li class="active">Laporan Sewa</li></ol>
 </section>
 <section class="content">
  <div class="box box-primary">
   <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-filter"></i> Filter Periode Laporan Sewa</h3></div>
   <form method="get" action="<?= $e(site_url('admin/laporan/sewa')) ?>">
    <div class="box-body"><div class="row">
     <div class="col-md-4"><div class="form-group"><label for="tanggal_mulai">Tanggal Mulai</label><input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" value="<?= $e($filter['tanggal_mulai']) ?>" required></div></div>
     <div class="col-md-4"><div class="form-group"><label for="tanggal_selesai">Tanggal Selesai</label><input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" value="<?= $e($filter['tanggal_selesai']) ?>" required></div></div>
     <div class="col-md-4"><div class="form-group"><label>&nbsp;</label><div>
      <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Terapkan Filter</button>
      <a href="<?= $e(site_url('admin/laporan/sewa')) ?>" class="btn btn-default">Periode Bulan Ini</a>
      <a href="<?= $e($urlCetak) ?>" target="_blank" class="btn btn-success"><i class="fa fa-print"></i> Cetak Laporan</a>
     </div></div></div>
    </div></div>
   </form>
  </div>

  <?php if ($errors): ?><div class="alert alert-danger"><strong>Laporan belum dapat ditampilkan.</strong><ul><?php foreach($errors as $pesan): ?><li><?= $e($pesan) ?></li><?php endforeach; ?></ul></div><?php endif; ?>

  <div class="row">
   <div class="col-md-4 col-sm-6 col-xs-12"><div class="info-box bg-green"><span class="info-box-icon"><i class="fa fa-money"></i></span><div class="info-box-content"><span class="info-box-text">Total Pembayaran Sewa</span><span class="info-box-number">Rp <?= number_format($totalPembayaranSewa,0,',','.') ?></span><span class="progress-description">Akumulasi pembayaran berstatus valid</span></div></div></div>
   <div class="col-md-4 col-sm-6 col-xs-12"><div class="info-box bg-yellow"><span class="info-box-icon"><i class="fa fa-exclamation-triangle"></i></span><div class="info-box-content"><span class="info-box-text">Total Denda</span><span class="info-box-number">Rp <?= number_format($totalDenda,0,',','.') ?></span><span class="progress-description">Akumulasi denda seluruh transaksi</span></div></div></div>
   <div class="col-md-4 col-sm-6 col-xs-12"><div class="info-box bg-aqua"><span class="info-box-icon"><i class="fa fa-file-text-o"></i></span><div class="info-box-content"><span class="info-box-text">Jumlah Transaksi</span><span class="info-box-number"><?= number_format($jumlahTransaksi,0,',','.') ?> transaksi</span><span class="progress-description">Transaksi pada periode terpilih</span></div></div></div>
  </div>

  <div class="box box-default">
   <div class="box-header with-border"><h3 class="box-title">Data Laporan Sewa</h3><div class="box-tools pull-right"><span class="label label-primary"><?= number_format($jumlahTransaksi,0,',','.') ?> transaksi</span></div></div>
   <div class="box-body table-responsive">
    <?php if (!$errors && !$laporan): ?><div class="alert alert-info">Tidak terdapat transaksi sewa pada periode yang dipilih.</div><?php elseif ($laporan): ?>
    <table class="table table-bordered table-striped table-hover js-data-table" style="width:100%">
     <thead><tr><th>No.</th><th>Kode Sewa</th><th>Penyewa</th><th>Tanggal Mulai</th><th>Tanggal Selesai</th><th>Waktu Ambil</th><th>Jumlah Kendaraan</th><th>Status</th><th>Pembayaran Valid</th><th>Total Denda</th></tr></thead>
     <tbody><?php foreach($laporan as $i=>$baris): ?><tr>
      <td><?= $i+1 ?></td><td><?= $e($baris['kode_sewa'] ?? '') ?></td>
      <td><?= $e($baris['nm_lngkp'] ?? '') ?><br><small><?= $e($baris['user_plg'] ?? '') ?></small></td>
      <td><?= $e($baris['tgl_mulai'] ?? '') ?></td><td><?= $e($baris['tgl_selesai'] ?? '') ?></td><td><?= $e($baris['wkt_ambil'] ?? '') ?></td>
      <td class="text-center"><?= number_format((int)($baris['jumlah_kendaraan'] ?? 0),0,',','.') ?></td><td><?= $e($baris['status_sewa'] ?? '') ?></td>
      <td>Rp <?= number_format((float)($baris['total_pembayaran_valid'] ?? 0),0,',','.') ?></td><td>Rp <?= number_format((float)($baris['total_denda'] ?? 0),0,',','.') ?></td>
     </tr><?php endforeach; ?></tbody>
    </table>
    <?php endif; ?>
   </div>
  </div>
 </section>
</div>
<?php require APPPATH . '/views/templates/footer.php'; ?>
