<?php
namespace App\Models;
use mysqli;
class Surat {
    private mysqli $conn;
    public function __construct(mysqli $conn){$this->conn=$conn;}
    public function all(): array {
        return $this->conn->query("SELECT s.idsiswa,s.nisn,s.nama,s.status_lulus,s.tahun_lulus,k.namakelas,j.namajurusan,sk.nomor_skl,sk.tanggal_terbit FROM siswa s LEFT JOIN kelas k ON k.idkelas=s.idkelas LEFT JOIN jurusan j ON j.idjurusan=s.idjurusan LEFT JOIN skl sk ON sk.idsiswa=s.idsiswa ORDER BY s.nama")->fetch_all(MYSQLI_ASSOC);
    }
    public function getBySiswa(int $id): ?array {
        $q=$this->conn->prepare("SELECT s.*,k.namakelas,j.namajurusan,sk.nomor_skl,sk.tanggal_terbit FROM siswa s LEFT JOIN kelas k ON k.idkelas=s.idkelas LEFT JOIN jurusan j ON j.idjurusan=s.idjurusan LEFT JOIN skl sk ON sk.idsiswa=s.idsiswa WHERE s.idsiswa=?");
        $q->bind_param("i",$id);$q->execute();$r=$q->get_result()->fetch_assoc();return $r?:null;
    }
    public function issue(int $id,string $nomor): bool {
        $q=$this->conn->prepare("INSERT INTO skl(idsiswa,nomor_skl,tanggal_terbit) VALUES(?,?,CURDATE()) ON DUPLICATE KEY UPDATE nomor_skl=VALUES(nomor_skl),tanggal_terbit=CURDATE()");
        $q->bind_param("is",$id,$nomor);return $q->execute();
    }
}