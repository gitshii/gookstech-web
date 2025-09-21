<?php
// File: src/templates/footer.php
// Footer template untuk halaman publik.
?>
    </main> <!-- End of main content -->

    <footer class="bg-gray-800 text-white mt-12">
        <div class="container mx-auto px-6 py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- About Section -->
                <div>
                    <h3 class="text-xl font-bold mb-4">GooksTechnology</h3>
                    <p class="text-gray-400">
                        Menyediakan solusi digital premium untuk kebutuhan hiburan dan produktivitas Anda.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-xl font-bold mb-4">Tautan Cepat</h3>
                    <ul class="space-y-2">
                        <li><a href="<?= BASE_URL ?>index.php" class="text-gray-400 hover:text-white transition">Beranda</a></li>
                        <li><a href="<?= BASE_URL ?>produk.php" class="text-gray-400 hover:text-white transition">Produk</a></li>
                        <li><a href="<?= BASE_URL ?>blog.php" class="text-gray-400 hover:text-white transition">Blog</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Kebijakan Privasi</a></li>
                    </ul>
                </div>

                <!-- Social Media -->
                <div>
                    <h3 class="text-xl font-bold mb-4">Ikuti Kami</h3>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition">
                            <!-- Heroicon: Globe Alt -->
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L8 12v1c0 1.1.9 2 2 2v2.93zM13 14v-4c0-1.1-.9-2-2-2h-1V5.07c3.95.49 7 3.85 7 7.93 0 .62-.08 1.21-.21 1.79L13 14z"></path></svg>
                        </a>
                        <!-- Add other social media icons here -->
                    </div>
                </div>
            </div>
            <div class="mt-8 border-t border-gray-700 pt-6 text-center text-gray-500">
                <p>&copy; <?= date('Y') ?> GooksTechnology. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>
