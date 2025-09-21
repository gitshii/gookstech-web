<?php
// File: detail-produk.php
// Halaman untuk menampilkan detail satu produk dan variannya.

require_once __DIR__ . '/src/core/init.php';

// Nomor WhatsApp GooksTechnology (Bisa diubah di satu tempat)
define('WA_NUMBER', '6281234567890'); // Ganti dengan nomor asli

// Ambil ID produk dari URL, pastikan itu adalah integer
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    // Jika ID tidak valid, arahkan kembali ke halaman produk
    redirect(BASE_URL . 'produk.php');
}

// Query untuk mengambil detail produk
$stmt_product = $db->prepare("SELECT name, description, image FROM products WHERE id = ?");
$stmt_product->bind_param("i", $product_id);
$stmt_product->execute();
$result_product = $stmt_product->get_result();
$product = $result_product->fetch_assoc();

if (!$product) {
    // Jika produk tidak ditemukan, arahkan kembali
    redirect(BASE_URL . 'produk.php');
}

// Query untuk mengambil semua varian dari produk ini
$stmt_variants = $db->prepare("SELECT account_type, duration, price FROM product_variants WHERE product_id = ? ORDER BY price ASC");
$stmt_variants->bind_param("i", $product_id);
$stmt_variants->execute();
$result_variants = $stmt_variants->get_result();
$variants = $result_variants->fetch_all(MYSQLI_ASSOC);

// Mengatur variabel untuk template header
$page_title = e($product['name']);
$page_description = create_excerpt(e($product['description']), 30);

require_once __DIR__ . '/src/templates/header.php';
?>

<div class="container mx-auto px-6 py-8">
    <div class="bg-white rounded-lg shadow-xl p-6 md:p-10">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Product Image -->
            <div>
                <img src="<?= BASE_URL ?>uploads/products/<?= e($product['image'] ?? 'default.png') ?>" alt="<?= e($product['name']) ?>" class="w-full h-auto rounded-lg shadow-md">
            </div>

            <!-- Product Details -->
            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4"><?= e($product['name']) ?></h1>
                <div class="text-gray-700 leading-relaxed prose">
                    <?= nl2br(e($product['description'])) ?>
                </div>

                <div class="mt-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Pilih Varian & Harga</h2>

                    <?php if (empty($variants)): ?>
                        <p class="text-gray-500">Varian harga untuk produk ini belum tersedia.</p>
                    <?php else: ?>
                        <div class="overflow-x-auto">
                            <table class="min-w-full border border-gray-200 rounded-lg">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 uppercase">Tipe Akun</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 uppercase">Durasi</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600 uppercase">Harga</th>
                                        <th class="px-4 py-3 text-center text-sm font-semibold text-gray-600 uppercase">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php foreach ($variants as $variant): ?>
                                        <?php
                                            // Format pesan untuk WhatsApp
                                            $product_name_wa = rawurlencode($product['name']);
                                            $variant_type_wa = rawurlencode($variant['account_type']);
                                            $duration_wa = rawurlencode($variant['duration']);
                                            $message = "Halo, saya tertarik untuk membeli {$product_name_wa} - {$variant_type_wa} yang durasi {$duration_wa}. Apakah masih tersedia?";
                                            $whatsapp_link = "https://wa.me/" . WA_NUMBER . "?text=" . $message;
                                        ?>
                                        <tr>
                                            <td class="px-4 py-4 whitespace-nowrap text-gray-800"><?= e($variant['account_type']) ?></td>
                                            <td class="px-4 py-4 whitespace-nowrap text-gray-700"><?= e($variant['duration']) ?></td>
                                            <td class="px-4 py-4 whitespace-nowrap text-primary font-bold"><?= format_rupiah($variant['price']) ?></td>
                                            <td class="px-4 py-4 text-center">
                                                <a href="<?= $whatsapp_link ?>" target="_blank" class="inline-block bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded-lg transition-colors duration-300">
                                                    Beli Sekarang
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/src/templates/footer.php';
?>
