<?php
namespace App\Controllers;
use App\Models\Siswa;
use App\Models\Surat;
class DashboardController {
    private Siswa $siswa; private Surat $surat;
    public function __construct(Siswa $siswa,Surat $surat){$this->siswa=$siswa;$this->surat=$surat;}
    public function index(): void {
        requireLogin();
        if(isSiswa()){header('Location: index.php?module=siswa&action=portal');exit;}
        $stat=$this->siswa->stats();$jumlahSurat=count(array_filter($this->surat->all(),fn($r)=>!empty($r['nomor_skl'])));
        $judul='Dashboard';$zona='user';require VIEW_PATH.'Dashboard/index.php';
    }
}