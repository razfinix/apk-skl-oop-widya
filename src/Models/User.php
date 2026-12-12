<?php
namespace App\Models;
use mysqli;
class User {
    private mysqli $conn;
    public function __construct(mysqli $conn) { $this->conn=$conn; }
    public function findByUsername(string $username): ?array {
        $q=$this->conn->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
        $q->bind_param("s",$username); $q->execute();
        $row=$q->get_result()->fetch_assoc(); $q->close(); return $row ?: null;
    }
    public function all(): array {
        return $this->conn->query("SELECT iduser,nama,username,role,aktif FROM users ORDER BY iduser DESC")->fetch_all(MYSQLI_ASSOC);
    }
    public function create(string $nama,string $username,string $password,string $role): bool {
        $hash=password_hash($password,PASSWORD_DEFAULT);
        $q=$this->conn->prepare("INSERT INTO users(nama,username,password,role) VALUES(?,?,?,?)");
        $q->bind_param("ssss",$nama,$username,$hash,$role); return $q->execute();
    }
    public function delete(int $id): bool {
        $q=$this->conn->prepare("DELETE FROM users WHERE iduser=? AND role<>'admin'");
        $q->bind_param("i",$id); return $q->execute();
    }
}