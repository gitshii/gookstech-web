<?php
// File: admin/blog/proses_edit.php
// Skrip untuk memproses pembaruan artikel blog.

require_once __DIR__ . '/../../src/core/init.php';

// Proteksi halaman
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    die("Akses ditolak.");
}

// Fungsi bantuan upload dari proses_tambah
function upload_image($file, $upload_dir) {
    if ($file && $file['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
        $max_size = 2 * 1024 * 1024;
        if (!in_array($file['type'], $allowed_types) || $file['size'] > $max_size) return ['error' => 'Format/ukuran file tidak valid.'];
        $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'article_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $file_extension;
        $upload_path = $upload_dir . $filename;
        if (move_uploaded_file($file['tmp_name'], $upload_path)) return ['filename' => $filename];
    }
    return ['error' => 'Gagal mengupload file.'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db->begin_transaction();
    $upload_dir = BASE_PATH . '/uploads/articles/';
    $article_id = $_POST['id'] ?? 0;

    try {
        if ($article_id <= 0) throw new Exception("ID artikel tidak valid.");

        // 1. Hapus foto galeri yang dicentang
        if (!empty($_POST['delete_photos'])) {
            $ids_to_delete = $_POST['delete_photos'];
            $placeholders = implode(',', array_fill(0, count($ids_to_delete), '?'));

            // Ambil nama file untuk dihapus dari server
            $stmt_get_paths = $db->prepare("SELECT image_path FROM article_photos WHERE id IN ($placeholders)");
            $stmt_get_paths->bind_param(str_repeat('i', count($ids_to_delete)), ...$ids_to_delete);
            $stmt_get_paths->execute();
            $results = $stmt_get_paths->get_result()->fetch_all(MYSQLI_ASSOC);
            foreach ($results as $row) {
                if (file_exists($upload_dir . $row['image_path'])) unlink($upload_dir . $row['image_path']);
            }
            $stmt_get_paths->close();

            // Hapus dari database
            $stmt_delete = $db->prepare("DELETE FROM article_photos WHERE id IN ($placeholders)");
            $stmt_delete->bind_param(str_repeat('i', count($ids_to_delete)), ...$ids_to_delete);
            $stmt_delete->execute();
            $stmt_delete->close();
        }

        // 2. Proses upload gambar utama baru (jika ada)
        $main_image_filename = $_POST['old_main_image'];
        $new_main_image = $_FILES['main_image'] ?? null;
        if ($new_main_image && $new_main_image['error'] === UPLOAD_ERR_OK) {
            $result = upload_image($new_main_image, $upload_dir);
            if (isset($result['error'])) throw new Exception("Gagal upload foto utama baru: " . $result['error']);

            // Hapus foto utama lama
            if (file_exists($upload_dir . $main_image_filename)) unlink($upload_dir . $main_image_filename);
            $main_image_filename = $result['filename'];
        }

        // 3. Update data teks artikel dan nama file gambar utama
        $title = $_POST['title'];
        $author = $_POST['author'];
        $summary = $_POST['summary'];
        $content = $_POST['content'];
        $stmt_update = $db->prepare("UPDATE articles SET title = ?, author = ?, summary = ?, content = ?, main_image = ? WHERE id = ?");
        $stmt_update->bind_param("sssssi", $title, $author, $summary, $content, $main_image_filename, $article_id);
        if (!$stmt_update->execute()) throw new Exception("Gagal memperbarui data artikel.");
        $stmt_update->close();

        // 4. Tambah foto galeri baru (jika ada)
        $new_gallery_images = $_FILES['gallery_images'] ?? null;
        if ($new_gallery_images && $new_gallery_images['error'][0] !== UPLOAD_ERR_NO_FILE) {
            $stmt_add_gallery = $db->prepare("INSERT INTO article_photos (article_id, image_path) VALUES (?, ?)");
            foreach ($new_gallery_images['name'] as $key => $name) {
                $file = ['name' => $name, 'type' => $new_gallery_images['type'][$key], 'tmp_name' => $new_gallery_images['tmp_name'][$key], 'error' => $new_gallery_images['error'][$key], 'size' => $new_gallery_images['size'][$key]];
                if ($file['error'] === UPLOAD_ERR_OK) {
                    $result = upload_image($file, $upload_dir);
                    if (isset($result['filename'])) {
                        $stmt_add_gallery->bind_param("is", $article_id, $result['filename']);
                        $stmt_add_gallery->execute();
                    }
                }
            }
            $stmt_add_gallery->close();
        }

        $db->commit();
        $_SESSION['success_message'] = "Artikel berhasil diperbarui.";

    } catch (Exception $e) {
        $db->rollback();
        $_SESSION['error_message'] = $e->getMessage();
        redirect(BASE_URL . "admin/blog/edit.php?id=$article_id");
    }

    redirect(BASE_URL . 'admin/blog/index.php');

} else {
    redirect(BASE_URL . 'admin/blog/index.php');
}
?>
