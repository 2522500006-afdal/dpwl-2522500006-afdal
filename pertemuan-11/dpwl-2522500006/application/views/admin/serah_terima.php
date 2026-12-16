<?php
require APPPATH . 'views/templates/header.php'; require APPPATH . 'views/templates/sidebar.php';
$e=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8'); $rows=$daftarSerahTerima??[];
?>
<div class="content-wrapper">
 <section class="content-header"><h1>Serah Terima Kendaraan <small>Transaksi yang siap diserahkan kepada penyewa</small></h1></section>
 <section class="content">
 <?php if(!empty($flash)): ?><div class="alert alert-<?= $e(($flash['type']??'')==='success'?'success':'danger') ?> alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button><?= $e($flash['message']??'') ?></div><?php endif; ?>
 <div class="box box-primary"><div class="box-header with-border"><h3 class="box-title">Daftar Transaksi Menunggu Serah Terima</h3></div><div class="box-body table-responsive">
 <table class="table table-bordered table-striped"><thead><tr><th>No</th><th>Kode Sewa</th><th>Nama Penyewa</th><th>No. HP</th><th>Periode Sewa</th><th>Jumlah Kendaraan</th><th>Dokumen</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
 <?php if(!$rows): ?><tr><td colspan="9" class="text-center text-muted">Belum ada transaksi yang memenuhi syarat serah terima.</td></tr><?php else: foreach($rows as $i=>$r): ?><tr>
 <td><?= $i+1 ?></td><td><?= $e($r['kode_sewa']) ?></td><td><?= $e($r['nm_lngkp']) ?></td><td><?= $e($r['no_hp']) ?></td><td><?= $e($r['tgl_mulai']) ?> s.d. <?= $e($r['tgl_selesai']) ?></td><td><?= (int)$r['jumlah_kendaraan'] ?></td>
 <td><span class="label label-<?= !empty($r['ft_ktp'])?'success':'danger' ?>">KTP <?= !empty($r['ft_ktp'])?'Ada':'Belum' ?></span> <span class="label label-<?= !empty($r['ft_sim_a'])?'success':'danger' ?>">SIM A <?= !empty($r['ft_sim_a'])?'Ada':'Belum' ?></span></td><td><span class="label label-warning"><?= $e($r['status_sewa']) ?></span></td>
 <td><a class="btn btn-primary btn-xs" href="<?= $e(site_url('admin/serah-terima/detail/'.str_replace('/','~',$r['kode_sewa']))) ?>"><i class="fa fa-search"></i> Detail</a></td></tr><?php endforeach; endif; ?>
 </tbody></table></div></div>
 </section>
</div>
<?php require APPPATH . 'views/templates/footer.php'; ?>
