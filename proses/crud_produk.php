<?php
// proses/crud_produk.php
require_once "../config.php";
require_once "connect.php";
require_once "cek_akses.php";

// Cek login
check_login();

// Get user level
$user_query = mysqli_query($conn, "SELECT level FROM tb_user WHERE username = '$_SESSION[username_turetcoffe]'");
$user_data = mysqli_fetch_array($user_query);
$user_level = $user_data['level'];

// CRUD Operations
if (isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // ============================================
    // CREATE - Add Product (Hanya Admin)
    // ============================================
    if ($action == 'add') {
        if (!cek_akses($user_level, 'menu_tambah')) {
            $_SESSION['message'] = "Anda tidak memiliki izin untuk menambah produk!";
            $_SESSION['message_type'] = "danger";
            safe_redirect('/TuretCoffe/menu');
        }
        
        $nama_produk = htmlentities($_POST['nama_produk']);
        $id_kategori = isset($_POST['id_kategori']) && $_POST['id_kategori'] != '' ? intval($_POST['id_kategori']) : 'NULL';
        $harga = intval($_POST['harga']);
        $stok = intval($_POST['stok']);
        $deskripsi = htmlentities($_POST['deskripsi']);
        $is_aksesoris = isset($_POST['is_aksesoris']) ? intval($_POST['is_aksesoris']) : 0;
        
        // Handle image upload
        $gambar = '';
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
            $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
            $gambar = 'produk_' . time() . '.' . $ext;
            $upload_path = '../gambar/' . $gambar;
            
            // Create directory if not exists
            if (!file_exists('../gambar/')) {
                mkdir('../gambar/', 0777, true);
            }
            
            move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_path);
        }
        
        $query = "INSERT INTO tb_produk (nama_produk, id_kategori, harga, stok, deskripsi, gambar, is_aksesoris) 
                  VALUES ('$nama_produk', $id_kategori, $harga, $stok, '$deskripsi', '$gambar', $is_aksesoris)";
        
        if (mysqli_query($conn, $query)) {
            $id_produk = mysqli_insert_id($conn);
            
            // Insert variants if any (hanya untuk produk non-aksesoris)
            if ($is_aksesoris == 0 && isset($_POST['varian_berat']) && is_array($_POST['varian_berat'])) {
                foreach ($_POST['varian_berat'] as $index => $varian_berat) {
                    if (!empty($varian_berat)) {
                        $harga_tambahan = isset($_POST['harga_tambahan'][$index]) ? intval($_POST['harga_tambahan'][$index]) : 0;
                        $stok_varian = isset($_POST['stok_varian'][$index]) ? intval($_POST['stok_varian'][$index]) : 0;
                        
                        $query_varian = "INSERT INTO tb_produk_varian (id_produk, varian_berat, harga_tambahan, stok) 
                                         VALUES ($id_produk, '" . mysqli_real_escape_string($conn, $varian_berat) . "', $harga_tambahan, $stok_varian)";
                        mysqli_query($conn, $query_varian);
                    }
                }
            }
            
            $_SESSION['message'] = "Produk berhasil ditambahkan!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Gagal menambahkan produk: " . mysqli_error($conn);
            $_SESSION['message_type'] = "danger";
        }
        safe_redirect('/TuretCoffe/menu');
    }
    
    // ============================================
    // UPDATE - Edit Product (Hanya Admin)
    // ============================================
    elseif ($action == 'edit') {
        if (!cek_akses($user_level, 'menu_edit')) {
            $_SESSION['message'] = "Anda tidak memiliki izin untuk mengedit produk!";
            $_SESSION['message_type'] = "danger";
            safe_redirect('/TuretCoffe/menu');
        }
        
        $id_produk = intval($_POST['id_produk']);
        $nama_produk = htmlentities($_POST['nama_produk']);
        $id_kategori = isset($_POST['id_kategori']) && $_POST['id_kategori'] != '' ? intval($_POST['id_kategori']) : 'NULL';
        $harga = intval($_POST['harga']);
        $stok = intval($_POST['stok']);
        $deskripsi = htmlentities($_POST['deskripsi']);
        $is_aksesoris = isset($_POST['is_aksesoris']) ? intval($_POST['is_aksesoris']) : 0;
        
        $update_gambar = "";
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
            $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
            $gambar = 'produk_' . time() . '.' . $ext;
            $upload_path = '../gambar/' . $gambar;
            
            // Create directory if not exists
            if (!file_exists('../gambar/')) {
                mkdir('../gambar/', 0777, true);
            }
            
            move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_path);
            $update_gambar = ", gambar = '$gambar'";
        }
        
        $query = "UPDATE tb_produk SET 
                  nama_produk = '$nama_produk',
                  id_kategori = $id_kategori,
                  harga = $harga,
                  stok = $stok,
                  deskripsi = '$deskripsi',
                  is_aksesoris = $is_aksesoris
                  $update_gambar
                  WHERE id_produk = $id_produk";
        
        if (mysqli_query($conn, $query)) {
            // Update variants - delete old and insert new (hanya untuk non-aksesoris)
            mysqli_query($conn, "DELETE FROM tb_produk_varian WHERE id_produk = $id_produk");
            
            if ($is_aksesoris == 0 && isset($_POST['varian_berat']) && is_array($_POST['varian_berat'])) {
                foreach ($_POST['varian_berat'] as $index => $varian_berat) {
                    if (!empty($varian_berat)) {
                        $harga_tambahan = isset($_POST['harga_tambahan'][$index]) ? intval($_POST['harga_tambahan'][$index]) : 0;
                        $stok_varian = isset($_POST['stok_varian'][$index]) ? intval($_POST['stok_varian'][$index]) : 0;
                        
                        $query_varian = "INSERT INTO tb_produk_varian (id_produk, varian_berat, harga_tambahan, stok) 
                                         VALUES ($id_produk, '" . mysqli_real_escape_string($conn, $varian_berat) . "', $harga_tambahan, $stok_varian)";
                        mysqli_query($conn, $query_varian);
                    }
                }
            }
            
            $_SESSION['message'] = "Produk berhasil diupdate!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Gagal update produk: " . mysqli_error($conn);
            $_SESSION['message_type'] = "danger";
        }
        safe_redirect('/TuretCoffe/menu');
    }
    
    // ============================================
    // DELETE - Delete Product (Hanya Admin)
    // ============================================
    elseif ($action == 'delete') {
        if (!cek_akses($user_level, 'menu_hapus')) {
            $_SESSION['message'] = "Anda tidak memiliki izin untuk menghapus produk!";
            $_SESSION['message_type'] = "danger";
            safe_redirect('/TuretCoffe/menu');
        }
        
        $id_produk = intval($_POST['id_produk']);
        
        // Delete variants first
        mysqli_query($conn, "DELETE FROM tb_produk_varian WHERE id_produk = $id_produk");
        
        $query = "DELETE FROM tb_produk WHERE id_produk = $id_produk";
        
        if (mysqli_query($conn, $query)) {
            $_SESSION['message'] = "Produk berhasil dihapus!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Gagal hapus produk: " . mysqli_error($conn);
            $_SESSION['message_type'] = "danger";
        }
        safe_redirect('/TuretCoffe/menu');
    }
    
    // ============================================
    // ADD CATEGORY (Hanya Admin)
    // ============================================
    elseif ($action == 'add_category') {
        if (!cek_akses($user_level, 'menu_tambah')) {
            $_SESSION['message'] = "Anda tidak memiliki izin untuk menambah kategori!";
            $_SESSION['message_type'] = "danger";
            safe_redirect('/TuretCoffe/menu');
        }
        
        $nama_kategori = htmlentities($_POST['nama_kategori']);
        $deskripsi = htmlentities($_POST['deskripsi']);
        
        $query = "INSERT INTO tb_kategori (nama_kategori, deskripsi) VALUES ('$nama_kategori', '$deskripsi')";
        if (mysqli_query($conn, $query)) {
            $_SESSION['message'] = "Kategori berhasil ditambahkan!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Gagal menambahkan kategori: " . mysqli_error($conn);
            $_SESSION['message_type'] = "danger";
        }
        safe_redirect('/TuretCoffe/menu');
    }
    
    // ============================================
    // DELETE CATEGORY (Hanya Admin)
    // ============================================
    elseif ($action == 'delete_category') {
        if (!cek_akses($user_level, 'menu_tambah')) {
            $_SESSION['message'] = "Anda tidak memiliki izin untuk menghapus kategori!";
            $_SESSION['message_type'] = "danger";
            safe_redirect('/TuretCoffe/menu');
        }
        
        $id_kategori = intval($_POST['id_kategori']);
        $query = "DELETE FROM tb_kategori WHERE id_kategori = $id_kategori";
        if (mysqli_query($conn, $query)) {
            $_SESSION['message'] = "Kategori berhasil dihapus!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Gagal hapus kategori: " . mysqli_error($conn);
            $_SESSION['message_type'] = "danger";
        }
        safe_redirect('/TuretCoffe/menu');
    }
    
    // ============================================
    // DELETE ORDER (Hanya Admin)
    // ============================================
    elseif ($action == 'delete_order') {
        if (!cek_akses($user_level, 'order_hapus')) {
            $_SESSION['message'] = "Anda tidak memiliki izin untuk menghapus pesanan!";
            $_SESSION['message_type'] = "danger";
            safe_redirect('/TuretCoffe/order');
        }
        
        $id_pesanan = intval($_POST['id_pesanan']);
        
        // Hapus detail pesanan dulu
        mysqli_query($conn, "DELETE FROM tb_detail_pesanan WHERE id_pesanan = $id_pesanan");
        
        // Hapus pesanan
        $query = "DELETE FROM tb_pesanan WHERE id_pesanan = $id_pesanan";
        
        if (mysqli_query($conn, $query)) {
            $_SESSION['message'] = "Pesanan #$id_pesanan berhasil dihapus!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Gagal hapus pesanan: " . mysqli_error($conn);
            $_SESSION['message_type'] = "danger";
        }
        safe_redirect('/TuretCoffe/order');
    }
    
    // ============================================
    // UPDATE ORDER STATUS (Admin & Dapur)
    // ============================================
    elseif ($action == 'update_order_status') {
        if (!cek_akses($user_level, 'order_ubah_status')) {
            $_SESSION['message'] = "Anda tidak memiliki izin untuk mengubah status pesanan!";
            $_SESSION['message_type'] = "danger";
            safe_redirect('/TuretCoffe/order');
        }
        
        $id_pesanan = intval($_POST['id_pesanan']);
        $status = htmlentities($_POST['status']);
        $status_progres = isset($_POST['status_progres']) ? htmlentities($_POST['status_progres']) : '';
        
        // Validasi status
        $allowed_status = ['pending', 'proses', 'selesai', 'batal'];
        $allowed_progres = ['dibuat', 'diproses', 'selesai', 'diterima'];
        
        if (!in_array($status, $allowed_status)) {
            $_SESSION['message'] = "Status tidak valid!";
            $_SESSION['message_type'] = "danger";
            safe_redirect('/TuretCoffe/order');
        }
        
        if ($status_progres && !in_array($status_progres, $allowed_progres)) {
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
                $_SESSION['message'] = "❌ Gagal update status: " . mysqli_error($conn);
                $_SESSION['message_type'] = "danger";
            }
        } else {
            $_SESSION['message'] = "Tidak ada perubahan!";
            $_SESSION['message_type'] = "warning";
        }
        safe_redirect('/TuretCoffe/order');
    }
    
    // ============================================
    // CHECKOUT (Admin, Kasir, Pelayan)
    // ============================================
    elseif ($action == 'checkout') {
        if (!cek_akses($user_level, 'checkout')) {
            $_SESSION['message'] = "Anda tidak memiliki izin untuk checkout!";
            $_SESSION['message_type'] = "danger";
            safe_redirect('/TuretCoffe/order');
        }
        
        if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            $_SESSION['message'] = "Keranjang belanja kosong!";
            $_SESSION['message_type'] = "warning";
            safe_redirect('/TuretCoffe/order');
        }
        
        // Calculate total
        $total_harga = 0;
        foreach ($_SESSION['cart'] as $item) {
            $total_harga += $item['harga'] * $item['qty'];
        }
        
        $alamat = htmlentities($_POST['alamat']);
        $metode_pembayaran = isset($_POST['metode_pembayaran']) ? htmlentities($_POST['metode_pembayaran']) : 'cash';
        
        // Get user ID
        $user_query2 = mysqli_query($conn, "SELECT id FROM tb_user WHERE username = '$_SESSION[username_turetcoffe]'");
        $user_data2 = mysqli_fetch_array($user_query2);
        $id_user = $user_data2['id'];
        
        // Insert order
        $query = "INSERT INTO tb_pesanan (id_user, total_harga, status, status_progres, alamat_pengiriman, metode_pembayaran) 
                  VALUES ($id_user, $total_harga, 'pending', 'dibuat', '$alamat', '$metode_pembayaran')";
        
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
            
            // Save to session for success page
            $_SESSION['last_order'] = [
                'id_pesanan' => $id_pesanan,
                'produk' => count($_SESSION['cart']) . ' item',
                'qty' => 1,
                'total' => $total_harga,
                'metode' => $metode_pembayaran,
                'alamat' => $alamat,
                'catatan' => ''
            ];
            
            unset($_SESSION['cart']);
            $_SESSION['message'] = "✅ Pesanan #$id_pesanan berhasil dibuat!";
            $_SESSION['message_type'] = "success";
            safe_redirect('/TuretCoffe/pesanan_sukses');
        } else {
            $_SESSION['message'] = "❌ Gagal checkout: " . mysqli_error($conn);
            $_SESSION['message_type'] = "danger";
            safe_redirect('/TuretCoffe/order');
        }
    }
}

// If no action is set, redirect back
safe_redirect('/TuretCoffe/home');
?>