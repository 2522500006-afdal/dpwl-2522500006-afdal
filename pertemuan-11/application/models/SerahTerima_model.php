<?php
class SerahTerima_model
{
    private mysqli $db;
    public function __construct()
    {
        global $db;
        if (!$db instanceof mysqli) throw new RuntimeException('Koneksi basis data tidak tersedia.');
        $this->db = $db;
    }

    public function getDaftarSerahTerima(): array
    {
        $sql = "SELECT s.kode_sewa,s.tgl_mulai,s.tgl_selesai,s.wkt_ambil,s.status_sewa,
                       p.user_plg,p.nm_lngkp,p.no_hp,p.ft_ktp,p.ft_sim_a,
                       (SELECT COUNT(*) FROM t_pilih tp WHERE tp.kode_sewa=s.kode_sewa) AS jumlah_kendaraan
                FROM t_sewa s INNER JOIN t_penyewa p ON p.user_plg=s.user_plg
                WHERE s.status_sewa='disetujui'
                  AND EXISTS (SELECT 1 FROM t_bayar b WHERE b.kode_sewa=s.kode_sewa AND b.jns_byr='dp' AND b.sttus_byr='valid')
                ORDER BY s.tgl_mulai ASC,s.wkt_ambil ASC";
        $res = $this->db->query($sql);
        if (!$res) throw new RuntimeException('Daftar serah terima gagal dibaca: '.$this->db->error);
        $rows=$res->fetch_all(MYSQLI_ASSOC); $res->free(); return $rows;
    }

    public function getDetailSerahTerima(string $kodeSewa): ?array
    {
        $sql = "SELECT s.kode_sewa,s.tgl_mulai,s.tgl_selesai,s.wkt_ambil,s.status_sewa,
                       p.user_plg,p.nm_lngkp,p.nik,p.no_hp,p.almt_lngkp,p.ft_ktp,p.ft_sim_a,
                       b.kode_bayar,b.tgl_wkt_byr,b.nominal AS nominal_dp,b.mtode_byr,b.sttus_byr,b.tgl_wkt_ver
                FROM t_sewa s INNER JOIN t_penyewa p ON p.user_plg=s.user_plg
                LEFT JOIN t_bayar b ON b.kode_sewa=s.kode_sewa AND b.jns_byr='dp'
                WHERE s.kode_sewa=? ORDER BY b.tgl_wkt_byr DESC LIMIT 1";
        $st=$this->db->prepare($sql); if(!$st) throw new RuntimeException('Query detail gagal disiapkan: '.$this->db->error);
        $st->bind_param('s',$kodeSewa); if(!$st->execute()){ $e=$st->error; $st->close(); throw new RuntimeException($e); }
        $row=$st->get_result()->fetch_assoc(); $st->close(); if(!$row)return null;
        $sqlK="SELECT m.no_plat,m.nm_mobil,m.status_unit,tp.hrg_sewa,tp.n_hari FROM t_pilih tp INNER JOIN t_mobil m ON m.no_plat=tp.no_plat WHERE tp.kode_sewa=? ORDER BY m.nm_mobil,m.no_plat";
        $sk=$this->db->prepare($sqlK); if(!$sk)throw new RuntimeException('Query kendaraan gagal disiapkan: '.$this->db->error);
        $sk->bind_param('s',$kodeSewa); if(!$sk->execute()){ $e=$sk->error; $sk->close(); throw new RuntimeException($e); }
        $row['daftar_kendaraan']=$sk->get_result()->fetch_all(MYSQLI_ASSOC); $sk->close(); return $row;
    }

