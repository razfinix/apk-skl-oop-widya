<?php
namespace App\Controllers;
use App\Models\Siswa;use App\Models\Akademik;
class NilaiController {
 private Siswa $siswa;private Akademik $akademik;
 function __construct(Siswa $siswa,Akademik $akademik){$this->siswa=$siswa;$this->akademik=$akademik;}
 function index(): void {requireRole(['admin','petugas']);$rows=$this->siswa->all($_GET['q']??'');$judul='Kelola Nilai';$zona='user';require VIEW_PATH.'Nilai/index.php';}
 function edit(): void {requireRole(['admin','petugas']);$siswa=$this->siswa->get((int)($_GET['id']??0));if(!$siswa)exit('Siswa tidak ditemukan');$mapel=$this->akademik->mapel();$nilai=$this->akademik->nilai((int)$siswa['idsiswa']);$judul='Input Nilai';$zona='user';require VIEW_PATH.'Nilai/edit.php';}
 function save(): void {requireRole(['admin','petugas']);requirePost();verifyCsrfToken($_POST['csrf_token']??'');$id=(int)$_POST['idsiswa'];foreach(($_POST['nilai']??[]) as $mapel=>$v){$this->akademik->saveNilai($id,(int)$mapel,(float)$v);}$status=$this->akademik->statusLulus($id);setFlash('success','Nilai tersimpan. Status kelulusan: '.$status);header('Location: index.php?module=nilai');exit;}
}