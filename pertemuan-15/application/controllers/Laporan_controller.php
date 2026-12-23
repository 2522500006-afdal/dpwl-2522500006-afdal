<?php
require_once APPPATH . 'models/Dasbor_model.php';

class Laporan_controller extends Controller
{
    private Dasbor_model $model;

    public function __construct()
    {
        require_once APPPATH . 'helpers/auth_helper.php';
        $this->model = new Dasbor_model();
    }

    public function sewa(): void
    {
        require_admin_login();
        $data = $this->ambilDataLaporan();
        $this->view('admin/laporan_sewa', $data);
    }

    public function cetak(): void
    {
        require_admin_login();
        $data = $this->ambilDataLaporan();
        $this->view('admin/cetak_laporan_sewa', $data);
    }

    private function ambilDataLaporan(): array
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
            http_response_code(405);
            header('Allow: GET');
            exit('Metode permintaan tidak diizinkan.');
        }

        $zona = new DateTimeZone('Asia/Jakarta');
        $hariIni = new DateTimeImmutable('today', $zona);
        $awalBulan = $hariIni->modify('first day of this month');
        $mulaiInput = $_GET['tanggal_mulai'] ?? $awalBulan->format('Y-m-d');
        $selesaiInput = $_GET['tanggal_selesai'] ?? $hariIni->format('Y-m-d');

        $filter = [
            'tanggal_mulai' => is_string($mulaiInput) ? trim($mulaiInput) : '',
            'tanggal_selesai' => is_string($selesaiInput) ? trim($selesaiInput) : ''
        ];

        $mulai = $this->validasiTanggal($filter['tanggal_mulai']);
        $selesai = $this->validasiTanggal($filter['tanggal_selesai']);
        $errors = [];

        if (!$mulai) $errors[] = 'Tanggal mulai tidak valid. Gunakan format YYYY-MM-DD.';
        if (!$selesai) $errors[] = 'Tanggal selesai tidak valid. Gunakan format YYYY-MM-DD.';
        if ($mulai && $selesai && $mulai > $selesai) {
            $errors[] = 'Tanggal mulai tidak boleh melebihi tanggal selesai.';
        }

        $laporan = [];
        $totalPembayaran = 0.0;
        $totalDenda = 0.0;

        if (!$errors) {
            try {
                $laporan = $this->model->getLaporanTransaksi(
                    $mulai->format('Y-m-d'),
                    $selesai->format('Y-m-d')
                );
                foreach ($laporan as $baris) {
                    $totalPembayaran += (float) ($baris['total_pembayaran_valid'] ?? 0);
                    $totalDenda += (float) ($baris['total_denda'] ?? 0);
                }
            } catch (Throwable $e) {
                error_log('Laporan sewa P14: ' . $e->getMessage());
                $errors[] = 'Laporan sewa gagal diproses. Periksa koneksi dan struktur basis data.';
            }
        }

        return [
            'username' => (string) ($_SESSION['admin_username'] ?? ''),
            'menu_aktif' => 'laporan',
            'filter' => $filter,
            'errors' => $errors,
            'laporan' => $laporan,
            'total_pembayaran_sewa' => $totalPembayaran,
            'total_denda' => $totalDenda,
            'jumlah_transaksi' => count($laporan)
        ];
    }

    private function validasiTanggal(string $nilai): ?DateTimeImmutable
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $nilai)) return null;
        $tanggal = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $nilai,
            new DateTimeZone('Asia/Jakarta')
        );
        $kesalahan = DateTimeImmutable::getLastErrors();
        if (
            $tanggal === false ||
            ($kesalahan !== false && ($kesalahan['warning_count'] > 0 || $kesalahan['error_count'] > 0)) ||
            $tanggal->format('Y-m-d') !== $nilai
        ) return null;
        return $tanggal;
    }
}
