<?php
// File: blog.php
// Halaman untuk menampilkan semua artikel blog.

require_once __DIR__ . '/src/core/init.php';

// Mengatur variabel untuk template header
$page_title = 'Blog & Berita GooksTechnology';
$page_description = 'Baca artikel, berita, dan update terbaru dari kami.';

// Query untuk mengambil semua artikel, diurutkan dari yang terbaru
$query = "
    SELECT
        id,
        title,
        summary,
        main_image,
        publication_date
    FROM
        articles
    ORDER BY
        publication_date DESC
";

$result = $db->query($query);
$articles = $result->fetch_all(MYSQLI_ASSOC);

// Memasukkan template header
require_once __DIR__ . '/src/templates/header.php';
?>

<div class="container mx-auto px-6 py-8">
    <h1 class="text-3xl font-bold text-center text-gray-800 mb-2"><?= e($page_title) ?></h1>
    <p class="text-center text-gray-600 mb-10">Wawasan, tutorial, dan berita terbaru dari dunia digital.</p>

    <?php if (empty($articles)): ?>
        <div class="text-center py-16">
            <p class="text-xl text-gray-500">Belum ada artikel yang dipublikasikan.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($articles as $article): ?>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col transform hover:scale-105 transition-transform duration-300">
                    <a href="artikel.php?id=<?= e($article['id']) ?>" class="block">
                        <img src="<?= BASE_URL ?>uploads/articles/<?= e($article['main_image'] ?? 'default.png') ?>" alt="<?= e($article['title']) ?>" class="w-full h-56 object-cover">
                    </a>
                    <div class="p-6 flex-grow flex flex-col">
                        <h2 class="text-xl font-bold text-gray-800 mb-2">
                            <a href="artikel.php?id=<?= e($article['id']) ?>" class="hover:text-primary transition-colors"><?= e($article['title']) ?></a>
                        </h2>
                        <p class="text-gray-600 flex-grow">
                            <?= e(create_excerpt($article['summary'], 25)) ?>
                        </p>
                        <div class="mt-4 text-sm text-gray-500">
                            <span><?= date('d F Y', strtotime($article['publication_date'])) ?></span>
                        </div>
                        <a href="artikel.php?id=<?= e($article['id']) ?>" class="mt-4 inline-block text-primary font-semibold hover:underline">
                            Baca Selengkapnya &rarr;
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php
// Memasukkan template footer
require_once __DIR__ . '/src/templates/footer.php';
?>
