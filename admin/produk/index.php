<?php
// File: admin/produk/index.php
// Halaman utama untuk manajemen produk.

require_once __DIR__ . '/../../src/core/init.php';

// Proteksi halaman
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    $_SESSION['login_error'] = "Anda harus login untuk mengakses halaman ini.";
    redirect(BASE_URL . 'admin/login.php');
}

$page_title = 'Manajemen Produk';

// Query untuk mengambil semua produk
$query = "SELECT id, name, image FROM products ORDER BY id DESC";
$result = $db->query($query);
$products = $result->fetch_all(MYSQLI_ASSOC);

// Cek pesan sukses dari sesi (misal setelah tambah/edit/hapus)
$success_message = $_SESSION['success_message'] ?? null;
unset($_SESSION['success_message']);

require_once __DIR__ . '/../templates/header.php';
?>

<div class="container mx-auto px-6 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Manajemen Produk</h1>
        <a href="tambah.php" class="bg-primary hover:bg-blue-900 text-white font-bold py-2 px-4 rounded-lg transition-colors">
            + Tambah Produk Baru
        </a>
    </div>

    <?php if ($success_message): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?= e($success_message) ?></span>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Produk</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="3" class="px-6 py-4 text-center text-gray-500">
                                Belum ada produk. Silakan tambah produk baru.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <img src="<?= BASE_URL ?>uploads/products/<?= e($product['image'] ?? 'default.png') ?>" alt="<?= e($product['name']) ?>" class="w-16 h-16 object-cover rounded">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900"><?= e($product['name']) ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="varian.php?product_id=<?= e($product['id']) ?>" class="text-green-600 hover:text-green-900 mr-3">Kelola Varian</a>
                                    <a href="edit.php?id=<?= e($product['id']) ?>" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                    <a href="hapus.php?id=<?= e($product['id']) ?>" class="text-red-600 hover:text-red-900" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini? Ini juga akan menghapus semua variannya.')">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/../templates/footer.php';
?>
