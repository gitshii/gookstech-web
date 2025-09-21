<?php
// File: admin/produk/varian.php
// Halaman untuk mengelola (CRUD) varian dari sebuah produk.

require_once __DIR__ . '/../../src/core/init.php';

// Proteksi halaman
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    $_SESSION['login_error'] = "Anda harus login untuk mengakses halaman ini.";
    redirect(BASE_URL . 'admin/login.php');
}

// Ambil product_id dari URL
$product_id = $_GET['product_id'] ?? 0;
if ($product_id <= 0) {
    $_SESSION['error_message'] = "ID produk tidak valid.";
    redirect(BASE_URL . 'admin/produk/index.php');
}

// --- LOGIKA PEMROSESAN FORM (CREATE, UPDATE, DELETE) ---
$action = $_POST['action'] ?? $_GET['action'] ?? 'view';

// Logika untuk Tambah Varian Baru
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $account_type = $_POST['account_type'];
    $duration = $_POST['duration'];
    $price = $_POST['price'];
    if (!empty($account_type) && !empty($duration) && !empty($price)) {
        $stmt = $db->prepare("INSERT INTO product_variants (product_id, account_type, duration, price) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("issd", $product_id, $account_type, $duration, $price);
        $stmt->execute();
        $_SESSION['success_message'] = 'Varian baru berhasil ditambahkan.';
    } else {
        $_SESSION['error_message'] = 'Semua field untuk varian baru wajib diisi.';
    }
    redirect(BASE_URL . "admin/produk/varian.php?product_id=$product_id");
}

// Logika untuk Hapus Varian
if ($action === 'delete' && isset($_GET['id'])) {
    $variant_id = (int)$_GET['id'];
    $stmt = $db->prepare("DELETE FROM product_variants WHERE id = ? AND product_id = ?");
    $stmt->bind_param("ii", $variant_id, $product_id);
    $stmt->execute();
    $_SESSION['success_message'] = 'Varian berhasil dihapus.';
    redirect(BASE_URL . "admin/produk/varian.php?product_id=$product_id");
}

// Logika untuk Update Varian
if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $variant_id = $_POST['variant_id'];
    $account_type = $_POST['account_type'];
    $duration = $_POST['duration'];
    $price = $_POST['price'];
    if (!empty($variant_id) && !empty($account_type) && !empty($duration) && !empty($price)) {
        $stmt = $db->prepare("UPDATE product_variants SET account_type = ?, duration = ?, price = ? WHERE id = ? AND product_id = ?");
        $stmt->bind_param("ssdii", $account_type, $duration, $price, $variant_id, $product_id);
        $stmt->execute();
        $_SESSION['success_message'] = 'Varian berhasil diperbarui.';
    } else {
        $_SESSION['error_message'] = 'Semua field untuk edit varian wajib diisi.';
    }
    redirect(BASE_URL . "admin/produk/varian.php?product_id=$product_id");
}


// --- LOGIKA PENGAMBILAN DATA UNTUK TAMPILAN ---
// Ambil data produk induk
$stmt_product = $db->prepare("SELECT name FROM products WHERE id = ?");
$stmt_product->bind_param("i", $product_id);
$stmt_product->execute();
$product = $stmt_product->get_result()->fetch_assoc();
if (!$product) {
    $_SESSION['error_message'] = "Produk tidak ditemukan.";
    redirect(BASE_URL . 'admin/produk/index.php');
}

// Ambil semua varian untuk produk ini
$variants = $db->query("SELECT * FROM product_variants WHERE product_id = $product_id ORDER BY price ASC")->fetch_all(MYSQLI_ASSOC);

// Ambil data varian yang akan di-edit jika mode 'edit'
$variant_to_edit = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $variant_id_to_edit = (int)$_GET['id'];
    $stmt_edit = $db->prepare("SELECT * FROM product_variants WHERE id = ? AND product_id = ?");
    $stmt_edit->bind_param("ii", $variant_id_to_edit, $product_id);
    $stmt_edit->execute();
    $variant_to_edit = $stmt_edit->get_result()->fetch_assoc();
}


