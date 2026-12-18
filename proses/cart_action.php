<?php
// proses/cart_action.php
require_once "../config.php";
require_once "connect.php";
require_once "cek_akses.php";

header('Content-Type: application/json');

// Cek login
check_login();

$user_query = mysqli_query($conn, "SELECT level FROM tb_user WHERE username = '$_SESSION[username_turetcoffe]'");
$user_data = mysqli_fetch_array($user_query);
$user_level = $user_data['level'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    // ADD TO CART
    if ($action == 'add_to_cart') {
        if (!cek_akses($user_level, 'cart')) {
            echo json_encode(['success' => false, 'message' => 'Anda tidak memiliki izin!']);
            exit();
        }
        
        $id_produk = intval($_POST['id_produk']);
        $id_varian = isset($_POST['id_varian']) ? intval($_POST['id_varian']) : 0;
        $id_user = intval($_POST['id_user']);
        $qty = intval($_POST['qty']);
        $catatan = isset($_POST['catatan']) ? htmlentities($_POST['catatan']) : '';
        $suhu = isset($_POST['suhu']) ? htmlentities($_POST['suhu']) : '';
        $gula = isset($_POST['gula']) ? htmlentities($_POST['gula']) : '';
        $id_customer = isset($_POST['id_customer']) ? intval($_POST['id_customer']) : 0;
        
        // Cek apakah produk aksesoris
        $cek_produk = mysqli_query($conn, "SELECT is_aksesoris FROM tb_produk WHERE id_produk = $id_produk");
        $produk_data = mysqli_fetch_array($cek_produk);
        $is_aksesoris = $produk_data && $produk_data['is_aksesoris'] == 1;
        
        if ($is_aksesoris) {
            $id_varian = 0;
        }
        
        // Get product details
        if ($id_varian > 0) {
            $query = "SELECT p.nama_produk, p.harga as harga_dasar, pv.varian_berat, pv.harga_tambahan, pv.stok 
                      FROM tb_produk p 
                      JOIN tb_produk_varian pv ON p.id_produk = pv.id_produk 
                      WHERE p.id_produk = $id_produk AND pv.id_varian = $id_varian";
            $result = mysqli_query($conn, $query);
            $item = mysqli_fetch_array($result);
            
            if (!$item) {
                echo json_encode(['success' => false, 'message' => 'Varian produk tidak ditemukan!']);
                exit();
            }
            
            $varian_nama = $item['varian_berat'];
            $harga = $item['harga_dasar'] + $item['harga_tambahan'];
            $stok = $item['stok'];
            $nama_produk = $item['nama_produk'];
        } else {
            $query = "SELECT nama_produk, harga, stok FROM tb_produk WHERE id_produk = $id_produk";
            $result = mysqli_query($conn, $query);
            $item = mysqli_fetch_array($result);
            
            if (!$item) {
                echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan!']);
                exit();
            }
            
            $varian_nama = $is_aksesoris ? 'Aksesoris' : 'Tanpa Varian';
            $harga = $item['harga'];
            $stok = $item['stok'];
            $nama_produk = $item['nama_produk'];
        }
        
        if ($stok < $qty) {
            echo json_encode(['success' => false, 'message' => 'Stok tidak mencukupi! Stok tersedia: ' . $stok]);
            exit();
        }
        
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        $cart_key = $id_produk . '_' . $id_varian . '_' . $id_user;
        
        if (isset($_SESSION['cart'][$cart_key])) {
            $new_qty = $_SESSION['cart'][$cart_key]['qty'] + $qty;
            if ($stok < $new_qty) {
                echo json_encode(['success' => false, 'message' => 'Total melebihi stok! Stok: ' . $stok]);
                exit();
            }
            $_SESSION['cart'][$cart_key]['qty'] = $new_qty;
        } else {
            $_SESSION['cart'][$cart_key] = [
                'id_produk' => $id_produk,
                'id_varian' => $id_varian,
                'id_user' => $id_user,
                'id_customer' => $id_customer,
                'nama_produk' => $nama_produk,
                'varian_berat' => $varian_nama,
                'harga' => $harga,
                'qty' => $qty,
                'stok' => $stok,
                'catatan' => $catatan,
                'suhu' => $suhu,
                'gula' => $gula,
                'is_aksesoris' => $is_aksesoris
            ];
        }
        
        echo json_encode(['success' => true, 'message' => 'Produk berhasil ditambahkan ke keranjang!']);
        exit();
    }
    
    // REMOVE FROM CART
    if ($action == 'remove') {
        $id_produk = intval($_POST['id_produk']);
        $id_varian = intval($_POST['id_varian']);
        $id_user = intval($_POST['id_user']);
        
        $cart_key = $id_produk . '_' . $id_varian . '_' . $id_user;
        
        if (isset($_SESSION['cart'][$cart_key])) {
            unset($_SESSION['cart'][$cart_key]);
            echo json_encode(['success' => true, 'message' => 'Item berhasil dihapus!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Item tidak ditemukan di keranjang']);
        }
        exit();
    }
}

echo json_encode(['success' => false, 'message' => 'Aksi tidak valid']);
?>