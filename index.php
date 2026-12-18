<?php
// index.php
require_once "config.php";

// Ambil parameter x dari URL
$x = isset($_GET['x']) ? $_GET['x'] : '';

// Jika akses root atau home
if (empty($x) || $x == 'home') {
    // Cek login
    if (!isset($_SESSION['username_turetcoffe']) || empty($_SESSION['username_turetcoffe'])) {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        include "login.php";
        exit();
    }
    $page = "home.php";
    include "main.php";
    exit();
}

// Mapping halaman yang bisa diakses tanpa login
$public_pages = ['login'];

// Mapping halaman - HAPUS customer.php
$pages = [
    'menu' => 'menu.php',
    'order' => 'order.php',
    'user' => 'user.php',
    'report' => 'report.php',
    'login' => 'login.php',
    'logout' => 'proses/logout.php',
    'detail_produk' => 'detail_produk.php',
    'checkout_produk' => 'checkout_produk.php',
    'pesanan_sukses' => 'pesanan_sukses.php'
];

// Jika halaman public (login)
if (in_array($x, $public_pages)) {
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    include $pages[$x];
    exit();
}

// Cek login untuk halaman lainnya
check_login();

// Cek akses untuk halaman admin (user & report)
if (in_array($x, ['user', 'report'])) {
    if (!isset($_SESSION['level_turetcoffe']) || $_SESSION['level_turetcoffe'] != 1) {
        safe_redirect('/TuretCoffe/home');
    }
}

// Tentukan halaman yang akan dimuat
if (isset($pages[$x])) {
    $page = $pages[$x];
    
    if ($x == 'logout') {
        // Logout langsung di sini tanpa include untuk menghindari path issue
        session_unset();
        session_destroy();
        while (ob_get_level() > 0) { ob_end_clean(); }
        header('Location: /TuretCoffe/login');
        exit();
    }
    
    include "main.php";
} else {
    safe_redirect('/TuretCoffe/home');
}
?>