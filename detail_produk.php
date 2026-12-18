<?php
// detail_produk.php
require_once "config.php";
include "proses/cek_akses.php";
require_akses('detail_produk');

if (!isset($_GET['id'])) {
    safe_redirect('/TuretCoffe/menu');
}

$id_produk = intval($_GET['id']);

// Get product details
$query_produk = "SELECT p.*, k.nama_kategori 
                 FROM tb_produk p 
                 LEFT JOIN tb_kategori k ON p.id_kategori = k.id_kategori 
                 WHERE p.id_produk = $id_produk";
$result_produk = mysqli_query($conn, $query_produk);
$produk = mysqli_fetch_array($result_produk);

if (!$produk) {
    safe_redirect('/TuretCoffe/menu');
}

// Get product variants
$query_varian = "SELECT * FROM tb_produk_varian WHERE id_produk = $id_produk ORDER BY varian_berat";
$result_varian = mysqli_query($conn, $query_varian);
$variants = [];
while ($row = mysqli_fetch_array($result_varian)) {
    $variants[] = $row;
}

$is_aksesoris = isset($produk['is_aksesoris']) && $produk['is_aksesoris'] == 1;
$is_minuman = isset($produk['id_kategori']) && $produk['id_kategori'] == 3;

$level = isset($hasil['level']) ? $hasil['level'] : 0;
$current_user_id = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : 0;

if (isset($_SESSION['message'])) {
    echo '<div class="col-lg-9 mt-2">
            <div class="alert alert-' . $_SESSION['message_type'] . ' alert-dismissible fade show" role="alert">
                ' . $_SESSION['message'] . '
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          </div>';
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}
?>

