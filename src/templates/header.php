<?php
// File: src/templates/header.php
// Header template untuk halaman publik.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// File init.php harus di-include di halaman utama sebelum header ini
// require_once __DIR__ . '/../core/init.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title ?? 'GooksTechnology') ?></title>
    <meta name="description" content="<?= e($page_description ?? 'Selamat datang di GooksTechnology.') ?>">

    <!-- Tailwind CSS -->
    <link href="<?= BASE_URL ?>assets/css/style.css" rel="stylesheet">

    <!-- Google Fonts (Inter) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Alpine.js for interactivity -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-light-gray text-gray-800">
    <header class="bg-white shadow-md sticky top-0 z-50" x-data="{ open: false }">
        <nav class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="text-2xl font-bold text-primary">
                    <a href="<?= BASE_URL ?>">GooksTech</a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="<?= BASE_URL ?>index.php" class="text-gray-600 hover:text-primary transition">Beranda</a>
                    <a href="<?= BASE_URL ?>produk.php" class="text-gray-600 hover:text-primary transition">Produk</a>
                    <a href="<?= BASE_URL ?>blog.php" class="text-gray-600 hover:text-primary transition">Blog</a>
                    <a href="#" class="text-gray-600 hover:text-primary transition">Tentang Kami</a>
                    <a href="#" class="text-gray-600 hover:text-primary transition">Kontak</a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button @click="open = !open" class="text-gray-600 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path :class="{'hidden': open, 'inline-flex': !open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                            <path :class="{'hidden': !open, 'inline-flex': open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div x-show="open" @click.away="open = false" class="md:hidden mt-4" x-transition>
                <a href="<?= BASE_URL ?>index.php" class="block py-2 px-4 text-sm text-gray-600 hover:bg-gray-200 rounded">Beranda</a>
                <a href="<?= BASE_URL ?>produk.php" class="block py-2 px-4 text-sm text-gray-600 hover:bg-gray-200 rounded">Produk</a>
                <a href="<?= BASE_URL ?>blog.php" class="block py-2 px-4 text-sm text-gray-600 hover:bg-gray-200 rounded">Blog</a>
                <a href="#" class="block py-2 px-4 text-sm text-gray-600 hover:bg-gray-200 rounded">Tentang Kami</a>
                <a href="#" class="block py-2 px-4 text-sm text-gray-600 hover:bg-gray-200 rounded">Kontak</a>
            </div>
        </nav>
    </header>

    <main class="container mx-auto px-6 py-8">
