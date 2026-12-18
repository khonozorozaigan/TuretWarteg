<?php
include "proses/connect.php";
include "proses/cek_akses.php";

// Cek akses ke checkout
$level = isset($hasil['level']) ? $hasil['level'] : 0;

if ($level == 4) {
    echo '<div class="col-lg-9 mt-2">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-shield-exclamation display-1 text-danger"></i>
                    <h4 class="text-danger mt-3">Akses Ditolak!</h4>
                    <p class="text-muted">Anda tidak memiliki izin untuk melakukan checkout.</p>
                    <a href="/TuretCoffe/home" class="btn btn-primary" style="background-color:#541A1A;border-color:#541A1A;">
                        <i class="bi bi-house-door"></i> Kembali ke Home
                    </a>
                </div>
            </div>
          </div>';
    exit();
}

// ============================================
// PROSES CHECKOUT (POST)
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    $id_produk = intval($_POST['id_produk']);
    $id_varian = intval($_POST['id_varian']);
    $qty = intval($_POST['qty']);
    $id_user = intval($_POST['id_user']);
    $catatan = htmlentities($_POST['catatan']);
    $metode_pembayaran = htmlentities($_POST['metode_pembayaran']);
    $alamat = htmlentities($_POST['alamat']);
    $suhu = isset($_POST['suhu']) ? htmlentities($_POST['suhu']) : '';
    $gula = isset($_POST['gula']) ? htmlentities($_POST['gula']) : '';
    $id_customer = 0; // tb_customer tidak digunakan
    
    $query_produk = "SELECT p.*, k.nama_kategori FROM tb_produk p LEFT JOIN tb_kategori k ON p.id_kategori = k.id_kategori WHERE p.id_produk = $id_produk";
    $result_produk = mysqli_query($conn, $query_produk);
    $produk = mysqli_fetch_array($result_produk);
    
    if (!$produk) {
        $_SESSION['message'] = "Produk tidak ditemukan!";
        $_SESSION['message_type'] = "danger";
        header('Location: /TuretCoffe/menu');
        exit();
    }
    
    $harga_satuan = $produk['harga'];
    $varian_nama = '';
    if ($id_varian > 0) {
        $query_varian = "SELECT * FROM tb_produk_varian WHERE id_varian = $id_varian";
        $result_varian = mysqli_query($conn, $query_varian);
        $varian_data = mysqli_fetch_array($result_varian);
        if ($varian_data) {
            $harga_satuan = $produk['harga'] + $varian_data['harga_tambahan'];
            $varian_nama = $varian_data['varian_berat'];
        }
    }
    
    $total_harga = $harga_satuan * $qty;
    
    $user_name = '';
    if ($id_user > 0) {
        $user_query = mysqli_query($conn, "SELECT username FROM tb_user WHERE id = $id_user");
        $user_data = mysqli_fetch_array($user_query);
        $user_name = $user_data ? $user_data['username'] : '';
    }
    
    $customer_name = '';
    // Ambil nama user dari tb_user (tb_customer tidak digunakan)
    
    // Gunakan id_user dari session jika tidak ada
    if ($id_user == 0) {
        $id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : 0;
    }
    
    $query_order = "INSERT INTO tb_pesanan (id_user, total_harga, status, status_progres, alamat_pengiriman, catatan, metode_pembayaran) 
                    VALUES ($id_user, $total_harga, 'pending', 'dibuat', '$alamat', '$catatan', '$metode_pembayaran')";
    
    if (mysqli_query($conn, $query_order)) {
        $id_pesanan = mysqli_insert_id($conn);
        
        $query_detail = "INSERT INTO tb_detail_pesanan (id_pesanan, id_produk, jumlah, harga_satuan, subtotal) 
                         VALUES ($id_pesanan, $id_produk, $qty, $harga_satuan, $total_harga)";
        mysqli_query($conn, $query_detail);
        
        if ($id_varian > 0) {
            mysqli_query($conn, "UPDATE tb_produk_varian SET stok = stok - $qty WHERE id_varian = $id_varian");
        }
        mysqli_query($conn, "UPDATE tb_produk SET stok = stok - $qty WHERE id_produk = $id_produk");
        
        $_SESSION['last_order'] = [
            'id_pesanan' => $id_pesanan,
            'produk' => $produk['nama_produk'],
            'varian' => $varian_nama,
            'suhu' => $suhu,
            'gula' => $gula,
            'qty' => $qty,
            'total' => $total_harga,
            'metode' => $metode_pembayaran,
            'alamat' => $alamat,
            'catatan' => $catatan,
            'customer' => $customer_name,
            'user' => $user_name
        ];
        
        header('Location: /TuretCoffe/pesanan_sukses');
        exit();
    } else {
        $_SESSION['message'] = "❌ Gagal checkout: " . mysqli_error($conn);
        $_SESSION['message_type'] = "danger";
        header('Location: /TuretCoffe/order');
        exit();
    }
}

