<?php
// File: admin/produk/edit.php
// Form untuk mengedit produk yang sudah ada.

require_once __DIR__ . '/../../src/core/init.php';

// Proteksi halaman
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    $_SESSION['login_error'] = "Anda harus login untuk mengakses halaman ini.";
    redirect(BASE_URL . 'admin/login.php');
}

// Ambil ID dari URL
$id = $_GET['id'] ?? 0;
if ($id <= 0) {
    $_SESSION['error_message'] = "ID produk tidak valid.";
    redirect(BASE_URL . 'admin/produk/index.php');
}

// Ambil data produk dari database
$stmt = $db->prepare("SELECT id, name, description, image FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

if (!$product) {
    $_SESSION['error_message'] = "Produk tidak ditemukan.";
    redirect(BASE_URL . 'admin/produk/index.php');
}

$page_title = 'Edit Produk: ' . e($product['name']);

// Cek pesan error dari sesi jika ada
$error_message = $_SESSION['error_message'] ?? null;
unset($_SESSION['error_message']);

require_once __DIR__ . '/../templates/header.php';
?>

<div class="container mx-auto px-6 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit Produk</h1>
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

        <form action="proses_edit.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= e($product['id']) ?>">
            <input type="hidden" name="old_image" value="<?= e($product['image']) ?>">

            <!-- Nama Produk -->
            <div class="mb-4">
                <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Nama Produk:</label>
                <input type="text" id="name" name="name" required value="<?= e($product['name']) ?>"
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>

            <!-- Deskripsi -->
            <div class="mb-4">
                <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Deskripsi:</label>
                <textarea id="description" name="description" rows="5" required
                          class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"><?= e($product['description']) ?></textarea>
            </div>

            <!-- Gambar Produk -->
            <div class="mb-6">
                <label for="image" class="block text-gray-700 text-sm font-bold mb-2">Ganti Gambar Produk (Opsional):</label>
                <div class="flex items-center mb-2">
                    <img src="<?= BASE_URL ?>uploads/products/<?= e($product['image'] ?? 'default.png') ?>" alt="Current Image" class="w-24 h-24 object-cover rounded mr-4">
                    <p class="text-sm text-gray-600">Gambar saat ini: <?= e($product['image']) ?></p>
                </div>
                <input type="file" id="image" name="image" accept="image/png, image/jpeg, image/webp"
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengganti gambar. Format: PNG, JPG, WEBP. Maks: 2MB.</p>
            </div>

            <!-- Tombol Submit -->
            <div class="flex items-center justify-end">
                <button type="submit" class="bg-primary hover:bg-blue-900 text-white font-bold py-2 px-4 rounded-lg focus:outline-none focus:shadow-outline transition-colors">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<?php
require_once __DIR__ . '/../templates/footer.php';
?>
