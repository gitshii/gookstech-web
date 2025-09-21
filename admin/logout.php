<?php
// File: admin/logout.php
// Skrip untuk logout admin.

// Memuat file inisialisasi untuk memulai sesi
require_once __DIR__ . '/../src/core/init.php';

// 1. Unset semua variabel sesi
$_SESSION = [];

// 2. Hancurkan sesi
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();

// 3. Arahkan ke halaman login dengan pesan sukses
// Kita tidak bisa menyimpan ini di sesi karena sudah dihancurkan,
// jadi kita bisa gunakan query string jika perlu, tapi lebih baik
// langsung arahkan saja ke login.
// Untuk keamanan, lebih baik tidak memberitahu "Anda berhasil logout".
redirect(BASE_URL . 'admin/login.php');
?>
