<?php
namespace App\Models;
use mysqli;
class Siswa {
    private mysqli $conn;
    public function __construct(mysqli $conn){$this->conn=$conn;}
    public function all(string $cari=''): array {
        $like="%".$cari."%";
        $q=$this->conn->prepare("SELECT s.*,k.namakelas,j.namajurusan FROM siswa s LEFT JOIN kelas k ON k.idkelas=s.idkelas LEFT JOIN jurusan j ON j.idjurusan=s.idjurusan WHERE s.nama LIKE ? OR s.nisn LIKE ? ORDER BY s.nama");
        $q->bind_param("ss",$like,$like);$q->execute();return $q->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    public function get(int $id): ?array {
        $q=$this->conn->prepare("SELECT s.*,k.namakelas,j.namajurusan FROM siswa s LEFT JOIN kelas k ON k.idkelas=s.idkelas LEFT JOIN jurusan j ON j.idjurusan=s.idjurusan WHERE s.idsiswa=?");
        $q->bind_param("i",$id);$q->execute();$r=$q->get_result()->fetch_assoc();return $r?:null;
    }
    public function byNisn(string $nisn): ?array {
        $q=$this->conn->prepare("SELECT s.*,k.namakelas,j.namajurusan FROM siswa s LEFT JOIN kelas k ON k.idkelas=s.idkelas LEFT JOIN jurusan j ON j.idjurusan=s.idjurusan WHERE s.nisn=?");
        $q->bind_param("s",$nisn);$q->execute();$r=$q->get_result()->fetch_assoc();return $r?:null;
    }
    public function save(array $d, ?int $id=null): bool {
        if($id){
            $q=$this->conn->prepare("UPDATE siswa SET nisn=?,nama=?,tempat_lahir=?,tanggal_lahir=?,jenis_kelamin=?,alamat=?,idkelas=?,idjurusan=?,tahun_lulus=? WHERE idsiswa=?");
            $q->bind_param("ssssssiiii",$d['nisn'],$d['nama'],$d['tempat_lahir'],$d['tanggal_lahir'],$d['jenis_kelamin'],$d['alamat'],$d['idkelas'],$d['idjurusan'],$d['tahun_lulus'],$id);
        }else{
            $q=$this->conn->prepare("INSERT INTO siswa(nisn,nama,tempat_lahir,tanggal_lahir,jenis_kelamin,alamat,idkelas,idjurusan,tahun_lulus) VALUES(?,?,?,?,?,?,?,?,?)");
            $q->bind_param("ssssssiii",$d['nisn'],$d['nama'],$d['tempat_lahir'],$d['tanggal_lahir'],$d['jenis_kelamin'],$d['alamat'],$d['idkelas'],$d['idjurusan'],$d['tahun_lulus']);
        }
        return $q->execute();
    }
    public function delete(int $id): bool {$q=$this->conn->prepare("DELETE FROM siswa WHERE idsiswa=?");$q->bind_param("i",$id);return $q->execute();}
    public function stats(): array {
        $r=$this->conn->query("SELECT COUNT(*) total, SUM(status_lulus='LULUS') lulus, SUM(status_lulus='TIDAK LULUS') tidak_lulus FROM siswa")->fetch_assoc();
        return $r ?: ['total'=>0,'lulus'=>0,'tidak_lulus'=>0];
    }
}