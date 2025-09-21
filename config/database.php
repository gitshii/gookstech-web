<?php
// File: config/database.php
// Konfigurasi untuk koneksi ke database.
// Harap sesuaikan nilai-nilai ini dengan pengaturan server database Anda.

// Nama host server database (biasanya 'localhost' untuk Laragon)
define('DB_HOST', 'localhost');

// Username untuk mengakses database
define('DB_USER', 'root');

// Password untuk username database (kosongkan jika tidak ada, seperti default Laragon)
define('DB_PASS', '');

// Nama database yang telah Anda buat dan impor file .sql-nya
define('DB_NAME', 'gookstech');

// Membuat koneksi ke database menggunakan MySQLi
$db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Periksa koneksi
if ($db->connect_error) {
    // Jika koneksi gagal, hentikan eksekusi dan tampilkan pesan error.
    // Sebaiknya ini dinonaktifkan di lingkungan produksi untuk keamanan.
    die("Koneksi ke database gagal: " . $db->connect_error);
}

// Mengatur charset ke utf8mb4 untuk mendukung berbagai macam karakter
$db->set_charset("utf8mb4");
?>
