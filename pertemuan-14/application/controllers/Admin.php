<?php
require_once APPPATH . 'models/Dasbor_model.php';

class Admin extends Controller
{
    private Dasbor_model $dasborModel;

    public function __construct()
    {
        require_once APPPATH . 'helpers/auth_helper.php';
        $this->dasborModel = new Dasbor_model();
    }

    public function index(): void
    {
        require_admin_login();
        $this->wajibMetode('GET');
        [$filter, $mulai, $selesai, $errors] = $this->siapkanFilter();
        $data = [
            'username' => (string) ($_SESSION['admin_username'] ?? ''),
            'menu_aktif' => 'dashboard', 'filter' => $filter, 'errors' => $errors,
            'ringkasan' => [], 'transaksiPerStatus' => [],
            'transaksiPerPeriode' => [], 'pembayaranPerPeriode' => []
        ];
        if (!$errors) {
            try {
                $data['ringkasan'] = $this->dasborModel->getRingkasan($mulai, $selesai);
                $data['transaksiPerStatus'] = $this->dasborModel->getTransaksiPerStatus($mulai, $selesai);
                $data['transaksiPerPeriode'] = $this->dasborModel->getTransaksiPerPeriode($mulai, $selesai);
                $data['pembayaranPerPeriode'] = $this->dasborModel->getPembayaranPerPeriode($mulai, $selesai);
            } catch (Throwable $e) {
                error_log('Dashboard P14: ' . $e->getMessage());
                $data['errors'][] = 'Data dasbor gagal diproses. Periksa koneksi dan struktur basis data.';
            }
        }
        $this->view('admin/index', $data);
    }

    private function siapkanFilter(): array
    {
        $zona = new DateTimeZone('Asia/Jakarta');
        $hariIni = new DateTimeImmutable('today', $zona);
        $awalBulan = $hariIni->modify('first day of this month');
        $awal = $_GET['tanggal_mulai'] ?? $awalBulan->format('Y-m-d');
        $akhir = $_GET['tanggal_selesai'] ?? $hariIni->format('Y-m-d');
        $filter = [
            'tanggal_mulai' => is_string($awal) ? trim($awal) : '',
            'tanggal_selesai' => is_string($akhir) ? trim($akhir) : ''
        ];
        $d1 = $this->validasiTanggal($filter['tanggal_mulai']);
        $d2 = $this->validasiTanggal($filter['tanggal_selesai']);
        $errors = [];
        if (!$d1) $errors[] = 'Tanggal mulai tidak valid. Gunakan format YYYY-MM-DD.';
        if (!$d2) $errors[] = 'Tanggal selesai tidak valid. Gunakan format YYYY-MM-DD.';
        if ($d1 && $d2 && $d1 > $d2) $errors[] = 'Tanggal mulai tidak boleh melebihi tanggal selesai.';
        return [$filter, $d1 ? $d1->format('Y-m-d') : '', $d2 ? $d2->format('Y-m-d') : '', $errors];
    }

    private function validasiTanggal(string $nilai): ?DateTimeImmutable
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $nilai)) return null;
        $tanggal = DateTimeImmutable::createFromFormat('!Y-m-d', $nilai, new DateTimeZone('Asia/Jakarta'));
        $kesalahan = DateTimeImmutable::getLastErrors();
        if ($tanggal === false || ($kesalahan !== false && ($kesalahan['warning_count'] > 0 || $kesalahan['error_count'] > 0)) || $tanggal->format('Y-m-d') !== $nilai) return null;
        return $tanggal;
    }

    private function wajibMetode(string $metode): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== $metode) {
            http_response_code(405); header('Allow: ' . $metode); exit('Metode permintaan tidak diizinkan.');
        }
    }
}
