<?php
// File: admin/proses_login.php
// Skrip untuk memproses data login dari form.

require_once __DIR__ . '/../src/core/init.php';

// Hanya proses jika request adalah metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Ambil input dari form
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Validasi dasar, pastikan tidak kosong
    if (empty($username) || empty($password)) {
        $_SESSION['login_error'] = "Username dan password tidak boleh kosong.";
        redirect(BASE_URL . 'admin/login.php');
    }

    // Cari admin di database berdasarkan username
    $stmt = $db->prepare("SELECT id, username, password FROM admins WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();
    $stmt->close();

    // Periksa apakah admin ditemukan DAN password cocok
    if ($admin && password_verify($password, $admin['password'])) {
        // Login berhasil!

        // Hapus password lama dari sesi jika ada
        session_regenerate_id(true);

        // Atur variabel sesi untuk menandakan login berhasil
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];

        // Hapus pesan error login jika ada sebelumnya
        unset($_SESSION['login_error']);

        // Arahkan ke dashboard admin
        redirect(BASE_URL . 'admin/index.php');

    } else {
        // Login gagal
        $_SESSION['login_error'] = "Username atau password salah.";
        redirect(BASE_URL . 'admin/login.php');
    }

} else {
    // Jika bukan metode POST, tendang keluar
    $_SESSION['login_error'] = "Akses tidak sah.";
    redirect(BASE_URL . 'admin/login.php');
}
?>
