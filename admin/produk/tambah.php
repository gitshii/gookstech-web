<?php
// File: admin/produk/tambah.php
// Form untuk menambah produk baru.

require_once __DIR__ . '/../../src/core/init.php';

// Proteksi halaman
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    $_SESSION['login_error'] = "Anda harus login untuk mengakses halaman ini.";
    redirect(BASE_URL . 'admin/login.php');
}

$page_title = 'Tambah Produk Baru';

// Cek pesan error dari sesi jika ada
$error_message = $_SESSION['error_message'] ?? null;
unset($_SESSION['error_message']);

require_once __DIR__ . '/../templates/header.php';
?>

<div class="container mx-auto px-6 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Tambah Produk Baru</h1>
        <a href="index.php" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg transition-colors">
            &larr; Kembali ke Daftar Produk
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <?php if ($error_message): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline"><?= e($error_message) ?></span>
            </div>
        <?php endif; ?>

        <form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
            <!-- Nama Produk -->
            <div class="mb-4">
                <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Nama Produk:</label>
                <input type="text" id="name" name="name" required
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>

            <!-- Deskripsi -->
            <div class="mb-4">
                <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Deskripsi:</label>
                <textarea id="description" name="description" rows="5" required
                          class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
            </div>

            <!-- Gambar Produk -->
            <div class="mb-6">
                <label for="image" class="block text-gray-700 text-sm font-bold mb-2">Gambar Produk:</label>
                <input type="file" id="image" name="image" accept="image/png, image/jpeg, image/webp" required
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <p class="text-xs text-gray-500 mt-1">Format yang didukung: PNG, JPG, WEBP. Ukuran maks: 2MB.</p>
            </div>

            <!-- Tombol Submit -->
            <div class="flex items-center justify-end">
                <button type="submit" class="bg-primary hover:bg-blue-900 text-white font-bold py-2 px-4 rounded-lg focus:outline-none focus:shadow-outline transition-colors">
                    Simpan Produk
                </button>
            </div>
        </form>
    </div>
</div>

<?php
require_once __DIR__ . '/../templates/footer.php';
?>
