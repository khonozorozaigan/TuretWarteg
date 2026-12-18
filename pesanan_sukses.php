<?php
// pesanan_sukses.php
require_once "config.php";
include "proses/connect.php";
include "proses/cek_akses.php";

// Cek akses
require_akses('order');

// Cek order
$order = isset($_SESSION['last_order']) ? $_SESSION['last_order'] : null;

if (!$order) {
    safe_redirect('/TuretCoffe/home');
}

// Hapus session last_order
unset($_SESSION['last_order']);

// Ambil level user
$level = isset($hasil['level']) ? $hasil['level'] : 0;

// Bersihkan buffer sebelum output HTML
while (ob_get_level() > 0) {
    ob_end_clean();
}
?>
<div class="col-lg-9 mt-2">
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <!-- Header Sukses -->
        <div class="card-header text-center py-4" style="background: linear-gradient(135deg, #28a745, #20c997); color: white; border: none;">
            <i class="bi bi-check-circle-fill" style="font-size: 4rem;"></i>
            <h2 class="mt-2 fw-bold">✅ Pesanan Berhasil!</h2>
            <p class="mb-0 opacity-75">Pesanan Anda telah berhasil dibuat</p>
        </div>
        
        <div class="card-body p-4">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <!-- Nomor Pesanan -->
                    <div class="alert alert-success text-center border-0 shadow-sm rounded-3">
                        <i class="bi bi-receipt me-2"></i> 
                        <strong>Nomor Pesanan:</strong> <span class="fw-bold">#<?php echo $order['id_pesanan']; ?></span>
                    </div>
                    
                    <!-- Detail Pesanan -->
                    <h5 class="fw-bold mt-4"><i class="bi bi-receipt text-primary me-2"></i>Detail Pesanan</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <tbody>
                                <tr>
                                    <th style="width:40%; background-color: #f8f9fa;">Produk</th>
                                    <td><strong><?php echo htmlspecialchars($order['produk']); ?></strong>
                                        <?php if (!empty($order['jumlah_item']) && $order['jumlah_item'] > 1): ?>
                                        <span class="badge bg-secondary ms-1"><?php echo $order['jumlah_item']; ?> item</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php if (!empty($order['varian'])): ?>
                                <tr>
                                    <th style="background-color: #f8f9fa;">Varian</th>
                                    <td><span class="badge bg-info"><?php echo htmlspecialchars($order['varian']); ?></span></td>
                                </tr>
                                <?php endif; ?>
                                <?php if (!empty($order['suhu'])): ?>
                                <tr>
                                    <th style="background-color: #f8f9fa;">Suhu</th>
                                    <td><span class="badge <?php echo $order['suhu'] == 'panas' ? 'bg-danger' : 'bg-primary'; ?>">
                                        <?php echo ucfirst($order['suhu']); ?></span></td>
                                </tr>
                                <?php endif; ?>
                                <?php if (!empty($order['gula'])): ?>
                                <tr>
                                    <th style="background-color: #f8f9fa;">Level Gula</th>
                                    <td><span class="badge bg-warning text-dark">
                                        <?php
                                        if ($order['gula'] == 'tanpa_gula') echo 'Tanpa Gula';
                                        elseif ($order['gula'] == 'normal') echo 'Normal';
                                        else echo 'Extra Gula';
                                        ?></span></td>
                                </tr>
                                <?php endif; ?>
                                <tr>
                                    <th style="background-color: #f8f9fa;">Metode Pembayaran</th>
                                    <td><span class="badge bg-secondary">
                                        <?php
                                        $metode_labels = ['cash'=>'Tunai (Cash)','qris'=>'QRIS','bank_transfer'=>'Transfer Bank','e_wallet'=>'E-Wallet'];
                                        echo $metode_labels[$order['metode']] ?? ucfirst($order['metode']);
                                        ?></span></td>
                                </tr>
                                <tr>
                                    <th style="background-color: #f8f9fa;">Alamat Pengiriman</th>
                                    <td><?php echo htmlspecialchars($order['alamat']); ?></td>
                                </tr>
                                <?php if (!empty($order['catatan'])): ?>
                                <tr>
                                    <th style="background-color: #f8f9fa;">Catatan</th>
                                    <td><?php echo nl2br(htmlspecialchars($order['catatan'])); ?></td>
                                </tr>
                                <?php endif; ?>
                                <tr class="table-success">
                                    <th style="background-color: #d4edda; font-size: 1.1rem;">TOTAL</th>
                                    <td><strong style="font-size: 1.3rem; color: #28a745;">Rp <?php echo number_format($order['total'], 0, ',', '.'); ?></strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Status Progres -->
                    <div class="card mt-4 border-0 shadow-sm rounded-3">
                        <div class="card-body">
                            <h6 class="fw-bold"><i class="bi bi-clock-history text-primary me-2"></i>Status Pesanan</h6>
                            <div class="row text-center">
                                <div class="col-3">
                                    <div class="rounded-circle bg-success p-2 mx-auto d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                                        <i class="bi bi-check text-white"></i>
                                    </div>
                                    <small class="d-block mt-1 fw-bold">Dibuat</small>
                                </div>
                                <div class="col-3">
                                    <div class="rounded-circle bg-secondary p-2 mx-auto d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                                        <i class="bi bi-clock text-white"></i>
                                    </div>
                                    <small class="d-block mt-1">Diproses</small>
                                </div>
                                <div class="col-3">
                                    <div class="rounded-circle bg-secondary p-2 mx-auto d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                                        <i class="bi bi-check2-circle text-white"></i>
                                    </div>
                                    <small class="d-block mt-1">Selesai</small>
                                </div>
                                <div class="col-3">
                                    <div class="rounded-circle bg-secondary p-2 mx-auto d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                                        <i class="bi bi-box-seam text-white"></i>
                                    </div>
                                    <small class="d-block mt-1">Diterima</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tombol Navigasi -->
                    <div class="d-grid gap-2 mt-4">
                        <a href="/TuretCoffe/order" class="btn btn-lg"
                           style="background-color: #541A1A; color: white; border-radius: 12px;">
                            <i class="bi bi-clock-history me-2"></i> Lihat Riwayat Pesanan
                        </a>
                        <a href="/TuretCoffe/menu" class="btn btn-lg"
                           style="background-color: #d4a373; color: #3a1212; border-radius: 12px; font-weight:600;">
                            <i class="bi bi-cup-hot-fill me-2"></i> Pesan Lagi
                        </a>
                        <a href="/TuretCoffe/home" class="btn btn-lg btn-outline-secondary"
                           style="border-radius: 12px;">
                            <i class="bi bi-house-door me-2"></i> Kembali ke Beranda
                        </a>
                    </div>

                    <!-- Info tambahan -->
                    <div class="alert alert-info mt-3 text-center" style="border-radius:12px;">
                        <i class="bi bi-info-circle me-1"></i>
                        Pesanan Anda sedang diproses. Pantau status di halaman
                        <a href="/TuretCoffe/order" style="color:#541A1A;font-weight:600;">Riwayat Pesanan</a>.
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div style="height:20px;"></div>
</div>

<style>
.alert-success {
    background-color: #d4edda;
    border-color: #c3e6cb;
    color: #155724;
}
.table th {
    white-space: nowrap;
}
.rounded-circle {
    transition: all 0.3s ease;
}
.rounded-circle:hover {
    transform: scale(1.1);
}
.card {
    animation: fadeInUp 0.5s ease forwards;
}
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>