<div class="col-lg-9 mt-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/TuretCoffe/home">Home</a></li>
            <li class="breadcrumb-item"><a href="/TuretCoffe/menu">Menu</a></li>
            <li class="breadcrumb-item active"><?php echo $produk['nama_produk']; ?></li>
        </ol>
    </nav>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row">
                <div class="col-md-5">
                    <?php if($is_aksesoris): ?>
                    <div class="position-absolute top-0 start-0 m-2">
                        <span class="badge bg-secondary">Aksesoris</span>
                    </div>
                    <?php endif; ?>
                    <img src="<?php echo !empty($produk['gambar']) ? '/TuretCoffe/gambar/img.php?f='.urlencode($produk['gambar']) : 'https://via.placeholder.com/500x500?text='.urlencode($produk['nama_produk']); ?>" 
                         class="img-fluid rounded" style="width:100%;height:400px;object-fit:cover;">
                </div>
                
                <div class="col-md-7">
                    <h2><?php echo $produk['nama_produk']; ?></h2>
                    <p class="text-muted">Kategori: <?php echo $produk['nama_kategori'] ?? 'Tanpa Kategori'; ?></p>
                    
                    <div class="mb-3">
                        <h4 class="text-primary" id="harga_display">Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></h4>
                        <?php if($is_aksesoris): ?>
                        <small class="text-muted">Harga untuk aksesoris</small>
                        <?php elseif($is_minuman): ?>
                        <small class="text-muted">Harga untuk minuman kopi</small>
                        <?php else: ?>
                        <small class="text-muted">Harga dasar untuk varian 150g</small>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mb-3">
                        <p><?php echo nl2br($produk['deskripsi']); ?></p>
                    </div>
                    
                    <!-- HAPUS: Pilihan User/Customer - Langsung menggunakan user yang login -->
                    <input type="hidden" id="id_user" value="<?php echo $current_user_id; ?>">
                    <input type="hidden" id="id_customer" value="0">
                    
                    <div class="alert alert-info">
                        <i class="bi bi-person-circle"></i> Login sebagai: <strong><?php echo $hasil['username'] ?? 'User'; ?></strong>
                    </div>
                    
                    <!-- Varian Produk -->
                    <?php if ($is_aksesoris): ?>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Varian</label>
                        <div class="alert alert-warning">
                            <i class="bi bi-info-circle"></i> Produk aksesoris tidak memiliki varian
                        </div>
                        <input type="hidden" id="selected_varian_id" value="0">
                        <input type="hidden" id="selected_harga" value="<?php echo $produk['harga']; ?>">
                        <input type="hidden" id="selected_stok" value="<?php echo $produk['stok']; ?>">
                    </div>
                    
                    <?php elseif (count($variants) > 0): ?>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Varian</label>
                        <div class="d-flex flex-wrap gap-2" id="varianContainer">
                            <?php foreach($variants as $index => $variant): ?>
                            <div class="form-check varian-item" data-varian-id="<?php echo $variant['id_varian']; ?>">
                                <input class="form-check-input varian-radio" type="radio" 
                                       name="id_varian" value="<?php echo $variant['id_varian']; ?>"
                                       id="varian<?php echo $variant['id_varian']; ?>"
                                       <?php echo $index == 0 ? 'checked' : ''; ?>
                                       data-harga="<?php echo $produk['harga'] + $variant['harga_tambahan']; ?>"
                                       data-stok="<?php echo $variant['stok']; ?>">
                                <label class="form-check-label btn btn-outline-primary varian-label <?php echo $index == 0 ? 'active' : ''; ?>" 
                                       for="varian<?php echo $variant['id_varian']; ?>"
                                       style="border-color:#541A1A;<?php echo $index == 0 ? 'background-color:#541A1A;color:white;' : ''; ?>">
                                    <?php echo $variant['varian_berat']; ?>
                                    <br><small>Stok: <?php echo $variant['stok']; ?></small>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Pilihan Suhu & Gula - Untuk Minuman -->
                    <?php if ($is_minuman && !$is_aksesoris): ?>
                    <div class="mt-3 p-3 border rounded" style="background-color: #f8f9fa;">
                        <h6 class="fw-bold mb-3"><i class="bi bi-cup-hot-fill text-danger"></i> Pilihan Minuman</h6>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilihan Suhu</label>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-danger suhu-btn active" data-suhu="panas">
                                    <i class="bi bi-fire"></i> Panas
                                </button>
                                <button type="button" class="btn btn-outline-primary suhu-btn" data-suhu="dingin">
                                    <i class="bi bi-snow"></i> Dingin
                                </button>
                            </div>
                            <input type="hidden" id="selected_suhu" value="panas">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Level Gula</label>
                            <div class="d-flex gap-2 flex-wrap">
                                <button type="button" class="btn btn-outline-secondary gula-btn" data-gula="tanpa_gula">
                                    <i class="bi bi-cup-straw"></i> Tanpa Gula
                                </button>
                                <button type="button" class="btn btn-outline-warning gula-btn active" data-gula="normal">
                                    <i class="bi bi-cup-hot"></i> Normal
                                </button>
                                <button type="button" class="btn btn-outline-danger gula-btn" data-gula="extra_gula">
                                    <i class="bi bi-cup-hot-fill"></i> Extra Gula
                                </button>
                            </div>
                            <input type="hidden" id="selected_gula" value="normal">
                        </div>
                    </div>
                    <?php else: ?>
                    <input type="hidden" id="selected_suhu" value="">
                    <input type="hidden" id="selected_gula" value="">
                    <?php endif; ?>
                    
                    <!-- Jumlah -->
                    <div class="mb-3 mt-3">
                        <label class="form-label fw-bold">Jumlah</label>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-secondary btn-sm" id="kurang_qty">-</button>
                            <input type="number" id="qty" value="1" min="1" class="form-control text-center" style="width:80px;">
                            <button type="button" class="btn btn-secondary btn-sm" id="tambah_qty">+</button>
                            <span class="ms-2 text-muted" id="stok_info">
                                Stok: <?php echo ($is_aksesoris || count($variants) === 0) ? $produk['stok'] : $variants[0]['stok']; ?>
                            </span>
                        </div>
                    </div>
                    
                    <!-- Catatan -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Catatan Pemesanan</label>
                        <textarea id="catatan" class="form-control" rows="2" placeholder="Catatan untuk pesanan (opsional)"></textarea>
                    </div>
                    
                    <!-- Tombol -->
                    <div class="mt-4">
                        <div class="row g-2">
                            <div class="col-md-6">
                                <button type="button" class="btn btn-lg w-100" id="btn_add_to_cart" 
                                        style="background-color:#541A1A;color:white;">
                                    <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                                </button>
                            </div>
                            <div class="col-md-6">
                                <button type="button" class="btn btn-lg w-100" id="btn_buy_now" 
                                        style="background-color:#28a745;color:white;">
                                    <i class="bi bi-cart-check"></i> Beli Sekarang
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <a href="/TuretCoffe/menu" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div style="height:20px;"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let selectedVarianId = <?php echo $is_aksesoris ? 0 : (count($variants) > 0 ? $variants[0]['id_varian'] : 0); ?>;
    let selectedHarga = <?php echo $produk['harga']; ?>;
    let selectedStok = <?php echo ($is_aksesoris || count($variants) === 0) ? $produk['stok'] : $variants[0]['stok']; ?>;
    let selectedSuhu = 'panas';
    let selectedGula = 'normal';
    let isAksesoris = <?php echo $is_aksesoris ? 'true' : 'false'; ?>;
    let isMinuman = <?php echo $is_minuman ? 'true' : 'false'; ?>;
    let level = <?php echo $level; ?>;
    let currentUserId = <?php echo $current_user_id; ?>;
    
    function updateTotal() {
        let qty = parseInt(document.getElementById('qty').value) || 1;
        document.getElementById('harga_display').textContent = 'Rp ' + (selectedHarga * qty).toLocaleString('id-ID');
    }
    
    <?php if (!$is_aksesoris && count($variants) > 0): ?>
    document.querySelectorAll('.varian-radio').forEach(function(radio) {
        radio.addEventListener('change', function() {
            document.querySelectorAll('.varian-label').forEach(function(l) {
                l.classList.remove('active');
                l.style.backgroundColor = '';
                l.style.color = '';
            });
            let label = this.closest('.varian-item').querySelector('.varian-label');
            label.classList.add('active');
            label.style.backgroundColor = '#541A1A';
            label.style.color = 'white';
            
            selectedVarianId = this.value;
            selectedHarga = parseInt(this.dataset.harga);
            selectedStok = parseInt(this.dataset.stok);
            
            document.getElementById('stok_info').textContent = 'Stok: ' + selectedStok;
            let qtyInput = document.getElementById('qty');
            qtyInput.max = selectedStok;
            if (parseInt(qtyInput.value) > selectedStok) qtyInput.value = selectedStok;
            updateTotal();
        });
    });
    <?php endif; ?>
    
    <?php if ($is_minuman && !$is_aksesoris): ?>
    document.querySelectorAll('.suhu-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.suhu-btn').forEach(function(b) {
                b.classList.remove('active');
                b.style.backgroundColor = '';
                b.style.color = '';
                b.style.borderColor = '';
            });
            this.classList.add('active');
            this.style.backgroundColor = this.dataset.suhu == 'panas' ? '#dc3545' : '#0d6efd';
            this.style.color = 'white';
            this.style.borderColor = this.dataset.suhu == 'panas' ? '#dc3545' : '#0d6efd';
            selectedSuhu = this.dataset.suhu;
            document.getElementById('selected_suhu').value = selectedSuhu;
        });
    });
    
    document.querySelectorAll('.gula-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.gula-btn').forEach(function(b) {
                b.classList.remove('active');
                b.style.backgroundColor = '';
                b.style.color = '';
                b.style.borderColor = '';
            });
            this.classList.add('active');
            if (this.dataset.gula == 'tanpa_gula') {
                this.style.backgroundColor = '#6c757d';
                this.style.color = 'white';
                this.style.borderColor = '#6c757d';
            } else if (this.dataset.gula == 'normal') {
                this.style.backgroundColor = '#ffc107';
                this.style.color = 'black';
                this.style.borderColor = '#ffc107';
            } else {
                this.style.backgroundColor = '#dc3545';
                this.style.color = 'white';
                this.style.borderColor = '#dc3545';
            }
            selectedGula = this.dataset.gula;
            document.getElementById('selected_gula').value = selectedGula;
        });
    });
    <?php endif; ?>
    
    document.getElementById('kurang_qty').addEventListener('click', function() {
        let qtyInput = document.getElementById('qty');
        let val = parseInt(qtyInput.value);
        if (val > 1) { qtyInput.value = val - 1; updateTotal(); }
    });
    
    document.getElementById('tambah_qty').addEventListener('click', function() {
        let qtyInput = document.getElementById('qty');
        let val = parseInt(qtyInput.value);
        if (val < selectedStok) { qtyInput.value = val + 1; updateTotal(); }
        else alert('Stok tersisa ' + selectedStok);
    });
    
    document.getElementById('qty').addEventListener('change', function() {
        let val = parseInt(this.value) || 1;
        if (val < 1) this.value = 1;
        else if (val > selectedStok) { this.value = selectedStok; alert('Stok tersisa ' + selectedStok); }
        updateTotal();
    });
    
    // ============ TAMBAH KE KERANJANG ============
    document.getElementById('btn_add_to_cart').addEventListener('click', function() {
        let qty = parseInt(document.getElementById('qty').value);
        let catatan = document.getElementById('catatan') ? document.getElementById('catatan').value : '';
        let suhu = document.getElementById('selected_suhu') ? document.getElementById('selected_suhu').value : '';
        let gula = document.getElementById('selected_gula') ? document.getElementById('selected_gula').value : '';
        let userId = currentUserId;
        
        <?php if (!$is_aksesoris && count($variants) > 0): ?>
        if (!selectedVarianId) { alert('Pilih varian produk!'); return; }
        <?php endif; ?>
        
        if (qty < 1 || qty > selectedStok) { alert('Jumlah tidak valid! Stok: ' + selectedStok); return; }
        
        let formData = new FormData();
        formData.append('action', 'add_to_cart');
        formData.append('id_produk', <?php echo $id_produk; ?>);
        formData.append('id_varian', selectedVarianId);
        formData.append('id_user', userId);
        formData.append('qty', qty);
        formData.append('catatan', catatan);
        formData.append('suhu', suhu);
        formData.append('gula', gula);
        formData.append('id_customer', 0);
        
        this.innerHTML = '<i class="bi bi-spinner bi-spin"></i> Menambahkan...';
        this.disabled = true;
        
        fetch('/TuretCoffe/proses/cart_action.php', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                window.location.href = '/TuretCoffe/order';
            } else {
                alert(data.message);
                this.innerHTML = '<i class="bi bi-cart-plus"></i> Tambah ke Keranjang';
                this.disabled = false;
            }
        })
        .catch(() => {
            alert('Terjadi kesalahan!');
            this.innerHTML = '<i class="bi bi-cart-plus"></i> Tambah ke Keranjang';
            this.disabled = false;
        });
    });
    
    // ============ BELI SEKARANG ============
    document.getElementById('btn_buy_now').addEventListener('click', function() {
        let qty = parseInt(document.getElementById('qty').value);
        let catatan = document.getElementById('catatan') ? document.getElementById('catatan').value : '';
        let suhu = document.getElementById('selected_suhu') ? document.getElementById('selected_suhu').value : '';
        let gula = document.getElementById('selected_gula') ? document.getElementById('selected_gula').value : '';
        let userId = currentUserId;
        
        <?php if (!$is_aksesoris && count($variants) > 0): ?>
        if (!selectedVarianId) { alert('Pilih varian produk!'); return; }
        <?php endif; ?>
        
        if (qty < 1 || qty > selectedStok) { alert('Jumlah tidak valid! Stok: ' + selectedStok); return; }
        
        this.innerHTML = '<i class="bi bi-spinner bi-spin"></i> Memproses...';
        this.disabled = true;
        
        let url = '/TuretCoffe/checkout_produk.php?id=<?php echo $id_produk; ?>';
        url += '&varian=' + selectedVarianId;
        url += '&qty=' + qty;
        url += '&user=' + userId;
        url += '&suhu=' + suhu;
        url += '&gula=' + gula;
        if (catatan) url += '&catatan=' + encodeURIComponent(catatan);
        url += '&customer=0';
        
        window.location.href = url;
    });
});
</script>

<style>
.varian-item .form-check-input { display: none; }
.varian-label { padding:10px 15px; min-width:80px; text-align:center; cursor:pointer; border-radius:8px; transition:all 0.3s ease; }
.varian-label:hover { transform:scale(1.05); }
.varian-label.active { background-color:#541A1A !important; color:white !important; border-color:#541A1A !important; }
.suhu-btn, .gula-btn { transition:all 0.3s ease; min-width:80px; }
.suhu-btn:hover, .gula-btn:hover { transform:scale(1.05); }
#harga_display { font-size:1.8rem; font-weight:bold; }
@media (max-width:768px) {
    .varian-label { min-width:60px; padding:8px 10px; font-size:0.9rem; }
    #harga_display { font-size:1.4rem; }
    .suhu-btn, .gula-btn { min-width:60px; font-size:0.9rem; padding:6px 12px; }
}
</style>