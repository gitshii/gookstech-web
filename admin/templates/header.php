<?php
// File: admin/templates/header.php
// Header template untuk semua halaman di panel admin.

// Pengecekan sesi harus sudah dilakukan di halaman yang memanggil header ini.
if (session_status() == PHP_SESSION_NONE) {
    // Jika init.php belum dipanggil, panggil sekarang
    require_once __DIR__ . '/../../src/core/init.php';
}

// Ambil username dari sesi, default ke 'Admin' jika tidak ada
$admin_username = $_SESSION['admin_username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title ?? 'Admin Panel') ?> - GooksTechnology</title>
    <link href="<?= BASE_URL ?>assets/css/style.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 font-sans">
    <div x-data="{ sidebarOpen: false }" class="flex h-screen bg-gray-200">
        <!-- Sidebar -->
        <aside
            class="fixed inset-y-0 left-0 z-30 w-64 bg-gray-800 text-white transform transition-transform duration-300 ease-in-out"
            :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}"
            @click.away="sidebarOpen = false"
        >
            <div class="flex items-center justify-center mt-8">
                <span class="text-white text-2xl font-semibold">GooksTech<span class="text-secondary">Admin</span></span>
            </div>
            <nav class="mt-10">
                <a class="flex items-center mt-4 py-2 px-6 text-gray-300 hover:bg-gray-700 hover:text-white" href="<?= BASE_URL ?>admin/index.php">
                    <span class="mx-3">Dashboard</span>
                </a>
                <!-- Menu sesuai permintaan -->
                <a class="flex items-center mt-4 py-2 px-6 text-gray-300 hover:bg-gray-700 hover:text-white" href="#">Manajemen Beranda</a>
                <a class="flex items-center mt-4 py-2 px-6 text-gray-300 hover:bg-gray-700 hover:text-white" href="#">Manajemen Layanan</a>
                <a class="flex items-center mt-4 py-2 px-6 text-gray-300 hover:bg-gray-700 hover:text-white" href="<?= BASE_URL ?>admin/produk/">Manajemen Produk</a>
                <a class="flex items-center mt-4 py-2 px-6 text-gray-300 hover:bg-gray-700 hover:text-white" href="#">Manajemen Portofolio</a>
                <a class="flex items-center mt-4 py-2 px-6 text-gray-300 hover:bg-gray-700 hover:text-white" href="#">Manajemen Testimoni</a>
                <a class="flex items-center mt-4 py-2 px-6 text-gray-300 hover:bg-gray-700 hover:text-white" href="<?= BASE_URL ?>admin/blog/">Manajemen Blog 🆕</a>
                <a class="flex items-center mt-4 py-2 px-6 text-gray-300 hover:bg-gray-700 hover:text-white" href="#">Manajemen Tentang Kami</a>
                <a class="flex items-center mt-4 py-2 px-6 text-gray-300 hover:bg-gray-700 hover:text-white" href="#">Manajemen Kontak</a>
                <a class="flex items-center mt-4 py-2 px-6 text-gray-300 hover:bg-gray-700 hover:text-white" href="#">Pengaturan Akun</a>
            </nav>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Bar -->
            <header class="flex justify-between items-center py-4 px-6 bg-white border-b-4 border-primary">
                <div class="flex items-center">
                    <button @click.prevent="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none lg:hidden">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 6H20M4 12H20M4 18H11Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>

                <div class="flex items-center">
                    <span class="mr-4">Halo, <?= e($admin_username) ?></span>
                    <a href="<?= BASE_URL ?>admin/logout.php" class="text-sm text-red-500 hover:underline">Logout</a>
                </div>
            </header>

            <!-- Main Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-200">
                <div class="p-6">
                    <!-- Konten halaman akan dimuat di sini -->
