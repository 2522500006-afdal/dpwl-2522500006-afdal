<?php
// Nama Berkas - application\config\routes.php
$route = [];
// Route P2/P3 - dipertahankan, penyesuaian terhadap penulisan nama Controller.
// $route['default_controller'] = 'Home'; // dimatikan pada P6 karena penulisan index.php dihilangkan pada URL aplikasi
$route['default_controller'] = 'Katalog_controller'; // karena penulisan index.php dihilangkan padaURL aplikasi
$route['info/(:any)'] = 'Home/info/$1';
$route['login'] = 'Auth/login';
$route['auth/login'] = 'Auth/login';
$route['auth/logout'] = 'Auth/logout';
$route['admin'] = 'Admin/index';
// Route P4: semua proses CRUD admin dipindahkan di URL admin/madmin.
$route['admin/madmin'] = 'Madmin_controller/index';
$route['admin/madmin/tambah'] = 'Madmin_controller/tambah';
$route['admin/madmin/ubah/(:any)'] = 'Madmin_controller/ubah/$1';
$route['admin/madmin/hapus/(:any)'] = 'Madmin_controller/hapus/$1';
// Route P5
// dari href(menu), diproses ke Mobil_controller dengan mengerjakan method index() yang memanggil
// admin\mobil_view
$route['admin/mobil'] = 'Mobil_controller/index';
$route['admin/mobil/tambah'] = 'Mobil_controller/tambah';
$route['admin/mobil/ubah/(:any)'] = 'Mobil_controller/ubah/$1';
$route['admin/mobil/hapus/(:any)'] = 'Mobil_controller/hapus/$1';
// Route P6
$route['katalog'] = 'Katalog_controller/index';
$route['katalog/detail/(:any)'] = 'Katalog_controller/detail/$1';
$route['auth/register'] = 'Auth/register';
$route['auth/login-penyewa'] = 'Auth/loginPenyewa';
$route['auth/logout-penyewa'] = 'Auth/logoutPenyewa';
$route['penyewa/profil'] = 'Penyewa_controller/profil';
// Route P7 - Transaksi, Keranjang, dan Checkout
$route['transaksi/tambah'] = 'Transaksi_controller/tambah';
$route['transaksi/keranjang'] = 'Transaksi_controller/keranjang';
$route['transaksi/perbarui-periode'] = 'Transaksi_controller/perbaruiPeriode';
$route['transaksi/hapus'] = 'Transaksi_controller/hapus';
$route['transaksi/hapus/(:any)'] = 'Transaksi_controller/hapus/$1';
$route['transaksi/checkout'] = 'Transaksi_controller/checkout';


// Transaksi Sewa Langsung 
$route['admin/sewa-langsung'] = 'Sewalangsung_controller/index';
$route['admin/sewa-langsung/tambah'] = 'Sewalangsung_controller/tambah';
$route['admin/sewa-langsung/detail/(:any)'] = 'Sewalangsung_controller/detail/$1';
$route['admin/sewa-langsung/batalkan/(:any)'] = 'Sewalangsung_controller/batalkan/$1';

// Pembayaran DP - sisi penyewa
$route['pembayaran'] = 'Pembayaran_controller/index';
$route['pembayaran/detail/(:any)'] = 'Pembayaran_controller/detail/$1';
$route['pembayaran/upload/(:any)'] = 'Pembayaran_controller/upload/$1';
$route['pembayaran/bukti/(:any)'] = 'Pembayaran_controller/bukti/$1';

// Master verifikasi pembayaran - sisi admin
$route['admin/verifikasi'] = 'Verifikasi_controller/index';
$route['admin/verifikasi/detail/(:any)'] = 'Verifikasi_controller/detail/$1';
$route['admin/verifikasi/bukti/(:any)'] = 'Verifikasi_controller/bukti/$1';
$route['admin/verifikasi/terima/(:any)'] = 'Verifikasi_controller/terima/$1';
$route['admin/verifikasi/tolak/(:any)'] = 'Verifikasi_controller/tolak/$1';

// p10
$route['admin/pembayaran/pelunasan'] = 'Pembayaran_controller/pelunasanIndex';
$route['admin/pembayaran/pelunasan/proses/(:any)'] = 'Pembayaran_controller/prosesPelunasan/$1';
$route['admin/pembayaran/dokumen/(:any)'] = 'Pembayaran_controller/dokumenTransaksi/$1';
$route['admin/pembayaran/pelunasan/(:any)'] = 'Pembayaran_controller/pelunasanDetail/$1';

// Route P11 - Pemenuhan dan Serah Terima Kendaraan
$route['admin/serah-terima'] = 'SerahTerima_controller/index';
$route['admin/serah-terima/detail/(:any)'] = 'SerahTerima_controller/detail/$1';
$route['admin/serah-terima/proses/(:any)'] = 'SerahTerima_controller/proses/$1';

// Route P12 - Penyelesaian dan Pengembalian Kendaraan
$route['admin/pengembalian'] = 'Pengembalian_controller/index';
$route['admin/pengembalian/detail/(:any)'] = 'Pengembalian_controller/detail/$1';
$route['admin/pengembalian/proses/(:any)'] = 'Pengembalian_controller/proses/$1';

// Route P13 - Denda/Biaya Keterlambatan
$route['admin/denda'] = 'Denda_controller/index';
$route['admin/denda/detail/(:any)'] = 'Denda_controller/detail/$1';
$route['admin/denda/proses/(:any)'] = 'Denda_controller/proses/$1';
$route['admin/denda/cetak/(:any)'] = 'Denda_controller/cetak/$1';
$route['penyewa/riwayat-transaksi'] = 'Penyewa_controller/riwayatTransaksi';


// Route P14 - Dasbor dan Laporan Transaksi
// Dasbor menggunakan route admin yang sudah tersedia.
$route['admin/laporan/sewa'] = 'Laporan_controller/sewa';
$route['admin/laporan/sewa/cetak'] = 'Laporan_controller/cetak';
