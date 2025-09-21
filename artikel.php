<?php
// File: artikel.php
// Halaman untuk menampilkan satu artikel secara lengkap.

require_once __DIR__ . '/src/core/init.php';

// Ambil ID artikel dari URL, pastikan itu adalah integer
$article_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($article_id <= 0) {
    redirect(BASE_URL . 'blog.php');
}

// Query untuk mengambil detail artikel
$stmt_article = $db->prepare("SELECT title, content, author, main_image, publication_date FROM articles WHERE id = ?");
$stmt_article->bind_param("i", $article_id);
$stmt_article->execute();
$result_article = $stmt_article->get_result();
$article = $result_article->fetch_assoc();

if (!$article) {
    // Jika artikel tidak ditemukan, arahkan kembali
    redirect(BASE_URL . 'blog.php');
}

// Query untuk mengambil foto-foto galeri untuk artikel ini
$stmt_photos = $db->prepare("SELECT image_path FROM article_photos WHERE article_id = ?");
$stmt_photos->bind_param("i", $article_id);
$stmt_photos->execute();
$result_photos = $stmt_photos->get_result();
$photos = $result_photos->fetch_all(MYSQLI_ASSOC);

// Mengatur variabel untuk template header
$page_title = e($article['title']);
$page_description = create_excerpt(strip_tags($article['content']), 30);

require_once __DIR__ . '/src/templates/header.php';
?>

<div class="container mx-auto px-6 py-8">
    <article class="bg-white rounded-lg shadow-xl p-6 md:p-10 max-w-4xl mx-auto">
        <!-- Judul dan Meta -->
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4 leading-tight"><?= e($article['title']) ?></h1>
        <div class="text-sm text-gray-500 mb-6">
            <span>Ditulis oleh <strong><?= e($article['author']) ?></strong></span>
            <span class="mx-2">&bull;</span>
            <span>Dipublikasikan pada <?= date('d F Y', strtotime($article['publication_date'])) ?></span>
        </div>

        <!-- Gambar Utama -->
        <img src="<?= BASE_URL ?>uploads/articles/<?= e($article['main_image'] ?? 'default.png') ?>" alt="<?= e($article['title']) ?>" class="w-full h-auto rounded-lg shadow-md mb-8">

        <!-- Konten Artikel -->
        <div class="prose lg:prose-xl max-w-none text-gray-800 leading-relaxed">
            <?= $article['content'] // Tampilkan HTML dari editor, pastikan disanitasi saat menyimpan ?>
        </div>

        <!-- Galeri Foto -->
        <?php if (!empty($photos)): ?>
            <div class="mt-12 border-t pt-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Galeri Foto</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                    <?php foreach ($photos as $photo): ?>
                        <div class="overflow-hidden rounded-lg shadow-md">
                             <a href="<?= BASE_URL ?>uploads/articles/<?= e($photo['image_path']) ?>" target="_blank">
                                <img src="<?= BASE_URL ?>uploads/articles/<?= e($photo['image_path']) ?>" alt="Galeri foto untuk <?= e($article['title']) ?>" class="w-full h-full object-cover transform hover:scale-110 transition-transform duration-300">
                             </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Tombol Kembali -->
        <div class="mt-12 text-center">
            <a href="<?= BASE_URL ?>blog.php" class="inline-block bg-primary text-white font-semibold py-2 px-6 rounded-lg hover:bg-blue-900 transition-colors">
                &larr; Kembali ke Blog
            </a>
        </div>
    </article>
</div>

<?php
require_once __DIR__ . '/src/templates/footer.php';
?>
