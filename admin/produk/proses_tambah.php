<?php
// File: admin/produk/proses_tambah.php
// Skrip untuk memproses penambahan produk baru.

require_once __DIR__ . '/../../src/core/init.php';

// Proteksi halaman
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    die("Akses ditolak.");
}

// Hanya proses jika request adalah metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $image = $_FILES['image'] ?? null;

    // --- Validasi Input ---
    if (empty($name) || empty($description) || $image === null || $image['error'] === UPLOAD_ERR_NO_FILE) {
        $_SESSION['error_message'] = "Semua field wajib diisi, termasuk gambar.";
        redirect(BASE_URL . 'admin/produk/tambah.php');
    }

    // --- Validasi dan Proses Upload Gambar ---
    $image_filename = '';
    if ($image && $image['error'] === UPLOAD_ERR_OK) {
        $upload_dir = BASE_PATH . '/uploads/products/';
        $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
        $max_size = 2 * 1024 * 1024; // 2 MB

        if (!in_array($image['type'], $allowed_types)) {
            $_SESSION['error_message'] = "Format gambar tidak valid. Hanya JPG, PNG, dan WEBP yang diizinkan.";
            redirect(BASE_URL . 'admin/produk/tambah.php');
        }

        if ($image['size'] > $max_size) {
            $_SESSION['error_message'] = "Ukuran gambar terlalu besar. Maksimal 2 MB.";
            redirect(BASE_URL . 'admin/produk/tambah.php');
        }

        // Buat nama file yang unik untuk mencegah tumpang tindih
        $file_extension = pathinfo($image['name'], PATHINFO_EXTENSION);
        $image_filename = 'product_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $file_extension;
        $upload_path = $upload_dir . $image_filename;

        // Pindahkan file yang di-upload ke direktori tujuan
        if (!move_uploaded_file($image['tmp_name'], $upload_path)) {
            $_SESSION['error_message'] = "Gagal mengupload gambar. Silakan coba lagi.";
            redirect(BASE_URL . 'admin/produk/tambah.php');
        }
    } else {
        $_SESSION['error_message'] = "Terjadi masalah saat mengupload gambar.";
        redirect(BASE_URL . 'admin/produk/tambah.php');
    }

    // --- Simpan ke Database ---
    if (!empty($image_filename)) {
        $stmt = $db->prepare("INSERT INTO products (name, description, image) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $description, $image_filename);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Produk baru berhasil ditambahkan.";
        } else {
            $_SESSION['error_message'] = "Gagal menyimpan data produk ke database.";
            // Hapus gambar yang sudah terlanjur di-upload jika query gagal
            if (file_exists($upload_path)) {
                unlink($upload_path);
            }
        }
        $stmt->close();
    }

    redirect(BASE_URL . 'admin/produk/index.php');

} else {
    // Jika bukan metode POST, tendang keluar
    redirect(BASE_URL . 'admin/produk/index.php');
}
?>
