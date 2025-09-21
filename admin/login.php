<?php
// File: admin/login.php
// Halaman form login untuk admin.

require_once __DIR__ . '/../src/core/init.php';

// Jika admin sudah login, jangan tampilkan halaman login lagi,
// alihkan langsung ke dashboard.
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    redirect(BASE_URL . 'admin/index.php');
}

$page_title = 'Admin Login';

// Ambil pesan error dari sesi jika ada
$error_message = $_SESSION['login_error'] ?? null;
// Hapus pesan error dari sesi setelah diambil agar tidak muncul lagi
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?> - GooksTechnology</title>
    <link href="<?= BASE_URL ?>assets/css/style.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-light-gray font-sans">

    <div class="flex items-center justify-center min-h-screen">
        <div class="w-full max-w-md p-8 space-y-6 bg-white rounded-lg shadow-md">
            <div class="text-center">
                <h1 class="text-3xl font-bold text-primary">Admin Login</h1>
                <p class="text-gray-500">Selamat datang kembali!</p>
            </div>

            <?php if ($error_message): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline"><?= e($error_message) ?></span>
                </div>
            <?php endif; ?>

            <form class="space-y-6" action="proses_login.php" method="POST">
                <div>
                    <label for="username" class="text-sm font-bold text-gray-600 block">Username</label>
                    <input type="text" id="username" name="username" required
                           class="w-full p-3 mt-1 text-gray-800 bg-gray-100 border border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                </div>
                <div>
                    <label for="password" class="text-sm font-bold text-gray-600 block">Password</label>
                    <input type="password" id="password" name="password" required
                           class="w-full p-3 mt-1 text-gray-800 bg-gray-100 border border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                </div>
                <div>
                    <button type="submit"
                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors">
                        Login
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
