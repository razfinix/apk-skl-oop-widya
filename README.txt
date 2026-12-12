APLIKASI SURAT KETERANGAN LULUS - SKL WIDYA PAKET 4
===================================================
Project dibuat mengikuti pola struktur Paket 4: PHP OOP, MVC, Model, Controller, Views, Composer autoload, front controller index.php, koneksi MySQLi, dan pemisahan hak akses.

STRUKTUR UTAMA
- index.php: front controller / routing
- koneksi.php: class Koneksi
- src/Models: User, Siswa, Akademik, Surat
- src/Controllers: Auth, Dashboard, Siswa, Nilai, Surat, Pengaturan, User, Landing
- views: halaman per modul dan component
- database/strukturdb.sql: skema database

CARA MENJALANKAN DI XAMPP
1. Extract folder apkslwidya_paket4 ke C:\xampp\htdocs
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin, import database/strukturdb.sql.
4. Buka http://localhost/apkslwidya_paket4/buatuser.php satu kali.
5. Hapus buatuser.php setelah akun demo dibuat.
6. Buka http://localhost/apkslwidya_paket4/

AKUN DEMO
Admin: admin / admin123
Petugas: petugas / petugas123
Saat admin/petugas menambahkan data siswa, akun siswa otomatis dibuat dengan username = NISN dan password awal = NISN.

FITUR YANG SUDAH DIBUAT
- Login dan hak akses admin/petugas/siswa.
- Dashboard ringkasan siswa, kelulusan, dan SKL.
- CRUD dasar data siswa (tambah, edit, hapus admin, cari).
- Input nilai per mata pelajaran dan hitung status lulus berdasarkan rata-rata serta nilai minimal.
- Penerbitan nomor SKL hanya untuk siswa berstatus LULUS.
- Pratinjau dan cetak SKL / simpan PDF dari browser.
- Pengaturan identitas sekolah dan penandatangan.
- Pengelolaan akun admin/petugas.

KONSEP OOP
- Encapsulation: properti koneksi dan model bersifat private.
- Abstraction: Controller memakai method Model untuk operasi data.
- Inheritance tidak dipaksakan; pola utama menggunakan dependency injection dan composition.
- Namespaces dan Composer-style PSR-4 autoload.

CATATAN
- Data sekolah pada pengaturan masih contoh dan harus disesuaikan.
- Sebelum digunakan sungguhan, ubah password demo, aktifkan HTTPS, dan hapus file setup.
- Aplikasi ini adalah web app PHP + MySQL, bukan APK Android siap instal.
