<?php
namespace App\Models;
use mysqli;
class Akademik {
    private mysqli $conn;
    public function __construct(mysqli $conn){$this->conn=$conn;}
    public function kelas(): array{return $this->conn->query("SELECT * FROM kelas ORDER BY namakelas")->fetch_all(MYSQLI_ASSOC);}
    public function jurusan(): array{return $this->conn->query("SELECT * FROM jurusan ORDER BY namajurusan")->fetch_all(MYSQLI_ASSOC);}
    public function mapel(): array{return $this->conn->query("SELECT * FROM mapel ORDER BY namamapel")->fetch_all(MYSQLI_ASSOC);}
    public function nilai(int $idsiswa): array {
        $q=$this->conn->prepare("SELECT n.*,m.namamapel FROM nilai n JOIN mapel m ON m.idmapel=n.idmapel WHERE n.idsiswa=? ORDER BY m.namamapel");
        $q->bind_param("i",$idsiswa);$q->execute();return $q->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    public function saveNilai(int $idsiswa,int $idmapel,float $nilai): bool {
        $q=$this->conn->prepare("INSERT INTO nilai(idsiswa,idmapel,nilai) VALUES(?,?,?) ON DUPLICATE KEY UPDATE nilai=VALUES(nilai)");
        $q->bind_param("iid",$idsiswa,$idmapel,$nilai);return $q->execute();
    }
    public function pengaturan(): array{return $this->conn->query("SELECT * FROM pengaturanskl WHERE idpengaturan=1")->fetch_assoc() ?: [];}
    public function savePengaturan(array $d): bool {
        $q=$this->conn->prepare("UPDATE pengaturanskl SET nama_sekolah=?,alamat_sekolah=?,kepala_sekolah=?,nip_kepala=?,kota=?,tanggal_pengumuman=?,nilai_minimal=?,tahun_pelajaran=? WHERE idpengaturan=1");
        $q->bind_param("ssssssds",$d['nama_sekolah'],$d['alamat_sekolah'],$d['kepala_sekolah'],$d['nip_kepala'],$d['kota'],$d['tanggal_pengumuman'],$d['nilai_minimal'],$d['tahun_pelajaran']);
        return $q->execute();
    }
    public function statusLulus(int $id): string {
        $q=$this->conn->prepare("SELECT COALESCE(AVG(nilai),0) rerata FROM nilai WHERE idsiswa=?");$q->bind_param("i",$id);$q->execute();
        $avg=(float)($q->get_result()->fetch_assoc()['rerata']??0);$min=(float)($this->pengaturan()['nilai_minimal']??75);
        $status=$avg >= $min ? 'LULUS':'TIDAK LULUS';
        $u=$this->conn->prepare("UPDATE siswa SET status_lulus=? WHERE idsiswa=?");$u->bind_param("si",$status,$id);$u->execute();
        return $status;
    }
}