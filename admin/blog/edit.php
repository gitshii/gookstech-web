<?php
// File: admin/blog/edit.php
// Form untuk mengedit artikel blog yang sudah ada.

require_once __DIR__ . '/../../src/core/init.php';

// Proteksi halaman
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    $_SESSION['login_error'] = "Anda harus login untuk mengakses halaman ini.";
    redirect(BASE_URL . 'admin/login.php');
}

// Ambil ID dari URL
$id = $_GET['id'] ?? 0;
if ($id <= 0) {
    redirect(BASE_URL . 'admin/blog/index.php');
}

// Ambil data artikel dari DB
$stmt = $db->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$article = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$article) {
    redirect(BASE_URL . 'admin/blog/index.php');
}

// Ambil foto galeri yang ada
$gallery_photos = $db->query("SELECT id, image_path FROM article_photos WHERE article_id = $id")->fetch_all(MYSQLI_ASSOC);

$page_title = 'Edit Artikel: ' . e($article['title']);
$error_message = $_SESSION['error_message'] ?? null;
unset($_SESSION['error_message']);

require_once __DIR__ . '/../templates/header.php';
?>

<div class="container mx-auto px-6 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit Artikel</h1>
        <a href="index.php" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <?php if ($error_message): ?>
            <div class="bg-red-100 border-red-400 text-red-700 px-4 py-3 rounded mb-4"><?= e($error_message) ?></div>
        <?php endif; ?>

        <form action="proses_edit.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= e($article['id']) ?>">
            <input type="hidden" name="old_main_image" value="<?= e($article['main_image']) ?>">

            <div class="mb-4">
                <label for="title" class="block text-sm font-bold">Judul Artikel</label>
                <input type="text" id="title" name="title" required value="<?= e($article['title']) ?>" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <div class="mb-4">
                <label for="author" class="block text-sm font-bold">Penulis</label>
                <input type="text" id="author" name="author" required value="<?= e($article['author']) ?>" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </div>

            <div class="mb-4">
                <label for="summary" class="block text-sm font-bold">Ringkasan</label>
                <textarea id="summary" name="summary" rows="3" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"><?= e($article['summary']) ?></textarea>
            </div>

            <div class="mb-4">
                <label for="content" class="block text-sm font-bold">Isi Lengkap</label>
                <textarea id="content" name="content" rows="15" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"><?= e($article['content']) ?></textarea>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-bold">Ganti Foto Utama (Opsional)</label>
                <img src="<?= BASE_URL ?>uploads/articles/<?= e($article['main_image']) ?>" class="w-32 h-32 object-cover rounded my-2">
                <input type="file" name="main_image" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-primary hover:file:bg-blue-100">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-bold mb-2">Kelola Foto Galeri</label>
                <?php if (!empty($gallery_photos)): ?>
                <p class="text-sm text-gray-600 mb-2">Centang untuk menghapus foto yang ada:</p>
                <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-4 mb-4">
                    <?php foreach ($gallery_photos as $photo): ?>
                    <div class="relative">
                        <img src="<?= BASE_URL ?>uploads/articles/<?= e($photo['image_path']) ?>" class="w-full h-24 object-cover rounded">
                        <input type="checkbox" name="delete_photos[]" value="<?= e($photo['id']) ?>" class="absolute top-1 right-1 h-5 w-5">
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <label class="block text-sm font-bold mt-4">Tambah Foto Galeri Baru (Opsional)</label>
                <input type="file" name="gallery_images[]" multiple class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-pink-50 file:text-secondary hover:file:bg-pink-100">
            </div>

            <div class="flex items-center justify-end">
                <button type="submit" class="bg-secondary hover:bg-pink-700 text-white font-bold py-2 px-4 rounded-lg">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<?php
require_once __DIR__ . '/../templates/footer.php';
?>
