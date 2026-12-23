<?php
$routeAktif = trim((string) ($_GET['route'] ?? ''), '/');
$isDashboard = ($routeAktif === 'admin' || $routeAktif === '');
$isLaporan = str_starts_with($routeAktif, 'admin/laporan/');
?>
<aside class="main-sidebar">
<section class="sidebar">
<div class="user-panel">
  <div class="pull-left image"><img src="<?= htmlspecialchars($adminlte_url . 'dist/img/avatar.png', ENT_QUOTES, 'UTF-8') ?>" class="img-circle" alt="User Image"></div>
  <div class="pull-left info"><p>Login sebagai:<br><strong><?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?></strong></p><a href="#"><i class="fa fa-circle text-success"></i> Online</a></div>
</div>
<ul class="sidebar-menu" data-widget="tree">
<li class="header">MENU ADMIN</li>
<li class="<?= $isDashboard ? 'active' : '' ?>"><a href="<?= htmlspecialchars(site_url('admin'), ENT_QUOTES, 'UTF-8') ?>"><i class="fa fa-dashboard"></i> <span>Dasbor Analitik</span></a></li>
<li><a href="<?= htmlspecialchars(site_url('admin/madmin'), ENT_QUOTES, 'UTF-8') ?>"><i class="fa fa-users"></i> <span>Manajemen Admin</span></a></li>
<li><a href="<?= htmlspecialchars(site_url('admin/mobil'), ENT_QUOTES, 'UTF-8') ?>"><i class="fa fa-car"></i> <span>Manajemen Kendaraan</span></a></li>
<li class="<?= $menu_aktif === 'sewa_langsung' ? 'active' : '' ?>"><a href="<?= htmlspecialchars(site_url('admin/sewa-langsung'), ENT_QUOTES, 'UTF-8') ?>"><i class="fa fa-exchange"></i> <span>Sewa Langsung</span></a></li>
<li class="<?= $menu_aktif === 'verifikasi' ? 'active' : '' ?>"><a href="<?= htmlspecialchars(site_url('admin/verifikasi'), ENT_QUOTES, 'UTF-8') ?>"><i class="fa fa-check-square-o"></i> <span>Verifikasi Pembayaran</span></a></li>
<li><a href="<?= htmlspecialchars(site_url('admin/pembayaran/pelunasan'), ENT_QUOTES, 'UTF-8') ?>"><i class="fa fa-credit-card"></i> <span>Pelunasan Transaksi</span></a></li>
<li><a href="<?= htmlspecialchars(site_url('admin/serah-terima'), ENT_QUOTES, 'UTF-8') ?>"><i class="fa fa-key"></i> <span>Serah Terima</span></a></li>
<li><a href="<?= htmlspecialchars(site_url('admin/pengembalian'), ENT_QUOTES, 'UTF-8') ?>"><i class="fa fa-undo"></i> <span>Pengembalian Kendaraan</span></a></li>
<li><a href="<?= htmlspecialchars(site_url('admin/denda'), ENT_QUOTES, 'UTF-8') ?>"><i class="fa fa-money"></i> <span>Denda Keterlambatan</span></a></li>
<li class="treeview <?= $isLaporan ? 'active menu-open' : '' ?>">
 <a href="#"><i class="fa fa-file-text-o"></i> <span>Laporan</span><span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span></a>
 <ul class="treeview-menu"><li class="<?= $routeAktif === 'admin/laporan/sewa' ? 'active' : '' ?>"><a href="<?= htmlspecialchars(site_url('admin/laporan/sewa'), ENT_QUOTES, 'UTF-8') ?>"><i class="fa fa-circle-o"></i> Laporan Sewa</a></li></ul>
</li>
<li><form method="post" action="<?= htmlspecialchars(site_url('auth/logout'), ENT_QUOTES, 'UTF-8') ?>" style="margin:0"><button type="submit" style="display:block;width:100%;padding:12px 5px 12px 15px;border:0;background:transparent;color:#b8c7ce;text-align:left"><i class="fa fa-sign-out"></i> <span>Logout</span></button></form></li>
</ul>
</section>
</aside>