$page_title = 'Kelola Varian: ' . e($product['name']);
require_once __DIR__ . '/../templates/header.php';

// Cek pesan dari sesi
$success_message = $_SESSION['success_message'] ?? null;
unset($_SESSION['success_message']);
$error_message = $_SESSION['error_message'] ?? null;
unset($_SESSION['error_message']);
?>

<div class="container mx-auto px-6 py-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Kelola Varian</h1>
            <p class="text-gray-600">Produk: <?= e($product['name']) ?></p>
        </div>
        <a href="index.php" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg transition-colors">
            &larr; Kembali ke Daftar Produk
        </a>
    </div>

    <?php if ($success_message): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert"><?= e($success_message) ?></div>
    <?php endif; ?>
    <?php if ($error_message): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert"><?= e($error_message) ?></div>
    <?php endif; ?>

    <!-- Form untuk Edit atau Tambah Varian -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-4">
            <?= $variant_to_edit ? 'Edit Varian' : 'Tambah Varian Baru' ?>
        </h2>
        <form action="varian.php?product_id=<?= $product_id ?>" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <input type="hidden" name="action" value="<?= $variant_to_edit ? 'update' : 'add' ?>">
            <?php if ($variant_to_edit): ?>
                <input type="hidden" name="variant_id" value="<?= e($variant_to_edit['id']) ?>">
            <?php endif; ?>

            <div>
                <label for="account_type" class="block text-sm font-medium text-gray-700">Tipe Akun</label>
                <input type="text" name="account_type" id="account_type" value="<?= e($variant_to_edit['account_type'] ?? '') ?>" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring-primary sm:text-sm">
            </div>
            <div>
                <label for="duration" class="block text-sm font-medium text-gray-700">Durasi</label>
                <input type="text" name="duration" id="duration" value="<?= e($variant_to_edit['duration'] ?? '') ?>" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring-primary sm:text-sm">
            </div>
            <div>
                <label for="price" class="block text-sm font-medium text-gray-700">Harga (Rp)</label>
                <input type="number" step="0.01" name="price" id="price" value="<?= e($variant_to_edit['price'] ?? '') ?>" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring-primary sm:text-sm">
            </div>
            <div>
                <button type="submit" class="w-full bg-primary hover:bg-blue-900 text-white font-bold py-2 px-4 rounded-lg transition-colors">
                    <?= $variant_to_edit ? 'Simpan Perubahan' : 'Tambah Varian' ?>
                </button>
                 <?php if ($variant_to_edit): ?>
                    <a href="varian.php?product_id=<?= $product_id ?>" class="w-full text-center block mt-2 text-sm text-gray-600 hover:underline">Batal Edit</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Varian -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <h2 class="text-xl font-bold text-gray-800 p-6">Daftar Varian Saat Ini</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipe Akun</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Durasi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (empty($variants)): ?>
                        <tr><td colspan="4" class="px-6 py-4 text-center text-gray-500">Belum ada varian untuk produk ini.</td></tr>
                    <?php else: ?>
                        <?php foreach ($variants as $variant): ?>
                            <tr>
                                <td class="px-6 py-4"><?= e($variant['account_type']) ?></td>
                                <td class="px-6 py-4"><?= e($variant['duration']) ?></td>
                                <td class="px-6 py-4"><?= format_rupiah($variant['price']) ?></td>
                                <td class="px-6 py-4 text-right text-sm font-medium">
                                    <a href="?product_id=<?= $product_id ?>&action=edit&id=<?= $variant['id'] ?>" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                    <a href="?product_id=<?= $product_id ?>&action=delete&id=<?= $variant['id'] ?>" class="text-red-600 hover:text-red-900" onclick="return confirm('Yakin ingin menghapus varian ini?')">Hapus</a>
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
