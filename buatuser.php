<?php
$conn = require __DIR__ . '/koneksi.php';

// Hapus akun lama jika sudah ada agar tidak terlewati
$conn->query("DELETE FROM users WHERE username IN ('admin', 'petugas')");

$users = [
    ['Administrator SKL', 'admin', 'admin123', 'admin'],
    ['Petugas Tata Usaha', 'petugas', 'petugas123', 'petugas']
];

foreach ($users as $u) {
    $hash = password_hash($u[2], PASSWORD_DEFAULT);
    $i = $conn->prepare("INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)");
    $i->bind_param("ssss", $u[0], $u[1], $hash, $u[3]);
    $i->execute();
}

echo "Berhasil diperbaiki! Silakan login dengan Admin: admin / admin123 atau Petugas: petugas / petugas123.";