// ============================================
// TAMPILAN CHECKOUT (GET)
// ============================================
$id_produk = isset($_GET['id']) ? intval($_GET['id']) : 0;
$id_varian = isset($_GET['varian']) ? intval($_GET['varian']) : 0;
$qty = isset($_GET['qty']) ? intval($_GET['qty']) : 1;
$id_user = isset($_GET['user']) ? intval($_GET['user']) : 0;
$id_customer = 0; // tb_customer tidak digunakan

$customer_name = '';
// Nama customer diambil dari session user yang login
$catatan = isset($_GET['catatan']) ? urldecode($_GET['catatan']) : '';
$suhu = isset($_GET['suhu']) ? $_GET['suhu'] : '';
$gula = isset($_GET['gula']) ? $_GET['gula'] : '';

$current_user_id = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : 0;
if ($id_user == 0) $id_user = $current_user_id;

if (!$id_produk) {
    $_SESSION['message'] = "Produk tidak ditemukan!";
    $_SESSION['message_type'] = "danger";
    header('Location: /TuretCoffe/menu');
    exit();
}

$query_produk = "SELECT p.*, k.nama_kategori FROM tb_produk p LEFT JOIN tb_kategori k ON p.id_kategori = k.id_kategori WHERE p.id_produk = $id_produk";
$result_produk = mysqli_query($conn, $query_produk);
$produk = mysqli_fetch_array($result_produk);

if (!$produk) {
    $_SESSION['message'] = "Produk tidak ditemukan!";
    $_SESSION['message_type'] = "danger";
    header('Location: /TuretCoffe/menu');
    exit();
}

$is_aksesoris = isset($produk['is_aksesoris']) && $produk['is_aksesoris'] == 1;
$is_minuman = isset($produk['id_kategori']) && $produk['id_kategori'] == 3;

$harga_satuan = $produk['harga'];
$varian_nama = '';
if ($id_varian > 0) {
    $query_varian = "SELECT * FROM tb_produk_varian WHERE id_varian = $id_varian";
    $result_varian = mysqli_query($conn, $query_varian);
    $varian_data = mysqli_fetch_array($result_varian);
    if ($varian_data) {
        $harga_satuan = $produk['harga'] + $varian_data['harga_tambahan'];
        $varian_nama = $varian_data['varian_berat'];
    }
}

$total_harga = $harga_satuan * $qty;

$user_name = '';
if ($id_user > 0) {
    $user_query = mysqli_query($conn, "SELECT username FROM tb_user WHERE id = $id_user");
    $user_data = mysqli_fetch_array($user_query);
    $user_name = $user_data ? $user_data['username'] : '';
}

$customer_name = ''; // tb_customer tidak ada, tidak digunakan
$result_customer = null; // tidak digunakan

// Generate Invoice Number
$invoice_number = 'INV-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
?>

<style>
/* ============================================
   INVOICE STYLE - PREMIUM DESIGN
   ============================================ */
.invoice-wrapper {
    background: #f0f2f5;
    padding: 30px 0;
}

.invoice-container {
    max-width: 1000px;
    margin: 0 auto;
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
    overflow: hidden;
}

