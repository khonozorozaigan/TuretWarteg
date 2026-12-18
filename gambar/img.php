<?php
// img.php - Serve gambar produk, handle spasi dan underscore
$nama = isset($_GET['f']) ? basename($_GET['f']) : '';
if (empty($nama)) { http_response_code(404); exit; }

$folder = __DIR__ . '/';

// Coba nama asli dulu
$path = $folder . $nama;

// Kalau tidak ada, coba versi underscore
if (!file_exists($path)) {
    $path = $folder . str_replace(' ', '_', $nama);
}
// Kalau masih tidak ada, coba versi spasi
if (!file_exists($path)) {
    $path = $folder . str_replace('_', ' ', $nama);
}

if (!file_exists($path)) { http_response_code(404); exit; }

$ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
$mime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif', 'webp' => 'image/webp'];
header('Content-Type: ' . ($mime[$ext] ?? 'image/jpeg'));
header('Cache-Control: max-age=86400');
readfile($path);
exit;
