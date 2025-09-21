<?php
// File: src/core/init.php
// File inisialisasi utama yang akan di-include di setiap halaman.

// Mulai atau lanjutkan sesi
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Setel zona waktu default
date_default_timezone_set('Asia/Jakarta');

// Memuat file konfigurasi database
// Menggunakan __DIR__ untuk path absolut yang andal
require_once __DIR__ . '/../../config/database.php';

// Memuat file fungsi-fungsi bantuan
require_once __DIR__ . '/functions.php';

// --- Definisi Konstanta Path dan URL ---

// Menentukan protokol (http atau https)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";

// Menentukan nama host
$host = $_SERVER['HTTP_HOST'];

// Menentukan path dasar dari aplikasi
// Ini akan membuat path dinamis, berguna jika proyek tidak berada di root domain
$base_path = str_replace(basename($_SERVER['SCRIPT_NAME']), '', $_SERVER['SCRIPT_NAME']);
if (strpos($base_path, 'admin/') !== false) {
    $base_path = str_replace('admin/', '', $base_path);
}

// URL dasar aplikasi
define('BASE_URL', $protocol . $host . $base_path);

// Path absolut di server
define('BASE_PATH', realpath(__DIR__ . '/../../'));

?>
