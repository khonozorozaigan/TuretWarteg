<?php
// proses/logout.php
// FIX: Gunakan dirname(__DIR__) agar path benar saat dipanggil via include dari index.php
if (!defined('CONFIG_LOADED')) {
    require_once dirname(__DIR__) . "/config.php";
}

session_unset();
session_destroy();

while (ob_get_level() > 0) {
    ob_end_clean();
}

header('Location: /TuretCoffe/login');
exit();
?>
