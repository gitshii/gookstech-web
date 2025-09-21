<?php
// File: src/core/functions.php
// Berisi fungsi-fungsi bantuan yang dapat digunakan di seluruh aplikasi.

/**
 * Escapes HTML untuk mencegah serangan XSS.
 *
 * @param string|null $string String yang akan di-escape.
 * @return string String yang sudah aman untuk ditampilkan di HTML.
 */
function e(?string $string): string
{
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Mengarahkan pengguna ke URL lain.
 *
 * @param string $url URL tujuan.
 * @return void
 */
function redirect(string $url): void
{
    header("Location: " . $url);
    exit();
}

/**
 * Memformat angka menjadi format mata uang Rupiah.
 *
 * @param float $number Angka yang akan diformat.
 * @return string Angka dalam format Rupiah (e.g., "Rp 150.000").
 */
function format_rupiah(float $number): string
{
    return 'Rp ' . number_format($number, 0, ',', '.');
}

/**
 * Membuat ringkasan (excerpt) dari sebuah teks.
 *
 * @param string $text Teks sumber.
 * @param int $limit Jumlah kata maksimal.
 * @param string $suffix Akhiran yang ditambahkan jika teks dipotong.
 * @return string Ringkasan teks.
 */
function create_excerpt(string $text, int $limit = 20, string $suffix = '...'): string
{
    $words = explode(' ', $text);
    if (count($words) > $limit) {
        return implode(' ', array_slice($words, 0, $limit)) . $suffix;
    }
    return $text;
}

/**
 * Fungsi untuk debugging, mencetak variabel dengan format yang mudah dibaca.
 *
 * @param mixed $variable Variabel yang akan di-debug.
 * @return void
 */
function debug_print($variable): void
{
    echo '<pre>';
    print_r($variable);
    echo '</pre>';
}
?>
