<?php
namespace App\Controllers;
use App\Models\Akademik;
class PengaturanController {
 private Akademik $model;function __construct(Akademik $model){$this->model=$model;}
 function index(): void {requireRole(['admin']);$data=$this->model->pengaturan();$judul='Pengaturan SKL';$zona='user';require VIEW_PATH.'Pengaturan/index.php';}
 function save(): void {requireRole(['admin']);requirePost();verifyCsrfToken($_POST['csrf_token']??'');$d=[];foreach(['nama_sekolah','alamat_sekolah','kepala_sekolah','nip_kepala','kota','tanggal_pengumuman','nilai_minimal','tahun_pelajaran'] as $k)$d[$k]=trim($_POST[$k]??'');$ok=$this->model->savePengaturan($d);setFlash($ok?'success':'danger',$ok?'Pengaturan disimpan.':'Gagal menyimpan pengaturan.');header('Location: index.php?module=pengaturan');exit;}
}