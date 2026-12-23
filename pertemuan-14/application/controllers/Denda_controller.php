<?php
require_once APPPATH . 'models/Denda_model.php';
class Denda_controller extends Controller
{
private Denda_model $model;
public function __construct()
{
require_once APPPATH . 'helpers/auth_helper.php';
$this->model = new Denda_model();
}
/**
* Menampilkan daftar pengembalian terlambat
* yang belum memiliki catatan denda.
*/
public function index(): void
{
require_admin_login();
$this->wajibMetode('GET');
try {
$daftarDenda = $this->model->getDaftarDenda();
$daftarDendaTercatat = $this->model->getDaftarDendaTercatat();
$flash = $_SESSION['flash_denda'] ?? null;
unset($_SESSION['flash_denda']);
$this->view('admin/denda', [
'username' => $_SESSION['admin_username'],
'daftarDenda' => $daftarDenda,
'daftarDendaTercatat' => $daftarDendaTercatat,
'flash' => $flash
]);
} catch (Throwable $e) {
error_log(
'Daftar denda gagal ditampilkan: '
. $e->getMessage()
);
http_response_code(500);
exit('Daftar denda belum dapat ditampilkan. '
. 'Silakan coba kembali.');
}
}
/**
* Menampilkan detail pengembalian terlambat.
*/
public function detail(string $kodeKembali = ''): void
{
require_admin_login();
$this->wajibMetode('GET');
$kodeKembali = trim(
str_replace('~', '/', $kodeKembali)
);
if ($kodeKembali === '') {
http_response_code(400);
exit('Kode pengembalian wajib tersedia.');
}
try {
$detail = $this->model->getDetailDenda(
$kodeKembali
);
if ($detail === null) {
http_response_code(404);
exit('Data pengembalian terlambat tidak ditemukan '
. 'atau denda telah dicatat.');
}
$flash = $_SESSION['flash_denda'] ?? null;
unset($_SESSION['flash_denda']);
$this->view('admin/denda_detail', [
'username' => $_SESSION['admin_username'],
'detail' => $detail,
'daftarKendaraan' => $detail['daftar_kendaraan'],
'flash' => $flash
]);
} catch (Throwable $e) {
error_log(
'Detail denda gagal ditampilkan: '
. $e->getMessage()
);
http_response_code(500);
exit('Detail denda belum dapat ditampilkan. '
. 'Silakan coba kembali.');
}
}
/**
* Menampilkan bukti denda yang sudah dicatat.
*/
public function cetak(string $kodeDenda = ''): void
{
require_admin_login();
$this->wajibMetode('GET');
$kodeDenda = trim(
str_replace('~', '/', $kodeDenda)
);
if ($kodeDenda === '') {
http_response_code(400);
exit('Kode denda wajib tersedia.');
}
try {
$detail = $this->model->getDetailBuktiDenda(
$kodeDenda
);
if ($detail === null) {
http_response_code(404);
exit('Data denda tidak ditemukan.');
}
$this->view('admin/denda_cetak', [
'username' => $_SESSION['admin_username'],
'detail' => $detail
]);
} catch (Throwable $e) {
error_log(
'Bukti denda gagal ditampilkan untuk '
. $kodeDenda . ': '
. $e->getMessage()
);
http_response_code(500);
exit('Bukti denda belum dapat ditampilkan. '
. 'Silakan coba kembali.');
}
}
/**
* Memproses keputusan denda berdasarkan input admin.
*/
public function proses(string $kodeKembali = ''): void
{
require_admin_login();
$this->wajibMetode('POST');
$kodeKembali = trim(
str_replace('~', '/', $kodeKembali)
);
if ($kodeKembali === '') {
http_response_code(400);
exit('Kode pengembalian wajib tersedia.');
}
$detailUrl = 'admin/denda/detail/'
. str_replace('/', '~', $kodeKembali);
try {
$telatJamInput = $_POST['telat_jam'] ?? null;
$tarifInput = $_POST['tarif_per_jam'] ?? null;
if (
!is_string($telatJamInput) ||
!preg_match('/^\d+$/', trim($telatJamInput))
) {
    throw new InvalidArgumentException(
'Jumlah jam keterlambatan harus berupa bilangan bulat.'
);
}
if (
!is_string($tarifInput) ||
!preg_match('/^\d+$/', trim($tarifInput))
) {
throw new InvalidArgumentException(
'Tarif denda harus berupa bilangan bulat.'
);
}
$telatJam = (int) trim($telatJamInput);
$tarifPerJam = (int) trim($tarifInput);
$kodeDenda = $this->model->prosesDenda(
$kodeKembali,
$telatJam,
$tarifPerJam
);
$totalDenda = $telatJam * $tarifPerJam;
$pesanSukses = 'Denda berhasil dicatat dengan kode '
. $kodeDenda
. '. Jumlah denda: Rp'
. number_format($totalDenda, 0, ',', '.')
. '.';
$this->redirectDenganPesan(
'admin/denda',
'success',
$pesanSukses
);
} catch (InvalidArgumentException | DomainException $e) {
$this->redirectDenganPesan(
$detailUrl,
'error',
$e->getMessage()
);
} catch (Throwable $e) {
error_log(
'Proses denda gagal untuk '
. $kodeKembali . ': '
. $e->getMessage()
);
$this->redirectDenganPesan(
$detailUrl,
'error',
'Denda gagal diproses. '
. 'Periksa kembali data dan coba lagi.'
);
}
}
/**
* Membatasi metode HTTP.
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
$_SESSION['flash_denda'] = [
'type' => $jenis,
'message' => $pesan
];
header('Location: ' . site_url($uri));
exit;
}
}