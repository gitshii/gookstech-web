<?php
// File: admin/blog/proses_tambah.php
// Skrip untuk memproses penambahan artikel baru.

require_once __DIR__ . '/../../src/core/init.php';

// Proteksi halaman
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    die("Akses ditolak.");
}

// Fungsi bantuan untuk upload file
function upload_image($file, $upload_dir) {
    if ($file && $file['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
        $max_size = 2 * 1024 * 1024; // 2 MB

        if (!in_array($file['type'], $allowed_types) || $file['size'] > $max_size) {
            return ['error' => 'Format/ukuran file tidak valid.'];
        }

        $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'article_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $file_extension;
        $upload_path = $upload_dir . $filename;

        if (move_uploaded_file($file['tmp_name'], $upload_path)) {
            return ['filename' => $filename];
        }
    }
    return ['error' => 'Gagal mengupload file.'];
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db->begin_transaction(); // Mulai transaksi

    try {
        // Ambil data dari form
        $title = $_POST['title'] ?? '';
        $author = $_POST['author'] ?? 'Admin';
        $summary = $_POST['summary'] ?? '';
        $content = $_POST['content'] ?? ''; // Sanitasi lebih lanjut mungkin diperlukan
        $main_image_file = $_FILES['main_image'] ?? null;
        $gallery_images_files = $_FILES['gallery_images'] ?? null;

        // Validasi input dasar
        if (empty($title) || empty($summary) || empty($content) || !$main_image_file || $main_image_file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("Field wajib (judul, ringkasan, konten, foto utama) harus diisi.");
        }

        // 1. Upload gambar utama
        $upload_dir = BASE_PATH . '/uploads/articles/';
        $main_image_result = upload_image($main_image_file, $upload_dir);
        if (isset($main_image_result['error'])) {
            throw new Exception("Gagal mengupload gambar utama: " . $main_image_result['error']);
        }
        $main_image_filename = $main_image_result['filename'];

        // 2. Simpan artikel ke database
        $stmt = $db->prepare("INSERT INTO articles (title, author, summary, content, main_image) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $title, $author, $summary, $content, $main_image_filename);
        if (!$stmt->execute()) {
            throw new Exception("Gagal menyimpan artikel ke database.");
        }
        $article_id = $db->insert_id; // Dapatkan ID artikel yang baru saja dibuat
        $stmt->close();

        // 3. Proses dan simpan gambar galeri (jika ada)
        if ($gallery_images_files && $gallery_images_files['error'][0] !== UPLOAD_ERR_NO_FILE) {
            $stmt_gallery = $db->prepare("INSERT INTO article_photos (article_id, image_path) VALUES (?, ?)");

            foreach ($gallery_images_files['name'] as $key => $name) {
                $file = [
                    'name' => $gallery_images_files['name'][$key],
                    'type' => $gallery_images_files['type'][$key],
                    'tmp_name' => $gallery_images_files['tmp_name'][$key],
                    'error' => $gallery_images_files['error'][$key],
                    'size' => $gallery_images_files['size'][$key]
                ];

                if ($file['error'] === UPLOAD_ERR_OK) {
                    $gallery_image_result = upload_image($file, $upload_dir);
                    if (isset($gallery_image_result['filename'])) {
                        $gallery_filename = $gallery_image_result['filename'];
                        $stmt_gallery->bind_param("is", $article_id, $gallery_filename);
                        $stmt_gallery->execute();
                    }
                    // Abaikan file galeri yang gagal upload agar tidak menghentikan proses
                }
            }
            $stmt_gallery->close();
        }

        $db->commit(); // Sukses, commit transaksi
        $_SESSION['success_message'] = "Artikel baru berhasil dipublikasikan.";

    } catch (Exception $e) {
        $db->rollback(); // Gagal, batalkan semua perubahan
        $_SESSION['error_message'] = $e->getMessage();
        // Hapus file yang mungkin sudah terupload
        if (isset($main_image_filename) && file_exists($upload_dir . $main_image_filename)) {
            unlink($upload_dir . $main_image_filename);
        }
        // Logika penghapusan file galeri bisa lebih kompleks, diabaikan untuk saat ini
        redirect(BASE_URL . 'admin/blog/tambah.php');
    }

    redirect(BASE_URL . 'admin/blog/index.php');

} else {
    redirect(BASE_URL . 'admin/blog/index.php');
}
?>