    public function prosesSerahTerima(string $kodeSewa,string $waktuAktual,?string $fileKtpBaru=null,?string $fileSimBaru=null): void
    {
        $kodeSewa=trim($kodeSewa); if($kodeSewa==='')throw new InvalidArgumentException('Kode transaksi wajib diisi.');
        $waktu=DateTimeImmutable::createFromFormat('!H:i:s',$waktuAktual); $err=DateTimeImmutable::getLastErrors();
        if($waktu===false || ($err!==false && ($err['warning_count']>0 || $err['error_count']>0)) || $waktu->format('H:i:s')!==$waktuAktual) throw new InvalidArgumentException('Waktu aktual serah terima tidak valid.');
        foreach([$fileKtpBaru,$fileSimBaru] as $f) if($f!==null && ($f==='' || basename($f)!==$f || strlen($f)>100)) throw new InvalidArgumentException('Nama file dokumen tidak valid.');
        $this->db->begin_transaction();
        try {
            $s=$this->db->prepare("SELECT kode_sewa,status_sewa,user_plg FROM t_sewa WHERE kode_sewa=? FOR UPDATE");
            if(!$s)throw new RuntimeException('Pemeriksaan transaksi gagal disiapkan.'); $s->bind_param('s',$kodeSewa); $s->execute(); $trx=$s->get_result()->fetch_assoc(); $s->close();
            if(!$trx)throw new DomainException('Transaksi tidak ditemukan.');
            if($trx['status_sewa']!=='disetujui')throw new DomainException('Transaksi tidak berstatus disetujui atau sudah diproses.');
            $b=$this->db->prepare("SELECT kode_bayar,sttus_byr FROM t_bayar WHERE kode_sewa=? AND jns_byr='dp' FOR UPDATE");
            if(!$b)throw new RuntimeException('Pemeriksaan DP gagal disiapkan.'); $b->bind_param('s',$kodeSewa); $b->execute(); $dps=$b->get_result()->fetch_all(MYSQLI_ASSOC); $b->close();
            if(count($dps)!==1)throw new DomainException('Transaksi harus memiliki tepat satu pembayaran DP.');
            if($dps[0]['sttus_byr']!=='valid')throw new DomainException('Pembayaran DP belum berstatus valid.');
            $user=(string)$trx['user_plg']; $p=$this->db->prepare("SELECT ft_ktp,ft_sim_a FROM t_penyewa WHERE user_plg=? FOR UPDATE");
            if(!$p)throw new RuntimeException('Pemeriksaan dokumen gagal disiapkan.'); $p->bind_param('s',$user); $p->execute(); $doc=$p->get_result()->fetch_assoc(); $p->close();
            if(!$doc)throw new DomainException('Data penyewa tidak ditemukan.');
            $ktp=$fileKtpBaru??$doc['ft_ktp']; $sim=$fileSimBaru??$doc['ft_sim_a'];
            if(empty($ktp)||empty($sim))throw new DomainException('Dokumen KTP dan SIM A wajib tersedia.');
            $c=$this->db->prepare('SELECT COUNT(*) jumlah FROM t_pilih WHERE kode_sewa=?'); if(!$c)throw new RuntimeException('Pemeriksaan kendaraan gagal.');
            $c->bind_param('s',$kodeSewa); $c->execute(); $jumlah=(int)($c->get_result()->fetch_assoc()['jumlah']??0); $c->close();
            if($jumlah<1)throw new DomainException('Transaksi tidak memiliki kendaraan.');
            if($fileKtpBaru!==null || $fileSimBaru!==null){
                $u=$this->db->prepare('UPDATE t_penyewa SET ft_ktp=?,ft_sim_a=? WHERE user_plg=?'); if(!$u)throw new RuntimeException('Pembaruan dokumen gagal disiapkan.');
                $u->bind_param('sss',$ktp,$sim,$user); if(!$u->execute())throw new RuntimeException('Pembaruan dokumen gagal: '.$u->error); $u->close();
            }
            $up=$this->db->prepare("UPDATE t_sewa SET wkt_ambil=?,status_sewa='aktif' WHERE kode_sewa=? AND status_sewa='disetujui'"); if(!$up)throw new RuntimeException('Pembaruan status gagal disiapkan.');
            $up->bind_param('ss',$waktuAktual,$kodeSewa); $up->execute(); $affected=$up->affected_rows; $up->close();
            if($affected!==1)throw new DomainException('Serah terima gagal atau transaksi sudah diproses.');
            $this->db->commit();
        } catch(Throwable $e){ $this->db->rollback(); throw $e; }
    }
}
