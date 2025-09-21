<?php
// File: admin/produk/hapus.php
// Skrip untuk menghapus produk.

require_once __DIR__ . '/../../src/core/init.php';

// Proteksi halaman
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    die("Akses ditolak.");
}

// Ambil ID dari URL
$id = $_GET['id'] ?? 0;
if ($id <= 0) {
    $_SESSION['error_message'] = "ID produk tidak valid.";
    redirect(BASE_URL . 'admin/produk/index.php');
}

// Untuk keamanan tambahan, idealnya di sini ada pengecekan token CSRF.
// Untuk saat ini, kita lanjutkan dengan validasi ID.

// 1. Ambil nama file gambar sebelum menghapus data dari DB
$stmt_get_image = $db->prepare("SELECT image FROM products WHERE id = ?");
$stmt_get_image->bind_param("i", $id);
$stmt_get_image->execute();
$result = $stmt_get_image->get_result();
$product = $result->fetch_assoc();
$stmt_get_image->close();

$image_to_delete = $product['image'] ?? null;

// 2. Hapus produk dari database
// Varian akan terhapus otomatis karena ON DELETE CASCADE
$stmt_delete = $db->prepare("DELETE FROM products WHERE id = ?");
$stmt_delete->bind_param("i", $id);

if ($stmt_delete->execute()) {
    // 3. Jika berhasil hapus dari DB, hapus file gambarnya
    if ($image_to_delete) {
        $file_path = BASE_PATH . '/uploads/products/' . $image_to_delete;
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    $_SESSION['success_message'] = "Produk dan semua variannya berhasil dihapus.";
} else {
    $_SESSION['error_message'] = "Gagal menghapus produk dari database.";
}

$stmt_delete->close();

redirect(BASE_URL . 'admin/produk/index.php');
?>
