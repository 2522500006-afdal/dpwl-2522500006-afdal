<?php
require APPPATH . '/views/templates/header.php';
require APPPATH . '/views/templates/sidebar.php';
$filter = $filter ?? ['tanggal_mulai' => '', 'tanggal_selesai' => ''];
$ringkasan = $ringkasan ?? [];
$errors = $errors ?? [];
$labelStatus = []; $nilaiStatus = [];
foreach (($transaksiPerStatus ?? []) as $item) {
    $labelStatus[] = (string) ($item['status_sewa'] ?? 'Tidak diketahui');
    $nilaiStatus[] = (int) ($item['jumlah'] ?? 0);
}
$warnaGrafik = ['#3c8dbc', '#00a65a', '#f39c12', '#dd4b39', '#605ca8', '#00c0ef', '#777777'];
$e = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$opsiJson = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT;
?>
<div class="content-wrapper">
 <section class="content-header"><h1>Dasbor Analitik <small>Ringkasan transaksi penyewaan kendaraan</small></h1><ol class="breadcrumb"><li><a href="<?= $e(site_url('admin')) ?>"><i class="fa fa-dashboard"></i> Admin</a></li><li class="active">Dasbor Analitik</li></ol></section>
 <section class="content">
  <div class="box box-primary"><div class="box-header with-border"><h3 class="box-title"><i class="fa fa-filter"></i> Filter Periode</h3></div>
   <form method="get" action="<?= $e(site_url('admin')) ?>"><div class="box-body"><div class="row">
    <div class="col-md-4"><div class="form-group"><label for="tanggal_mulai">Tanggal Mulai</label><input class="form-control" type="date" id="tanggal_mulai" name="tanggal_mulai" value="<?= $e($filter['tanggal_mulai']) ?>" required></div></div>
    <div class="col-md-4"><div class="form-group"><label for="tanggal_selesai">Tanggal Selesai</label><input class="form-control" type="date" id="tanggal_selesai" name="tanggal_selesai" value="<?= $e($filter['tanggal_selesai']) ?>" required></div></div>
    <div class="col-md-4"><div class="form-group"><label>&nbsp;</label><div><button class="btn btn-primary" type="submit"><i class="fa fa-search"></i> Terapkan</button> <a class="btn btn-default" href="<?= $e(site_url('admin')) ?>">Bulan Ini</a></div></div></div>
   </div></div></form>
  </div>
  <?php if ($errors): ?><div class="alert alert-danger"><strong>Dasbor belum dapat ditampilkan.</strong><ul><?php foreach ($errors as $pesan): ?><li><?= $e($pesan) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <div class="row">
   <div class="col-lg-4 col-xs-6"><div class="small-box bg-aqua"><div class="inner"><h3><?= number_format((int)($ringkasan['total_transaksi'] ?? 0),0,',','.') ?></h3><p>Total Transaksi Penyewaan</p></div><div class="icon"><i class="fa fa-exchange"></i></div></div></div>
   <div class="col-lg-4 col-xs-6"><div class="small-box bg-green"><div class="inner"><h3><?= number_format((int)($ringkasan['total_kendaraan_disewa'] ?? 0),0,',','.') ?></h3><p>Total Kendaraan Disewa</p></div><div class="icon"><i class="fa fa-car"></i></div></div></div>
   <div class="col-lg-4 col-xs-6"><div class="small-box bg-yellow"><div class="inner"><h3><?= number_format((int)($ringkasan['total_pembayaran_valid'] ?? 0),0,',','.') ?></h3><p>Pembayaran Terverifikasi</p></div><div class="icon"><i class="fa fa-check-circle"></i></div></div></div>
   <div class="col-lg-4 col-xs-6"><div class="small-box bg-blue"><div class="inner"><h3 style="font-size:24px">Rp <?= number_format((float)($ringkasan['nominal_pembayaran_valid'] ?? 0),0,',','.') ?></h3><p>Nominal Pembayaran Valid</p></div><div class="icon"><i class="fa fa-money"></i></div></div></div>
   <div class="col-lg-4 col-xs-6"><div class="small-box bg-purple"><div class="inner"><h3><?= number_format((int)($ringkasan['total_transaksi_selesai'] ?? 0),0,',','.') ?></h3><p>Total Transaksi Selesai</p></div><div class="icon"><i class="fa fa-flag-checkered"></i></div></div></div>
   <div class="col-lg-4 col-xs-6"><div class="small-box bg-maroon"><div class="inner"><h3><?= number_format((int)($ringkasan['total_denda'] ?? 0),0,',','.') ?></h3><p>Denda Tercatat</p></div><div class="icon"><i class="fa fa-exclamation-triangle"></i></div></div></div>
  </div>
  <div class="row"><div class="col-md-12"><div class="box box-info"><div class="box-header with-border"><h3 class="box-title">Transaksi Berdasarkan Status</h3></div><div class="box-body">
   <?php if (!$errors && $labelStatus): ?><div class="row" style="display:flex;flex-wrap:wrap;align-items:center"><div class="col-md-8" style="height:340px;position:relative"><canvas id="grafikStatus" style="width:100%;height:100%"></canvas></div><div class="col-md-4" style="padding:20px 15px"><h4>Keterangan Status</h4><?php foreach ($labelStatus as $i=>$label): ?><div style="display:flex;justify-content:space-between;gap:10px;padding:9px 0;border-bottom:1px solid #f4f4f4"><span><i class="fa fa-square" style="color:<?= $e($warnaGrafik[$i % count($warnaGrafik)]) ?>"></i> <?= $e($label) ?></span><strong><?= number_format($nilaiStatus[$i],0,',','.') ?></strong></div><?php endforeach; ?><div style="display:flex;justify-content:space-between;padding-top:12px"><strong>Total Transaksi</strong><strong><?= number_format(array_sum($nilaiStatus),0,',','.') ?></strong></div></div></div>
   <?php elseif (!$errors): ?><div class="text-muted text-center" style="padding:40px 0">Tidak ada data transaksi pada periode ini.</div><?php endif; ?>
  </div></div></div></div>
 </section>
</div>
<?php if (!$errors && $labelStatus): ?>
<script src="<?= $e($adminlte_url . 'plugins/chartjs/Chart.min.js') ?>"></script>
<script>
(function(){
 var labels = <?= json_encode($labelStatus, $opsiJson) ?>;
 var values = <?= json_encode($nilaiStatus, $opsiJson) ?>;
 var colors = <?= json_encode($warnaGrafik, $opsiJson) ?>;
 var canvas = document.getElementById('grafikStatus');
 if (!canvas || typeof Chart === 'undefined') {
   if (canvas) { var msg=document.createElement('p'); msg.className='text-warning'; msg.textContent='Grafik tidak dapat dimuat. Pastikan Chart.js tersedia pada AdminLTE.'; canvas.parentNode.replaceChild(msg,canvas); }
   return;
 }
 var data = labels.map(function(label,i){return {value:Number(values[i])||0,color:colors[i%colors.length],highlight:colors[i%colors.length],label:label};});
 try { new Chart(canvas.getContext('2d')).Doughnut(data,{responsive:true,maintainAspectRatio:false,segmentShowStroke:true,segmentStrokeColor:'#fff',segmentStrokeWidth:2}); }
 catch(err){ console.error(err); }
})();
</script>
<?php endif; ?>
<?php require APPPATH . '/views/templates/footer.php'; ?>