/* Header Invoice */
.invoice-header {
    background: linear-gradient(135deg, #2c0a0a, #541A1A, #7B2D2D);
    padding: 30px 40px;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}

.invoice-header .brand {
    display: flex;
    align-items: center;
    gap: 12px;
}

.invoice-header .brand .logo-icon {
    width: 50px;
    height: 50px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
}

.invoice-header .brand h2 {
    font-weight: 700;
    margin: 0;
    letter-spacing: 1px;
}

.invoice-header .brand small {
    display: block;
    opacity: 0.7;
    font-size: 0.8rem;
}

.invoice-header .invoice-number {
    text-align: right;
}

.invoice-header .invoice-number .label {
    font-size: 0.75rem;
    opacity: 0.6;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.invoice-header .invoice-number .number {
    font-size: 1.2rem;
    font-weight: 700;
    letter-spacing: 1px;
}

/* Invoice Body */
.invoice-body {
    padding: 30px 40px 20px 40px;
}

/* Info Grid */
.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    margin-bottom: 30px;
}

.info-box {
    background: #f8f9fa;
    padding: 15px 20px;
    border-radius: 12px;
}

.info-box .label {
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #6c757d;
    font-weight: 600;
}

.info-box .value {
    font-weight: 600;
    margin-top: 4px;
}

.info-box .value .badge-custom {
    background: #541A1A;
    color: white;
    padding: 2px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
}

/* Table Items */
.invoice-table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
}

.invoice-table thead th {
    background: #f8f9fa;
    padding: 12px 15px;
    text-align: left;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #6c757d;
    font-weight: 600;
    border-bottom: 2px solid #e9ecef;
}

.invoice-table tbody td {
    padding: 15px;
    border-bottom: 1px solid #f1f3f5;
    vertical-align: middle;
}

.invoice-table tbody tr:last-child td {
    border-bottom: none;
}

.invoice-table .product-cell {
    display: flex;
    align-items: center;
    gap: 15px;
}

.invoice-table .product-cell img {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 10px;
    background: #f8f9fa;
}

.invoice-table .product-cell .name {
    font-weight: 600;
}

.invoice-table .product-cell .meta {
    font-size: 0.8rem;
    color: #6c757d;
}

.invoice-table .product-cell .meta .badge {
    font-size: 0.65rem;
    padding: 2px 8px;
}

/* Total Section */
.total-section {
    display: flex;
    justify-content: flex-end;
    padding: 20px 0;
    border-top: 2px solid #e9ecef;
    margin-top: 10px;
}

.total-box {
    min-width: 280px;
}

.total-box .row-item {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    font-size: 0.95rem;
}

.total-box .row-item.total {
    font-size: 1.2rem;
    font-weight: 700;
    color: #28a745;
    border-top: 2px solid #28a745;
    padding-top: 12px;
    margin-top: 5px;
}

.total-box .row-item.total .amount {
    font-size: 1.4rem;
}

/* Payment Methods */
.payment-methods {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid #e9ecef;
}

.payment-methods .title {
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #6c757d;
    font-weight: 600;
    margin-bottom: 12px;
}

.payment-methods .method-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}

.payment-method-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    background: white;
    cursor: pointer;
    transition: all 0.3s ease;
    width: 100%;
    text-align: left;
}

.payment-method-btn:hover {
    border-color: #541A1A;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(84, 26, 26, 0.15);
}

.payment-method-btn.active {
    border-color: #541A1A;
    background: #fff5f5;
}

.payment-method-btn .icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    flex-shrink: 0;
}

