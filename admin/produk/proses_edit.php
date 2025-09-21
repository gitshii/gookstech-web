<?php
// File: admin/produk/proses_edit.php
// Skrip untuk memproses pembaruan data produk.

require_once __DIR__ . '/../../src/core/init.php';

// Proteksi halaman
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    die("Akses ditolak.");
}

// Hanya proses jika request adalah metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $id = $_POST['id'] ?? 0;
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $old_image = $_POST['old_image'] ?? '';
    $new_image = $_FILES['image'] ?? null;

    // --- Validasi Input ---
    if ($id <= 0 || empty($name) || empty($description)) {
        $_SESSION['error_message'] = "ID produk tidak valid atau field wajib ada yang kosong.";
        redirect(BASE_URL . 'admin/produk/index.php');
    }

    $image_filename_to_update = $old_image;

    // --- Cek dan Proses Upload Gambar Baru ---
    if ($new_image && $new_image['error'] === UPLOAD_ERR_OK) {
        $upload_dir = BASE_PATH . '/uploads/products/';
        $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
        $max_size = 2 * 1024 * 1024; // 2 MB

        if (!in_array($new_image['type'], $allowed_types)) {
            $_SESSION['error_message'] = "Format gambar baru tidak valid. Hanya JPG, PNG, dan WEBP.";
            redirect(BASE_URL . "admin/produk/edit.php?id=$id");
        }

        if ($new_image['size'] > $max_size) {
            $_SESSION['error_message'] = "Ukuran gambar baru terlalu besar. Maksimal 2 MB.";
            redirect(BASE_URL . "admin/produk/edit.php?id=$id");
        }

        // Buat nama file unik
        $file_extension = pathinfo($new_image['name'], PATHINFO_EXTENSION);
        $new_filename = 'product_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $file_extension;
        $upload_path = $upload_dir . $new_filename;

        if (move_uploaded_file($new_image['tmp_name'], $upload_path)) {
            // Hapus gambar lama jika berhasil upload yang baru
            if (!empty($old_image) && file_exists($upload_dir . $old_image)) {
                unlink($upload_dir . $old_image);
            }
            $image_filename_to_update = $new_filename;
        } else {
            $_SESSION['error_message'] = "Gagal mengupload gambar baru.";
            redirect(BASE_URL . "admin/produk/edit.php?id=$id");
        }
    }

    // --- Update Database ---
    $stmt = $db->prepare("UPDATE products SET name = ?, description = ?, image = ? WHERE id = ?");
    $stmt->bind_param("sssi", $name, $description, $image_filename_to_update, $id);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Produk berhasil diperbarui.";
    } else {
        $_SESSION['error_message'] = "Gagal memperbarui data produk di database.";
    }
    $stmt->close();

    redirect(BASE_URL . 'admin/produk/index.php');

} else {
    // Jika bukan metode POST, tendang keluar
    redirect(BASE_URL . 'admin/produk/index.php');
}
?>
