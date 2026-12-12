<?php
class Koneksi {
    private string $host = "localhost";
    private string $user = "root";
    private string $password = "";
    private string $database = "sklwidya_paket4";
    private ?mysqli $koneksi = null;
    public function __construct() {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->koneksi = new mysqli($this->host, $this->user, $this->password, $this->database);
        $this->koneksi->set_charset("utf8mb4");
    }
    public function getKoneksi(): mysqli { return $this->koneksi; }
}
$database = new Koneksi();
return $database->getKoneksi();