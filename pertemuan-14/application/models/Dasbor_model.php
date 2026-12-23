<?php
/**
 * Model P14: pengolahan data Dasbor Analitik dan Laporan Sewa.
 * Menggunakan koneksi MySQLi global dari application/config/database.php.
 */
class Dasbor_model
{
    private mysqli $db;

    public function __construct()
    {
        global $db;
        if (!$db instanceof mysqli) {
            throw new RuntimeException('Koneksi basis data tidak tersedia.');
        }
        $this->db = $db;
    }

    private function ambilSatuBaris(string $sql, string $tipe, array $parameter): array
    {
        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException('Query ringkasan dasbor gagal disiapkan.');
        }
        $this->ikatParameter($stmt, $tipe, $parameter);
        if (!$stmt->execute()) {
            $stmt->close();
            throw new RuntimeException('Data ringkasan dasbor gagal diambil.');
        }
        $hasil = $stmt->get_result()->fetch_assoc() ?: [];
        $stmt->close();
        return $hasil;
    }

    private function ambilSemuaBaris(string $sql, string $tipe, array $parameter): array
    {
        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException('Query data dasbor gagal disiapkan.');
        }
        $this->ikatParameter($stmt, $tipe, $parameter);
        if (!$stmt->execute()) {
            $stmt->close();
            throw new RuntimeException('Data dasbor gagal diambil.');
        }
        $hasil = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $hasil;
    }

    private function ikatParameter(mysqli_stmt $stmt, string $tipe, array $parameter): void
    {
        if ($tipe === '') return;
        $args = [$tipe];
        foreach ($parameter as $i => &$nilai) $args[] = &$nilai;
        unset($nilai);
        if (!call_user_func_array([$stmt, 'bind_param'], $args)) {
            $stmt->close();
            throw new RuntimeException('Parameter query tidak dapat diikat.');
        }
    }

    /**
     * Enam indikator P14.
     * Transaksi/kendaraan: t_sewa.tgl_mulai.
     * Pembayaran: t_bayar.tgl_wkt_byr.
     * Selesai dan denda: t_kembali.tgl_wkt_blk (sesuai ketentuan B.3/B.8 modul).
     */
    public function getRingkasan(string $tanggalMulai, string $tanggalSelesai): array
    {
        $sql = "SELECT
          (SELECT COUNT(*) FROM t_sewa s
            WHERE s.tgl_mulai >= ? AND s.tgl_mulai < DATE_ADD(?, INTERVAL 1 DAY)) AS total_transaksi,
          (SELECT COUNT(*) FROM t_pilih tp
            INNER JOIN t_sewa s ON s.kode_sewa = tp.kode_sewa
            WHERE s.tgl_mulai >= ? AND s.tgl_mulai < DATE_ADD(?, INTERVAL 1 DAY)) AS total_kendaraan_disewa,
          (SELECT COUNT(*) FROM t_bayar b
            WHERE b.sttus_byr = 'valid' AND b.tgl_wkt_byr >= ?
              AND b.tgl_wkt_byr < DATE_ADD(?, INTERVAL 1 DAY)) AS total_pembayaran_valid,
          (SELECT COALESCE(SUM(b.nominal), 0) FROM t_bayar b
            WHERE b.sttus_byr = 'valid' AND b.tgl_wkt_byr >= ?
              AND b.tgl_wkt_byr < DATE_ADD(?, INTERVAL 1 DAY)) AS nominal_pembayaran_valid,
          (SELECT COUNT(DISTINCT s.kode_sewa) FROM t_sewa s
            INNER JOIN t_bayar b ON b.kode_sewa = s.kode_sewa
            INNER JOIN t_kembali k ON k.kode_bayar = b.kode_bayar
            WHERE s.status_sewa = 'selesai' AND k.tgl_wkt_blk >= ?
              AND k.tgl_wkt_blk < DATE_ADD(?, INTERVAL 1 DAY)) AS total_transaksi_selesai,
          (SELECT COUNT(DISTINCT d.kode_denda) FROM t_denda d
            INNER JOIN t_kembali k ON k.kode_kembali = d.kode_kembali
            WHERE k.tgl_wkt_blk >= ? AND k.tgl_wkt_blk < DATE_ADD(?, INTERVAL 1 DAY)) AS total_denda";
        $p = [$tanggalMulai,$tanggalSelesai,$tanggalMulai,$tanggalSelesai,
              $tanggalMulai,$tanggalSelesai,$tanggalMulai,$tanggalSelesai,
              $tanggalMulai,$tanggalSelesai,$tanggalMulai,$tanggalSelesai];
        return $this->ambilSatuBaris($sql, str_repeat('s', count($p)), $p);
    }

    public function getTransaksiPerStatus(string $tanggalMulai, string $tanggalSelesai): array
    {
        $sql = "SELECT s.status_sewa, COUNT(*) AS jumlah
                FROM t_sewa s
                WHERE s.tgl_mulai >= ? AND s.tgl_mulai < DATE_ADD(?, INTERVAL 1 DAY)
                GROUP BY s.status_sewa ORDER BY s.status_sewa ASC";
        return $this->ambilSemuaBaris($sql, 'ss', [$tanggalMulai, $tanggalSelesai]);
    }

    public function getTransaksiPerPeriode(string $tanggalMulai, string $tanggalSelesai): array
    {
        $sql = "SELECT DATE_FORMAT(s.tgl_mulai, '%Y-%m') AS periode, COUNT(*) AS jumlah
                FROM t_sewa s
                WHERE s.tgl_mulai >= ? AND s.tgl_mulai < DATE_ADD(?, INTERVAL 1 DAY)
                GROUP BY DATE_FORMAT(s.tgl_mulai, '%Y-%m') ORDER BY periode ASC";
        return $this->ambilSemuaBaris($sql, 'ss', [$tanggalMulai, $tanggalSelesai]);
    }

    public function getPembayaranPerPeriode(string $tanggalMulai, string $tanggalSelesai): array
    {
        $sql = "SELECT DATE_FORMAT(b.tgl_wkt_byr, '%Y-%m') AS periode,
                       COUNT(*) AS jumlah_pembayaran,
                       COALESCE(SUM(b.nominal), 0) AS nominal_pembayaran
                FROM t_bayar b
                WHERE b.sttus_byr = 'valid' AND b.tgl_wkt_byr >= ?
                  AND b.tgl_wkt_byr < DATE_ADD(?, INTERVAL 1 DAY)
                GROUP BY DATE_FORMAT(b.tgl_wkt_byr, '%Y-%m') ORDER BY periode ASC";
        return $this->ambilSemuaBaris($sql, 'ss', [$tanggalMulai, $tanggalSelesai]);
    }

    /** Satu baris per transaksi; agregat one-to-many dihitung pada subquery terpisah. */
    public function getLaporanTransaksi(string $tanggalMulai, string $tanggalSelesai): array
    {
        $sql = "SELECT s.kode_sewa, s.tgl_mulai, s.tgl_selesai, s.wkt_ambil,
                       s.status_sewa, s.user_plg, p.nm_lngkp,
                       (SELECT COUNT(*) FROM t_pilih tp
                        WHERE tp.kode_sewa = s.kode_sewa) AS jumlah_kendaraan,
                       (SELECT COALESCE(SUM(b.nominal), 0) FROM t_bayar b
                        WHERE b.kode_sewa = s.kode_sewa AND b.sttus_byr = 'valid') AS total_pembayaran_valid,
                       (SELECT COALESCE(SUM(d.telat_jam * d.tarif_per_jam), 0)
                        FROM t_denda d
                        INNER JOIN t_kembali k ON k.kode_kembali = d.kode_kembali
                        INNER JOIN t_bayar b ON b.kode_bayar = k.kode_bayar
                        WHERE b.kode_sewa = s.kode_sewa) AS total_denda
                FROM t_sewa s
                INNER JOIN t_penyewa p ON p.user_plg = s.user_plg
                WHERE s.tgl_mulai >= ? AND s.tgl_mulai < DATE_ADD(?, INTERVAL 1 DAY)
                ORDER BY s.tgl_mulai DESC, s.kode_sewa DESC";
        return $this->ambilSemuaBaris($sql, 'ss', [$tanggalMulai, $tanggalSelesai]);
    }
}