.payment-method-btn .icon.cash { background: #d4edda; color: #28a745; }
.payment-method-btn .icon.qris { background: #fff0f0; color: #541A1A; }
.payment-method-btn .icon.bank { background: #fff3cd; color: #856404; }
.payment-method-btn .icon.wallet { background: #f8d7da; color: #dc3545; }

.payment-method-btn .info .name {
    font-weight: 600;
    font-size: 0.9rem;
}

.payment-method-btn .info .desc {
    font-size: 0.75rem;
    color: #6c757d;
}

.payment-method-btn .check {
    margin-left: auto;
    color: #541A1A;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.payment-method-btn.active .check {
    opacity: 1;
}

/* Form Inputs */
.invoice-form .form-group {
    margin-bottom: 18px;
}

.invoice-form .form-group label {
    font-weight: 600;
    font-size: 0.85rem;
    margin-bottom: 5px;
    display: block;
}

.invoice-form .form-group .form-control {
    border: 2px solid #e9ecef;
    border-radius: 12px;
    padding: 12px 16px;
    transition: all 0.3s ease;
}

.invoice-form .form-group .form-control:focus {
    border-color: #541A1A;
    box-shadow: 0 0 0 0.25rem rgba(84, 26, 26, 0.15);
}

/* Fancy Field */
.fancy-field-group { margin-bottom: 4px; }
.fancy-field-label {
    display: flex; align-items: center; gap: 10px;
    font-weight: 700; font-size: 0.87rem; color: #333;
    margin-bottom: 10px;
}
.fancy-field-icon {
    width: 30px; height: 30px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.85rem; color: white; flex-shrink: 0;
}
.fancy-textarea-wrap {
    background: #fafafa;
    border: 2px solid #e8e8e8;
    border-radius: 14px;
    overflow: hidden;
    transition: border-color 0.25s, box-shadow 0.25s;
}
.fancy-textarea-wrap:focus-within {
    border-color: #541A1A;
    box-shadow: 0 0 0 4px rgba(84,26,26,0.08);
    background: white;
}
.fancy-textarea {
    width: 100%;
    border: none;
    background: transparent;
    padding: 14px 16px 10px 16px;
    resize: none;
    font-size: 0.9rem;
    color: #333;
    outline: none;
    display: block;
}
.fancy-textarea::placeholder { color: #b0b0b0; font-size: 0.83rem; }
.fancy-textarea-footer {
    padding: 6px 14px 10px 14px;
    border-top: 1px solid #f0f0f0;
    display: flex; align-items: center;
}

/* Action Buttons */
.invoice-actions {
    display: flex;
    gap: 12px;
    margin-top: 20px;
}

.invoice-actions .btn-pay {
    background: linear-gradient(135deg, #28a745, #20c997);
    border: none;
    border-radius: 12px;
    padding: 14px 30px;
    font-weight: 700;
    font-size: 1rem;
    color: white;
    transition: all 0.3s ease;
    flex: 1;
    cursor: pointer;
}

.invoice-actions .btn-pay:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
}

.invoice-actions .btn-pay:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}

.invoice-actions .btn-back {
    border-radius: 12px;
    padding: 14px 25px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

/* Footer */
.invoice-footer {
    background: #f8f9fa;
    padding: 20px 40px;
    text-align: center;
    font-size: 0.8rem;
    color: #6c757d;
}

.invoice-footer .thankyou {
    font-size: 1rem;
    font-weight: 600;
    color: #541A1A;
}

/* Responsive */
@media (max-width: 768px) {
    .invoice-header {
        flex-direction: column;
        text-align: center;
        padding: 20px;
        gap: 15px;
    }
    .invoice-header .invoice-number {
        text-align: center;
    }
    .invoice-body {
        padding: 20px;
    }
    .info-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    .payment-methods .method-grid {
        grid-template-columns: 1fr;
    }
    .total-section {
        justify-content: center;
    }
    .total-box {
        min-width: 100%;
    }
    .invoice-actions {
        flex-direction: column;
    }
    .invoice-table {
        font-size: 0.85rem;
    }
    .invoice-table .product-cell img {
        width: 40px;
        height: 40px;
    }
    .invoice-table thead th {
        font-size: 0.65rem;
        padding: 8px 10px;
    }
    .invoice-table tbody td {
        padding: 10px;
    }
}

@media (max-width: 576px) {
    .invoice-header .brand h2 {
        font-size: 1.2rem;
    }
    .payment-method-btn {
        padding: 10px 12px;
    }
    .payment-method-btn .icon {
        width: 35px;
        height: 35px;
        font-size: 1rem;
    }
}
</style>

<div class="col-lg-9 mt-2">
    <div class="invoice-wrapper">
        <div class="invoice-container">
            
            <!-- HEADER INVOICE -->
            <div class="invoice-header">
                <div class="brand">
                    <div class="logo-icon">
                        <i class="bi bi-cup-hot-fill" style="font-size:28px;color:white;"></i>
                    </div>
                    <div>
                        <h2>TuretCoffe</h2>
                        <small>Premium Coffee Shop</small>
                    </div>
                </div>
                <div class="invoice-number">
                    <div class="label">Invoice Number</div>
                    <div class="number"><?php echo $invoice_number; ?></div>
                </div>
            </div>
            
            <!-- BODY INVOICE -->
            <div class="invoice-body">
                
                <!-- Info Grid -->
                <div class="info-grid">
                    <div class="info-box">
                        <div class="label">Bill To</div>
                        <div class="value">
                            <?php if ($customer_name): ?>
                            <?php echo $customer_name; ?>
                            <span class="badge-custom ms-2">Customer</span>
                            <?php else: ?>
                            <?php echo $user_name; ?>
                            <span class="badge-custom ms-2">User</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="info-box">
                        <div class="label">From</div>
                        <div class="value">TuretCoffe <span class="badge-custom ms-2"><?php echo date('d M Y'); ?></span></div>
                    </div>
                    <div class="info-box">
                        <div class="label">Invoice Date</div>
                        <div class="value"><?php echo date('d F Y, H:i'); ?></div>
                    </div>
                    <div class="info-box">
                        <div class="label">Due Date</div>
                        <div class="value"><?php echo date('d F Y', strtotime('+7 days')); ?></div>
                    </div>
                </div>
                
                <!-- Items Table -->
                <table class="invoice-table">
                    <thead>
                        <tr>
                            <th style="width:50%;">Item</th>
                            <th style="width:15%;">Qty</th>
                            <th style="width:20%;">Price</th>
                            <th style="width:15%;text-align:right;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="product-cell">
                                    <img src="<?php echo !empty($produk['gambar']) ? '/TuretCoffe/gambar/img.php?f='.urlencode($produk['gambar']) : 'https://via.placeholder.com/50x50?text='.urlencode($produk['nama_produk']); ?>" 
                                         alt="<?php echo $produk['nama_produk']; ?>">
                                    <div>
                                        <div class="name"><?php echo $produk['nama_produk']; ?></div>
                                        <div class="meta">
                                            <?php echo $produk['nama_kategori'] ?? 'Tanpa Kategori'; ?>
                                            <?php if ($varian_nama && !$is_aksesoris): ?>
                                            <span class="badge bg-info"><?php echo $varian_nama; ?></span>
                                            <?php endif; ?>
                                            <?php if ($suhu && $is_minuman && !$is_aksesoris): ?>
                                            <span class="badge <?php echo $suhu == 'panas' ? 'bg-danger' : 'bg-primary'; ?>"><?php echo ucfirst($suhu); ?></span>
                                            <?php endif; ?>
                                            <?php if ($gula && $is_minuman && !$is_aksesoris): ?>
                                            <span class="badge bg-warning text-dark"><?php echo $gula == 'tanpa_gula' ? 'Tanpa Gula' : ($gula == 'normal' ? 'Normal' : 'Extra Gula'); ?></span>
                                            <?php endif; ?>
                                            <?php if ($catatan): ?>
                                            <span class="badge bg-secondary" title="<?php echo $catatan; ?>">Catatan</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo $qty; ?></td>
                            <td>Rp <?php echo number_format($harga_satuan, 0, ',', '.'); ?></td>
                            <td style="text-align:right;font-weight:600;">Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></td>
                        </tr>
                    </tbody>
                </table>
                
                <!-- Total Section -->
                <div class="total-section">
                    <div class="total-box">
                        <div class="row-item">
                            <span>Subtotal</span>
                            <span>Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></span>
                        </div>
                        <div class="row-item">
                            <span>Biaya Kirim</span>
                            <span style="color:#28a745;">Gratis</span>
                        </div>
                        <div class="row-item">
                            <span>Diskon</span>
                            <span>Rp 0</span>
                        </div>
                        <div class="row-item total">
                            <span>Total</span>
                            <span class="amount">Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></span>
                        </div>
                    </div>
                </div>
                
                <!-- Payment Methods -->
                <div class="payment-methods">
                    <div class="title">Pilih Metode Pembayaran</div>
                    
                    <form method="post" action="" id="checkoutForm">
                        <input type="hidden" name="checkout" value="1">
                        <input type="hidden" name="id_produk" value="<?php echo $id_produk; ?>">
                        <input type="hidden" name="id_varian" value="<?php echo $id_varian; ?>">
                        <input type="hidden" name="qty" value="<?php echo $qty; ?>">
                        <input type="hidden" name="id_user" value="<?php echo $id_user; ?>">
                        <input type="hidden" name="suhu" value="<?php echo $suhu; ?>">
                        <input type="hidden" name="gula" value="<?php echo $gula; ?>">
                        <input type="hidden" name="metode_pembayaran" id="metode_pembayaran" value="cash">
                        
                        <div class="method-grid">
                            <button type="button" class="payment-method-btn active" data-metode="cash">
                                <div class="icon cash">
                                    <img src="/TuretCoffe/payment/tunai.jpeg" alt="Tunai"
                                         style="width:36px;height:36px;object-fit:contain;border-radius:6px;"
                                         onerror="this.style.display='none';this.nextElementSibling.style.display='inline';">
                                    <i class="bi bi-cash-stack" style="display:none;"></i>
                                </div>
                                <div class="info">
                                    <div class="name">Tunai</div>
                                    <div class="desc">Bayar dengan uang tunai</div>
                                </div>
                                <div class="check"><i class="bi bi-check-circle-fill"></i></div>
                            </button>

                            <button type="button" class="payment-method-btn" data-metode="qris">
                                <div class="icon qris">
                                    <img src="/TuretCoffe/payment/qris.png" alt="QRIS"
                                         style="width:36px;height:36px;object-fit:contain;"
                                         onerror="this.style.display='none';this.nextElementSibling.style.display='inline';">
                                    <i class="bi bi-qr-code" style="display:none;"></i>
                                </div>
                                <div class="info">
                                    <div class="name">QRIS</div>
                                    <div class="desc">Scan QR Code</div>
                                </div>
                                <div class="check"><i class="bi bi-check-circle-fill"></i></div>
                            </button>

                            <button type="button" class="payment-method-btn" data-metode="bank_transfer">
                                <div class="icon bank" style="display:flex;gap:3px;align-items:center;padding:4px;">
                                    <img src="/TuretCoffe/payment/bca.webp" alt="BCA"
                                         style="height:22px;width:auto;object-fit:contain;"
                                         onerror="this.style.display='none';">
                                    <img src="/TuretCoffe/payment/mandiri.jpeg" alt="Mandiri"
                                         style="height:22px;width:auto;object-fit:contain;"
                                         onerror="this.style.display='none';">
                                    <img src="/TuretCoffe/payment/bri.png" alt="BRI"
                                         style="height:22px;width:auto;object-fit:contain;"
                                         onerror="this.style.display='none';">
                                </div>
                                <div class="info">
                                    <div class="name">Transfer Bank</div>
                                    <div class="desc">BCA, Mandiri, BRI</div>
                                </div>
                                <div class="check"><i class="bi bi-check-circle-fill"></i></div>
                            </button>

                            <button type="button" class="payment-method-btn" data-metode="e_wallet">
                                <div class="icon wallet">
                                    <img src="/TuretCoffe/payment/images.jpeg" alt="E-Wallet"
                                         style="width:36px;height:36px;object-fit:contain;border-radius:6px;"
                                         onerror="this.style.display='none';this.nextElementSibling.style.display='inline';">
                                    <i class="bi bi-wallet2" style="display:none;"></i>
                                </div>
                                <div class="info">
                                    <div class="name">E-Wallet</div>
                                    <div class="desc">OVO, DANA, GoPay, ShopeePay</div>
                                </div>
                                <div class="check"><i class="bi bi-check-circle-fill"></i></div>
                            </button>
                        </div>
                        
                        <!-- Alamat & Catatan -->
                        <div class="row mt-4">
                            <div class="col-md-7">
                                <div class="fancy-field-group">
                                    <div class="fancy-field-label">
                                        <span class="fancy-field-icon" style="background:linear-gradient(135deg,#541A1A,#8B3A3A);">
                                            <i class="bi bi-geo-alt-fill"></i>
                                        </span>
                                        <span>Alamat Pengiriman <span class="text-danger">*</span></span>
                                    </div>
                                    <div class="fancy-textarea-wrap">
                                        <textarea name="alamat" class="fancy-textarea" rows="3" required 
                                                  placeholder="Contoh: Jl. Merdeka No. 12, Kel. Karangayu, Kec. Semarang Barat, Kota Semarang 50141"
                                                  id="alamatInput"></textarea>
                                        <div class="fancy-textarea-footer">
                                            <i class="bi bi-info-circle text-muted me-1"></i>
                                            <small class="text-muted">Tulis alamat lengkap agar pesanan sampai dengan tepat</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="fancy-field-group">
                                    <div class="fancy-field-label">
                                        <span class="fancy-field-icon" style="background:linear-gradient(135deg,#7B4B2A,#A0612A);">
                                            <i class="bi bi-chat-square-text-fill"></i>
                                        </span>
                                        <span>Catatan Pesanan</span>
                                    </div>
                                    <div class="fancy-textarea-wrap">
                                        <textarea name="catatan" class="fancy-textarea" rows="3" 
                                                  placeholder="Contoh: Jangan terlalu manis, tanpa es, dll."><?php echo $catatan; ?></textarea>
                                        <div class="fancy-textarea-footer">
                                            <i class="bi bi-lightbulb text-muted me-1"></i>
                                            <small class="text-muted">Opsional — permintaan khusus untuk barista</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Actions -->
                        <div class="invoice-actions">
                            <button type="submit" class="btn-pay" id="btnCheckout">
                                <i class="bi bi-check-circle me-2"></i> Konfirmasi & Bayar
                            </button>
                            <a href="/TuretCoffe/detail_produk?id=<?php echo $id_produk; ?>" class="btn btn-outline-secondary btn-back">
                                <i class="bi bi-arrow-left me-2"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- FOOTER -->
            <div class="invoice-footer">
                <div class="thankyou">Thank you for your order!</div>
                <small>This email is sent automatically by our system. Please do not reply to this email.</small>
            </div>
        </div>
    </div>
    
    <div style="height:20px;"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Payment method selection
    document.querySelectorAll('.payment-method-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.payment-method-btn').forEach(function(b) {
                b.classList.remove('active');
            });
            this.classList.add('active');
            document.getElementById('metode_pembayaran').value = this.dataset.metode;
        });
    });
    
    // Form validation with loading - PERBAIKAN UTAMA
    var checkoutForm = document.getElementById('checkoutForm');
    var btnSubmit = document.getElementById('btnCheckout');
    var alamatInput = document.getElementById('alamatInput');
    
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function(e) {
            // Cek alamat
            var alamat = alamatInput.value.trim();
            if (!alamat) {
                e.preventDefault();
                alert('Silakan masukkan alamat pengiriman!');
                alamatInput.focus();
                alamatInput.style.borderColor = '#dc3545';
                return false;
            }
            
            // Disable button dan tampilkan loading
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<i class="bi bi-spinner bi-spin me-2"></i> Memproses...';
            
            // Submit form akan berjalan normal
            return true;
        });
    }
    
    // Reset border color saat user mengetik
    if (alamatInput) {
        alamatInput.addEventListener('input', function() {
            this.style.borderColor = '';
        });
    }
});
</script>