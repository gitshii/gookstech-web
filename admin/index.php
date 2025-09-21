<?php
// File: admin/index.php
// Halaman dashboard utama untuk admin.

// Memulai sesi dan memuat file inisialisasi
// Ini harus menjadi baris pertama untuk memastikan pengecekan sesi berfungsi
require_once __DIR__ . '/../src/core/init.php';

// Pengecekan Sesi - Melindungi Halaman
// Jika sesi 'admin_logged_in' tidak ada atau tidak true,
// maka alihkan pengguna ke halaman login.
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Simpan pesan error di sesi untuk ditampilkan di halaman login
    $_SESSION['login_error'] = "Anda harus login untuk mengakses halaman admin.";
    redirect(BASE_URL . 'admin/login.php');
}

// Jika sudah login, ambil username dari sesi untuk ditampilkan
$username = $_SESSION['admin_username'] ?? 'Admin';

// Mengatur variabel untuk template
$page_title = 'Dashboard Admin';

// Memuat header admin
require_once __DIR__ . '/templates/header.php';
?>

<div class="container mx-auto px-6 py-8">
    <h1 class="text-3xl font-bold text-gray-800">Selamat Datang, <?= e($username) ?>!</h1>
    <p class="text-gray-600 mt-2">Ini adalah Dashboard Admin GooksTechnology. Gunakan navigasi di samping untuk mengelola konten website.</p>

    <div class="mt-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Card Statistik (Contoh) -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-bold text-gray-700">Total Produk</h2>
            <?php
                $product_count = $db->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
            ?>
            <p class="text-3xl font-bold text-primary mt-2"><?= $product_count ?></p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-bold text-gray-700">Total Artikel Blog</h2>
            <?php
                $article_count = $db->query("SELECT COUNT(*) as count FROM articles")->fetch_assoc()['count'];
            ?>
            <p class="text-3xl font-bold text-secondary mt-2"><?= $article_count ?></p>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-bold text-gray-700">Varian Produk</h2>
             <?php
                $variant_count = $db->query("SELECT COUNT(*) as count FROM product_variants")->fetch_assoc()['count'];
            ?>
            <p class="text-3xl font-bold text-green-600 mt-2"><?= $variant_count ?></p>
        </div>
    </div>

    <div class="mt-10 bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold text-gray-700 mb-4">Akses Cepat</h2>
        <div class="flex flex-wrap gap-4">
            <a href="<?= BASE_URL ?>admin/produk/" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                Kelola Produk
            </a>
            <a href="<?= BASE_URL ?>admin/blog/" class="bg-pink-500 hover:bg-pink-600 text-white font-bold py-2 px-4 rounded">
                Kelola Blog
            </a>
        </div>
    </div>
</div>

<?php
// Memuat footer admin
require_once __DIR__ . '/templates/footer.php';
?>
