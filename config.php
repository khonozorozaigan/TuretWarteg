<?php
// config.php - File konfigurasi utama
// PASTIKAN INI DI-INCLUDE DI AWAL SEMUA FILE

// Cegah double include
if (defined('CONFIG_LOADED')) {
    return;
}
define('CONFIG_LOADED', true);

// Start session jika belum
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Bersihkan semua buffer yang mungkin ada
while (ob_get_level() > 0) {
    ob_end_clean();
}

// Mulai buffer baru
ob_start();

// Set timezone
date_default_timezone_set('Asia/Jakarta');

// Fungsi redirect yang aman
if (!function_exists('safe_redirect')) {
    function safe_redirect($url) {
        // Bersihkan semua buffer
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        header('Location: ' . $url);
        exit();
    }
}

// Fungsi untuk cek login
if (!function_exists('check_login')) {
    function check_login() {
        if (!isset($_SESSION['username_turetcoffe']) || empty($_SESSION['username_turetcoffe'])) {
            safe_redirect('/TuretCoffe/login');
        }
    }
}

// Fungsi untuk cek level admin
if (!function_exists('check_admin')) {
    function check_admin() {
        check_login();
        if (!isset($_SESSION['level_turetcoffe']) || $_SESSION['level_turetcoffe'] != 1) {
            safe_redirect('/TuretCoffe/home');
        }
    }
}

// Fungsi untuk get role label
if (!function_exists('get_role_label')) {
    function get_role_label($level) {
        $roles = [1 => 'Admin', 2 => 'Pelanggan'];
        return isset($roles[$level]) ? $roles[$level] : 'User';
    }
}

// Fungsi untuk get role badge - TANPA IKON & TANPA ANIMASI
if (!function_exists('get_role_badge')) {
    function get_role_badge($level) {
        $badges = [
            1 => '<span class="badge bg-danger" style="font-size:0.7rem;padding:3px 8px;border-radius:4px;">Admin</span>',
            2 => '<span class="badge bg-success" style="font-size:0.7rem;padding:3px 8px;border-radius:4px;">Pelanggan</span>'
        ];
        return isset($badges[$level]) ? $badges[$level] : '<span class="badge bg-secondary" style="font-size:0.7rem;padding:3px 8px;border-radius:4px;">User</span>';
    }
}
?>