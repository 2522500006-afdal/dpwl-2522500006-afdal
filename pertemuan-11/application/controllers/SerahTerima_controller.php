<?php
require_once APPPATH . 'helpers/auth_helper.php';
require_once APPPATH . 'helpers/flash_helper.php';
require_once APPPATH . 'models/SerahTerima_model.php';

class SerahTerima_controller extends Controller
{
    private SerahTerima_model $model;
    public function __construct(){ $this->model=new SerahTerima_model(); }
    private function wajibMetode(string $method):void{ if(strtoupper($_SERVER['REQUEST_METHOD']??'GET')!==$method){http_response_code(405);header('Allow: '.$method);exit('Method Not Allowed');} }
    private function redirectDenganPesan(string $url,string $type,string $message):void{ set_flash_message($type,$message); header('Location: '.site_url($url)); exit; }
    public function index():void{
        require_admin_login(); $this->wajibMetode('GET');
        try{$this->view('admin/serah_terima',['username'=>$_SESSION['admin_username']??'Admin','daftarSerahTerima'=>$this->model->getDaftarSerahTerima(),'flash'=>get_flash_message()]);}
        catch(Throwable $e){error_log('P11 daftar: '.$e->getMessage());http_response_code(500);exit('Daftar serah terima belum dapat ditampilkan. Periksa log aplikasi.');}
    }
    public function detail(string $kodeSewa=''):void{
        require_admin_login(); $this->wajibMetode('GET'); $kodeSewa=trim(str_replace('~','/',$kodeSewa)); if($kodeSewa===''){http_response_code(400);exit('Kode transaksi wajib tersedia.');}
        try{$detail=$this->model->getDetailSerahTerima($kodeSewa);if($detail===null){http_response_code(404);exit('Data transaksi tidak ditemukan.');}
            $this->view('admin/serah_terima_detail',['username'=>$_SESSION['admin_username']??'Admin','detail'=>$detail,'daftarKendaraan'=>$detail['daftar_kendaraan'],'flash'=>get_flash_message()]);
        }catch(Throwable $e){error_log('P11 detail: '.$e->getMessage());http_response_code(500);exit('Detail serah terima belum dapat ditampilkan.');}
    }
    private function uploadDokumenPenyewa(string $field):array{
        if(!in_array($field,['ft_ktp','ft_sim_a'],true))return ['success'=>false,'filename'=>null,'error'=>'Jenis dokumen tidak valid.'];
        if(!isset($_FILES[$field])||($_FILES[$field]['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE)return ['success'=>true,'filename'=>null,'error'=>null];
        $f=$_FILES[$field]; if(($f['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK)return ['success'=>false,'filename'=>null,'error'=>'Unggah dokumen gagal.'];
        $tmp=(string)($f['tmp_name']??'');$size=(int)($f['size']??0);if($tmp===''||!is_uploaded_file($tmp)||$size<1||$size>5*1024*1024)return ['success'=>false,'filename'=>null,'error'=>'Ukuran dokumen maksimal 5 MB.'];
        if(!class_exists('finfo'))return ['success'=>false,'filename'=>null,'error'=>'PHP Fileinfo belum aktif.'];
        $mime=(new finfo(FILEINFO_MIME_TYPE))->file($tmp);$types=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
        if(!isset($types[$mime])||@getimagesize($tmp)===false)return ['success'=>false,'filename'=>null,'error'=>'Dokumen harus berupa gambar JPEG, PNG, atau WEBP yang valid.'];
        $dir=dirname(APPPATH).'/uploads/penyewa/';if(!is_dir($dir)&&!mkdir($dir,0755,true)&&!is_dir($dir))return ['success'=>false,'filename'=>null,'error'=>'Folder penyimpanan dokumen gagal dibuat.'];
        try{$name=$field.'_'.date('YmdHis').'_'.bin2hex(random_bytes(8)).'.'.$types[$mime];}catch(Throwable $e){return ['success'=>false,'filename'=>null,'error'=>'Nama file gagal dibuat.'];}
        if(!move_uploaded_file($tmp,$dir.$name))return ['success'=>false,'filename'=>null,'error'=>'Dokumen gagal disimpan.']; return ['success'=>true,'filename'=>$name,'error'=>null];
    }
    private function hapusFileP11(string $field,?string $filename):void{
        if(!$filename||!in_array($field,['ft_ktp','ft_sim_a'],true))return;
        $pattern='/^'.preg_quote($field,'/').'_\d{14}_[a-f0-9]{16}\.(jpg|png|webp)$/';
        if(preg_match($pattern,$filename)){ $path=dirname(APPPATH).'/uploads/penyewa/'.$filename;if(is_file($path))@unlink($path); }
    }
    public function proses(string $kodeSewa=''):void{
        require_admin_login();$this->wajibMetode('POST');$kodeSewa=trim(str_replace('~','/',$kodeSewa));if($kodeSewa===''){http_response_code(400);exit('Kode transaksi wajib tersedia.');}
        $detailUrl='admin/serah-terima/detail/'.str_replace('/','~',$kodeSewa);$baru=[];$lama=[];
        try{
            $before=$this->model->getDetailSerahTerima($kodeSewa);if(!$before)throw new DomainException('Transaksi tidak ditemukan.');
            foreach(['ft_ktp','ft_sim_a'] as $field){$up=$this->uploadDokumenPenyewa($field);if(!$up['success'])throw new DomainException($up['error']);if($up['filename']!==null){$baru[$field]=$up['filename'];if(!empty($before[$field]))$lama[$field]=$before[$field];}}
            $waktu=(new DateTimeImmutable('now',new DateTimeZone('Asia/Jakarta')))->format('H:i:s');
            $this->model->prosesSerahTerima($kodeSewa,$waktu,$baru['ft_ktp']??null,$baru['ft_sim_a']??null);
            foreach($lama as $field=>$filename)$this->hapusFileP11($field,$filename);
            $this->redirectDenganPesan('admin/serah-terima','success','Serah terima '.$kodeSewa.' berhasil dicatat. Status transaksi menjadi aktif.');
        }catch(Throwable $e){foreach($baru as $field=>$filename)$this->hapusFileP11($field,$filename);error_log('P11 proses '.$kodeSewa.': '.$e->getMessage());$msg=$e instanceof DomainException?$e->getMessage():'Serah terima gagal diproses. Periksa persyaratan transaksi.';$this->redirectDenganPesan($detailUrl,'error',$msg);}
    }
}
