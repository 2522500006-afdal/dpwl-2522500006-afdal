<?php
require_once APPPATH . 'models/Pengembalian_model.php';
class Pengembalian_controller extends Controller
{
private Pengembalian_model $model;
public function __construct()
{
require_once APPPATH . 'helpers/auth_helper.php';
$this->model = new Pengembalian_model();
}
/**
* Menampilkan daftar transaksi yang siap dikembalikan.
*/
public function index(): void
{
require_admin_login();
$this->wajibMetode('GET');
try {
$daftarPengembalian = $this->model
->getDaftarPengembalian();
$flash = $_SESSION['flash_pengembalian'] ?? null;
unset($_SESSION['flash_pengembalian']);
$this->view('admin/pengembalian', [
'username' => $_SESSION['admin_username'],
'daftarPengembalian' => $daftarPengembalian,
'flash' => $flash
]);
} catch (Throwable $e) {
error_log(
'Daftar pengembalian gagal ditampilkan: '
. $e->getMessage()
);
http_response_code(500);
exit('Daftar pengembalian belum dapat ditampilkan. '
. 'Silakan coba kembali.');
}
}
/**
* Menampilkan detail transaksi yang akan dikembalikan.
*/
public function detail(string $kodeSewa = ''): void
{
require_admin_login();
$this->wajibMetode('GET');
$kodeSewa = trim(str_replace('~', '/', $kodeSewa));
if ($kodeSewa === '') {
http_response_code(400);
exit('Kode transaksi sewa wajib tersedia.');
}
try {
$detail = $this->model
->getDetailPengembalian($kodeSewa);
if ($detail === null) {
http_response_code(404);
exit('Data transaksi pengembalian tidak ditemukan.');
}
$flash = $_SESSION['flash_pengembalian'] ?? null;
unset($_SESSION['flash_pengembalian']);
$this->view('admin/pengembalian_detail', [
'username' => $_SESSION['admin_username'],
'detail' => $detail,
'daftarKendaraan' => $detail['daftar_kendaraan'],
'flash' => $flash
]);
} catch (Throwable $e) {
error_log(
'Detail pengembalian gagal ditampilkan: '
. $e->getMessage()
);
http_response_code(500);
exit('Detail pengembalian belum dapat ditampilkan. '
. 'Silakan coba kembali.');
}
}
/**
* Memproses pengembalian seluruh kendaraan dalam satu transaksi.
*/
public function proses(string $kodeSewa = ''): void
{
require_admin_login();
$this->wajibMetode('POST');
$kodeSewa = trim(str_replace('~', '/', $kodeSewa));
if ($kodeSewa === '') {
http_response_code(400);
exit('Kode transaksi sewa wajib tersedia.');
}
$detailUrl = 'admin/pengembalian/detail/'
. str_replace('/', '~', $kodeSewa);
try {
$detailSebelum = $this->model
->getDetailPengembalian($kodeSewa);
if ($detailSebelum === null) {
throw new DomainException(
'Transaksi tidak ditemukan atau tidak memenuhi syarat pengembalian.'
);
}
$kodeBayar = isset($_POST['kode_bayar'])
&& is_string($_POST['kode_bayar'])
? trim($_POST['kode_bayar'])
: '';
$statusKembali = isset($_POST['stts_blk'])
&& is_string($_POST['stts_blk'])
? trim($_POST['stts_blk'])
: '';
$keterangan = isset($_POST['ket_blk'])
&& is_string($_POST['ket_blk'])
? trim($_POST['ket_blk'])
: '';
$kodeKembali = $this->model->prosesPengembalian(
$kodeSewa,
$kodeBayar,
$statusKembali,
$keterangan
);
$pesanSukses = 'Pengembalian transaksi '
. $kodeSewa
. ' berhasil dicatat dengan kode '
. $kodeKembali
. '. ';
if ($statusKembali === 'terlambat') {
$pesanSukses .=
'Status transaksi tetap lunas dan menunggu '
. 'penerbitan serta pembayaran denda pada P13.';
} else {
$pesanSukses .=
'Status transaksi menjadi selesai.';
}
$this->redirectDenganPesan(
'admin/pengembalian',
'success',
$pesanSukses
);
} catch (Throwable $e) {
error_log(
'Proses pengembalian gagal untuk '
. $kodeSewa . ': ' . $e->getMessage()
);
$pesan = (
$e instanceof DomainException ||
$e instanceof InvalidArgumentException
)
? $e->getMessage()
: 'Pengembalian gagal diproses. '
. 'Periksa kembali data transaksi dan coba lagi.';
$this->redirectDenganPesan(
$detailUrl,
'error',
$pesan
);
}
}
/**
* Membatasi method HTTP.
*/
private function wajibMetode(string $metodeDiizinkan): void
{
$metodeAktif = strtoupper(
(string) ($_SERVER['REQUEST_METHOD'] ?? 'GET')
);
if ($metodeAktif !== $metodeDiizinkan) {
http_response_code(405);
header('Allow: ' . $metodeDiizinkan);
exit('Method Not Allowed');
}
}
/**
* Menyimpan flash message dan menerapkan PRG.
*/
private function redirectDenganPesan(
string $uri,
string $jenis,
string $pesan
): never {
$_SESSION['flash_pengembalian'] = [
'type' => $jenis,
'message' => $pesan
];
header('Location: ' . site_url($uri));
exit;
}
}
