<?php
// proses/cek_akses.php
require_once dirname(__DIR__) . "/config.php";

if (!function_exists('cek_akses')) {
    function cek_akses($level, $menu) {
        $hak_akses = [
            1 => [ // Admin - FULL AKSES
                'home' => true, 
                'menu' => true, 
                'menu_tambah' => true,
                'menu_edit' => true, 
                'menu_hapus' => true,
                'order' => true, 
                'order_ubah_status' => true,
                'order_hapus' => true,
                'user' => true, 
                'user_tambah' => true,
                'user_edit' => true, 
                'user_hapus' => true,
                'report' => true,
                'detail_produk' => true, 
                'checkout' => true,
                'cart' => true, 
                'lihat_semua_pesanan' => true,
                'pesanan_sukses' => true,
                // Hak akses baru untuk customer (sudah dihapus)
                'customer' => false,
                'customer_tambah' => false,
                'customer_edit' => false,
                'customer_hapus' => false
            ],
            2 => [ // Pelanggan - AKSES TERBATAS
                'home' => true, 
                'menu' => true,
                'menu_tambah' => false, 
                'menu_edit' => false, 
                'menu_hapus' => false,
                'order' => true, 
                'order_ubah_status' => false,
                'order_hapus' => false,
                'user' => false, 
                'user_tambah' => false,
                'user_edit' => false,
                'user_hapus' => false,
                'report' => false,
                'detail_produk' => true, 
                'checkout' => true,
                'cart' => true, 
                'lihat_semua_pesanan' => false,
                'pesanan_sukses' => true,
                'customer' => false,
                'customer_tambah' => false,
                'customer_edit' => false,
                'customer_hapus' => false
            ]
        ];
        return isset($hak_akses[$level][$menu]) ? $hak_akses[$level][$menu] : false;
    }
}

if (!function_exists('require_akses')) {
    function require_akses($menu) {
        global $hasil;
        $level = isset($hasil['level']) ? $hasil['level'] : 0;
        if (!cek_akses($level, $menu)) {
            echo '<div class="col-lg-9 mt-2">
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-shield-exclamation display-1 text-danger"></i>
                            <h4 class="text-danger mt-3">Akses Ditolak!</h4>
                            <p class="text-muted">Anda tidak memiliki izin untuk mengakses halaman ini.</p>
                            <a href="/TuretCoffe/home" class="btn btn-primary" style="background-color:#541A1A;border-color:#541A1A;">
                                <i class="bi bi-house-door"></i> Kembali ke Home
                            </a>
                        </div>
                    </div>
                  </div>';
            exit();
        }
    }
}

if (!function_exists('has_akses')) {
    function has_akses($menu) {
        global $hasil;
        $level = isset($hasil['level']) ? $hasil['level'] : 0;
        return cek_akses($level, $menu);
    }
}
?>