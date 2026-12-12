<?php
namespace App\Controllers;
use App\Models\Surat;use App\Models\Siswa;use App\Models\Akademik;
class SuratController {
 private Surat $surat;private Siswa $siswa;private Akademik $akademik;
 function __construct(Surat $surat,Siswa $siswa,Akademik $akademik){$this->surat=$surat;$this->siswa=$siswa;$this->akademik=$akademik;}
 function index(): void {requireRole(['admin','petugas']);$rows=$this->surat->all();$judul='Data SKL';$zona='user';require VIEW_PATH.'SKL/index.php';}
 function issue(): void {requireRole(['admin']);requirePost();verifyCsrfToken($_POST['csrf_token']??'');$id=(int)$_POST['idsiswa'];$status=$this->akademik->statusLulus($id);if($status!=='LULUS'){setFlash('danger','SKL tidak dapat diterbitkan karena status siswa belum LULUS.');}else{$ok=$this->surat->issue($id,trim($_POST['nomor_skl']));setFlash($ok?'success':'danger',$ok?'Nomor SKL berhasil diterbitkan.':'Gagal menerbitkan SKL.');}header('Location: index.php?module=skl');exit;}
 function print(): void {$id=(int)($_GET['id']??0);if(isSiswa()){$s=$this->siswa->byNisn($_SESSION['auth']['username']);$id=(int)($s['idsiswa']??0);}else requireRole(['admin','petugas']);$s=$this->surat->getBySiswa($id);if(!$s||empty($s['nomor_skl'])){http_response_code(404);exit('SKL belum diterbitkan.');}$nilai=$this->akademik->nilai($id);$pengaturan=$this->akademik->pengaturan();require VIEW_PATH.'SKL/print.php';}
}