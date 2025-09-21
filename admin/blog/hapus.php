<?php
// File: admin/blog/hapus.php
// Skrip untuk menghapus artikel dan semua file terkait.

require_once __DIR__ . '/../../src/core/init.php';

// Proteksi halaman
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    die("Akses ditolak.");
}

$id = $_GET['id'] ?? 0;
if ($id <= 0) {
    $_SESSION['error_message'] = "ID artikel tidak valid.";
    redirect(BASE_URL . 'admin/blog/index.php');
}

$upload_dir = BASE_PATH . '/uploads/articles/';

$db->begin_transaction();

try {
    // 1. Ambil nama file gambar utama
    $stmt_main = $db->prepare("SELECT main_image FROM articles WHERE id = ?");
    $stmt_main->bind_param("i", $id);
    $stmt_main->execute();
    $main_image = $stmt_main->get_result()->fetch_assoc()['main_image'];
    $stmt_main->close();

    // 2. Ambil semua nama file gambar galeri
    $stmt_gallery = $db->prepare("SELECT image_path FROM article_photos WHERE article_id = ?");
    $stmt_gallery->bind_param("i", $id);
    $stmt_gallery->execute();
    $gallery_images = $stmt_gallery->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt_gallery->close();

    // 3. Hapus artikel dari database (ini akan menghapus foto galeri via CASCADE)
    $stmt_delete = $db->prepare("DELETE FROM articles WHERE id = ?");
    $stmt_delete->bind_param("i", $id);
    if (!$stmt_delete->execute()) {
        throw new Exception("Gagal menghapus artikel dari database.");
    }
    $stmt_delete->close();

    // 4. Jika berhasil, hapus semua file terkait dari server
    if ($main_image && file_exists($upload_dir . $main_image)) {
        unlink($upload_dir . $main_image);
    }
    foreach ($gallery_images as $photo) {
        if (file_exists($upload_dir . $photo['image_path'])) {
            unlink($upload_dir . $photo['image_path']);
        }
    }

    $db->commit();
    $_SESSION['success_message'] = "Artikel berhasil dihapus beserta semua fotonya.";

} catch (Exception $e) {
    $db->rollback();
    $_SESSION['error_message'] = "Terjadi kesalahan saat menghapus artikel: " . $e->getMessage();
}

redirect(BASE_URL . 'admin/blog/index.php');
?>
