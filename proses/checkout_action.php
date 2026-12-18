<?php
// proses/checkout_action.php
require_once "../config.php";
require_once "connect.php";
require_once "cek_akses.php";

header('Content-Type: application/json');

// Cek login
check_login();

$user_query = mysqli_query($conn, "SELECT level, id FROM tb_user WHERE username = '$_SESSION[username_turetcoffe]'");
$user_data = mysqli_fetch_array($user_query);
$user_level = $user_data['level'];
$user_id = $user_data['id'];

if (!cek_akses($user_level, 'checkout')) {
    echo json_encode(['success' => false, 'message' => 'Anda tidak memiliki izin checkout!']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] == 'checkout') {
    
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        echo json_encode(['success' => false, 'message' => 'Keranjang belanja kosong!']);
        exit();
    }
    
    $alamat = htmlentities($_POST['alamat']);
    $metode_pembayaran = isset($_POST['metode_pembayaran']) ? htmlentities($_POST['metode_pembayaran']) : 'cash';
    
    // Calculate total
    $total_harga = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total_harga += $item['harga'] * $item['qty'];
    }
    
    // Insert order - HAPUS id_customer
    $query = "INSERT INTO tb_pesanan (id_user, total_harga, status, status_progres, alamat_pengiriman, metode_pembayaran, tanggal_pesanan) 
              VALUES ($user_id, $total_harga, 'pending', 'dibuat', '$alamat', '$metode_pembayaran', NOW())";
    
    if (mysqli_query($conn, $query)) {
        $id_pesanan = mysqli_insert_id($conn);
        
        // Insert order details
        foreach ($_SESSION['cart'] as $item) {
            $subtotal = $item['harga'] * $item['qty'];
            $query_detail = "INSERT INTO tb_detail_pesanan (id_pesanan, id_produk, jumlah, harga_satuan, subtotal) 
                             VALUES ($id_pesanan, {$item['id_produk']}, {$item['qty']}, {$item['harga']}, $subtotal)";
            mysqli_query($conn, $query_detail);
            
            // Update stock for variant
            if (isset($item['id_varian']) && $item['id_varian'] > 0) {
                $update_stok = "UPDATE tb_produk_varian SET stok = stok - {$item['qty']} WHERE id_varian = {$item['id_varian']}";
                mysqli_query($conn, $update_stok);
            }
            
            // Update main product stock
            $update_main_stok = "UPDATE tb_produk SET stok = stok - {$item['qty']} WHERE id_produk = {$item['id_produk']}";
            mysqli_query($conn, $update_main_stok);
        }
        
        // Save order data for success page
        $_SESSION['last_order'] = [
            'id_pesanan' => $id_pesanan,
            'produk' => count($_SESSION['cart']) . ' item',
            'qty' => 1,
            'total' => $total_harga,
            'metode' => $metode_pembayaran,
            'alamat' => $alamat,
            'catatan' => ''
        ];
        
        // Clear cart
        unset($_SESSION['cart']);
        
        echo json_encode(['success' => true, 'message' => 'Pesanan berhasil dibuat!', 'id_pesanan' => $id_pesanan]);
        exit();
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal checkout: ' . mysqli_error($conn)]);
        exit();
    }
}

echo json_encode(['success' => false, 'message' => 'Aksi tidak valid']);
?>