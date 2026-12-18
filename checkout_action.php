<?php
// proses/checkout_action.php
require_once "../config.php";
require_once "connect.php";
require_once "cek_akses.php";

// Cek login
check_login();

$user_query = mysqli_query($conn, "SELECT level, id FROM tb_user WHERE username = '$_SESSION[username_turetcoffe]'");
$user_data = mysqli_fetch_array($user_query);
$user_level = $user_data['level'];
$user_id    = $user_data['id'];

if (!cek_akses($user_level, 'checkout')) {
    $_SESSION['message']      = "Anda tidak memiliki izin checkout!";
    $_SESSION['message_type'] = "danger";
    safe_redirect('/TuretCoffe/order');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] == 'checkout') {

    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        $_SESSION['message']      = "Keranjang belanja kosong!";
        $_SESSION['message_type'] = "danger";
        safe_redirect('/TuretCoffe/order');
    }

    $alamat            = htmlentities(trim($_POST['alamat'] ?? ''));
    $metode_pembayaran = htmlentities($_POST['metode_pembayaran'] ?? 'cash');

    if (empty($alamat)) {
        $_SESSION['message']      = "Alamat pengiriman tidak boleh kosong!";
        $_SESSION['message_type'] = "danger";
        safe_redirect('/TuretCoffe/order');
    }

    // Hitung total
    $total_harga = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total_harga += $item['harga'] * $item['qty'];
    }

    // Insert order
    $query = "INSERT INTO tb_pesanan (id_user, total_harga, status, status_progres, alamat_pengiriman, metode_pembayaran, tanggal_pesanan)
              VALUES ($user_id, $total_harga, 'pending', 'dibuat', '$alamat', '$metode_pembayaran', NOW())";

    if (mysqli_query($conn, $query)) {
        $id_pesanan = mysqli_insert_id($conn);

        // Insert detail + kurangi stok
        $item_names = [];
        foreach ($_SESSION['cart'] as $item) {
            $subtotal     = $item['harga'] * $item['qty'];
            $query_detail = "INSERT INTO tb_detail_pesanan (id_pesanan, id_produk, jumlah, harga_satuan, subtotal)
                             VALUES ($id_pesanan, {$item['id_produk']}, {$item['qty']}, {$item['harga']}, $subtotal)";
            mysqli_query($conn, $query_detail);

            if (isset($item['id_varian']) && $item['id_varian'] > 0) {
                mysqli_query($conn, "UPDATE tb_produk_varian SET stok = stok - {$item['qty']} WHERE id_varian = {$item['id_varian']}");
            }
            mysqli_query($conn, "UPDATE tb_produk SET stok = stok - {$item['qty']} WHERE id_produk = {$item['id_produk']}");

            $item_names[] = $item['nama_produk'];
        }

        // Simpan ke session untuk halaman sukses
        $_SESSION['last_order'] = [
            'id_pesanan' => $id_pesanan,
            'produk'     => implode(', ', $item_names),
            'jumlah_item'=> count($_SESSION['cart']),
            'qty'        => 1,
            'total'      => $total_harga,
            'metode'     => $metode_pembayaran,
            'alamat'     => $alamat,
            'catatan'    => ''
        ];

        // Kosongkan keranjang
        unset($_SESSION['cart']);

        // Redirect ke halaman sukses
        safe_redirect('/TuretCoffe/pesanan_sukses');

    } else {
        $_SESSION['message']      = "Gagal checkout: " . mysqli_error($conn);
        $_SESSION['message_type'] = "danger";
        safe_redirect('/TuretCoffe/order');
    }
}

$_SESSION['message']      = "Aksi tidak valid";
$_SESSION['message_type'] = "danger";
safe_redirect('/TuretCoffe/order');
?>
