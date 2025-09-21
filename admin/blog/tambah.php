<?php
// File: admin/blog/tambah.php
// Form untuk menambah artikel blog baru.

require_once __DIR__ . '/../../src/core/init.php';

// Proteksi halaman
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    $_SESSION['login_error'] = "Anda harus login untuk mengakses halaman ini.";
    redirect(BASE_URL . 'admin/login.php');
}

$page_title = 'Tambah Artikel Baru';

// Cek pesan error dari sesi jika ada
$error_message = $_SESSION['error_message'] ?? null;
unset($_SESSION['error_message']);

require_once __DIR__ . '/../templates/header.php';
?>

<div class="container mx-auto px-6 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Tambah Artikel Baru</h1>
        <a href="index.php" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg transition-colors">
            &larr; Kembali ke Daftar Artikel
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <?php if ($error_message): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline"><?= e($error_message) ?></span>
            </div>
        <?php endif; ?>

        <form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
            <!-- Judul Artikel -->
            <div class="mb-4">
                <label for="title" class="block text-gray-700 text-sm font-bold mb-2">Judul Artikel:</label>
                <input type="text" id="title" name="title" required
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>

            <!-- Penulis -->
            <div class="mb-4">
                <label for="author" class="block text-gray-700 text-sm font-bold mb-2">Penulis:</label>
                <input type="text" id="author" name="author" required value="GooksTechnology"
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>

            <!-- Ringkasan -->
            <div class="mb-4">
                <label for="summary" class="block text-gray-700 text-sm font-bold mb-2">Ringkasan Singkat:</label>
                <textarea id="summary" name="summary" rows="3" required
                          class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
            </div>

            <!-- Konten Lengkap -->
            <div class="mb-4">
                <label for="content" class="block text-gray-700 text-sm font-bold mb-2">Isi Lengkap Artikel:</label>
                <textarea id="content" name="content" rows="15" required
                          class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
                <p class="text-xs text-gray-500 mt-1">Anda dapat menggunakan tag HTML dasar seperti &lt;b&gt;, &lt;i&gt;, &lt;p&gt;, &lt;br&gt;.</p>
            </div>

            <!-- Gambar Utama -->
            <div class="mb-6">
                <label for="main_image" class="block text-gray-700 text-sm font-bold mb-2">Foto Utama (Thumbnail):</label>
                <input type="file" id="main_image" name="main_image" accept="image/png, image/jpeg, image/webp" required
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <p class="text-xs text-gray-500 mt-1">Wajib. Format: PNG, JPG, WEBP. Maks: 2MB.</p>
            </div>

            <!-- Galeri Foto -->
            <div class="mb-6">
                <label for="gallery_images" class="block text-gray-700 text-sm font-bold mb-2">Foto Galeri (Bisa Pilih Banyak):</label>
                <input type="file" id="gallery_images" name="gallery_images[]" accept="image/png, image/jpeg, image/webp" multiple
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <p class="text-xs text-gray-500 mt-1">Opsional. Tahan Ctrl/Cmd untuk memilih beberapa foto. Maks 2MB per foto.</p>
            </div>


            <!-- Tombol Submit -->
            <div class="flex items-center justify-end">
                <button type="submit" class="bg-secondary hover:bg-pink-700 text-white font-bold py-2 px-4 rounded-lg focus:outline-none focus:shadow-outline transition-colors">
                    Publikasikan Artikel
                </button>
            </div>
        </form>
    </div>
</div>

<?php
require_once __DIR__ . '/../templates/footer.php';
?>
