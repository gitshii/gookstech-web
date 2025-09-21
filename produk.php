<?php
// File: produk.php
// Halaman untuk menampilkan semua produk digital.

require_once __DIR__ . '/src/core/init.php';

// Mengatur variabel untuk template header
$page_title = 'Produk Digital Premium';
$page_description = 'Jelajahi semua produk digital premium yang kami tawarkan.';

// Query untuk mengambil semua produk beserta harga varian terendah
// Ini memastikan kita bisa menampilkan "Mulai dari Rp. X"
$query = "
    SELECT
        p.id,
        p.name,
        p.image,
        MIN(pv.price) as min_price
    FROM
        products p
    LEFT JOIN
        product_variants pv ON p.id = pv.product_id
    GROUP BY
        p.id, p.name, p.image
    ORDER BY
        p.name ASC
";

$result = $db->query($query);
$products = $result->fetch_all(MYSQLI_ASSOC);

// Memasukkan template header
require_once __DIR__ . '/src/templates/header.php';
?>

<div class="container mx-auto px-6 py-8">
    <h1 class="text-3xl font-bold text-center text-gray-800 mb-2"><?= e($page_title) ?></h1>
    <p class="text-center text-gray-600 mb-10">Temukan produk yang Anda butuhkan dengan harga terbaik.</p>

    <?php if (empty($products)): ?>
        <div class="text-center py-16">
            <p class="text-xl text-gray-500">Belum ada produk yang tersedia saat ini.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            <?php foreach ($products as $product): ?>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden transform hover:scale-105 transition-transform duration-300">
                    <a href="detail-produk.php?id=<?= e($product['id']) ?>" class="block">
                        <img src="<?= BASE_URL ?>uploads/products/<?= e($product['image'] ?? 'default.png') ?>" alt="<?= e($product['name']) ?>" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <h2 class="text-xl font-bold text-gray-800 mb-2 truncate"><?= e($product['name']) ?></h2>

                            <?php if ($product['min_price']): ?>
                                <p class="text-gray-600">Mulai dari</p>
                                <p class="text-2xl font-bold text-primary"><?= format_rupiah($product['min_price']) ?></p>
                            <?php else: ?>
                                <p class="text-gray-600 mt-2">Harga belum tersedia</p>
                            <?php endif; ?>

                            <div class="mt-4 text-center">
                                <span class="w-full inline-block bg-secondary text-white font-semibold py-2 px-4 rounded-lg hover:bg-pink-700 transition-colors">
                                    Lihat Detail
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php
// Memasukkan template footer
require_once __DIR__ . '/src/templates/footer.php';
?>
