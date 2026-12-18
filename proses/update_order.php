<?php
// proses/update_order.php
require_once "../config.php";
require_once "connect.php";
require_once "cek_akses.php";

// Cek login
check_login();

// Ambil data user
$user_query = mysqli_query($conn, "SELECT level FROM tb_user WHERE username = '$_SESSION[username_turetcoffe]'");
$user_data = mysqli_fetch_array($user_query);
$user_level = $user_data['level'];

// Cek akses
if (!cek_akses($user_level, 'order_ubah_status')) {
    $_SESSION['message'] = "Anda tidak memiliki izin!";
    $_SESSION['message_type'] = "danger";
    safe_redirect('/TuretCoffe/order');
}

// Proses update
if (isset($_POST['id_pesanan'])) {
    $id_pesanan = intval($_POST['id_pesanan']);
    $status = isset($_POST['status']) ? htmlentities($_POST['status']) : '';
    $status_progres = isset($_POST['status_progres']) ? htmlentities($_POST['status_progres']) : '';
    
    // Validasi input
    $allowed_status = ['pending', 'proses', 'selesai', 'batal'];
    $allowed_progres = ['dibuat', 'diproses', 'selesai', 'diterima'];
    
    if (!in_array($status, $allowed_status)) {
        $_SESSION['message'] = "Status tidak valid!";
        $_SESSION['message_type'] = "danger";
        safe_redirect('/TuretCoffe/order');
    }
    
    if (!in_array($status_progres, $allowed_progres)) {
        $_SESSION['message'] = "Progres tidak valid!";
        $_SESSION['message_type'] = "danger";
        safe_redirect('/TuretCoffe/order');
    }
    
    $updates = [];
    if ($status) $updates[] = "status = '$status'";
    if ($status_progres) $updates[] = "status_progres = '$status_progres'";
    
    if (!empty($updates)) {
        $query = "UPDATE tb_pesanan SET " . implode(', ', $updates) . " WHERE id_pesanan = $id_pesanan";
        
        if (mysqli_query($conn, $query)) {
            $_SESSION['message'] = "✅ Status pesanan #$id_pesanan berhasil diupdate!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "❌ Gagal update: " . mysqli_error($conn);
            $_SESSION['message_type'] = "danger";
        }
    } else {
        $_SESSION['message'] = "Tidak ada perubahan!";
        $_SESSION['message_type'] = "warning";
    }
}

safe_redirect('/TuretCoffe/order');
?>