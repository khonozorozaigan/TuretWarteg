<?php
// order.php
require_once "config.php";
include "proses/cek_akses.php";
require_akses('order');

$level = isset($hasil['level']) ? $hasil['level'] : 0;
$current_user_id = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : 0;

// Query berdasarkan level
if ($level == 1) { // Admin - lihat semua
    $query_pesanan = "SELECT p.*, u.username FROM tb_pesanan p 
                      LEFT JOIN tb_user u ON p.id_user = u.id 
                      ORDER BY p.id_pesanan DESC";
} else { // Pelanggan - lihat sendiri
    $query_pesanan = "SELECT p.*, u.username FROM tb_pesanan p 
                      LEFT JOIN tb_user u ON p.id_user = u.id 
                      WHERE p.id_user = $current_user_id 
                      ORDER BY p.id_pesanan DESC";
}

$result_pesanan = mysqli_query($conn, $query_pesanan);

// ============================================================
// PENTING: Tampung semua data pesanan ke dalam array PHP dulu
// supaya bisa di-loop dua kali:
//   Loop 1 → render baris tabel
//   Loop 2 → render semua modal (di LUAR tabel)
// Ini solusi utama bug layout: modal <div> tidak boleh
// berada di dalam <tbody>, browser akan membuangnya keluar
// dan merusak struktur halaman.
// ============================================================
$orders = [];
if ($result_pesanan) {
    while ($row = mysqli_fetch_assoc($result_pesanan)) {
        // Ambil detail produk sekaligus untuk setiap pesanan
        $detail_result = mysqli_query($conn, 
            "SELECT dp.*, p.nama_produk 
             FROM tb_detail_pesanan dp 
             JOIN tb_produk p ON dp.id_produk = p.id_produk 
             WHERE dp.id_pesanan = " . intval($row['id_pesanan'])
        );
        $row['details'] = [];
        if ($detail_result) {
            while ($d = mysqli_fetch_assoc($detail_result)) {
                $row['details'][] = $d;
            }
        }
        $orders[] = $row;
    }
}

// Tampilkan message jika ada - TOAST (tidak mengubah scroll halaman)
if (isset($_SESSION['message'])) {
    $msg_type = $_SESSION['message_type'];
    $msg_text = $_SESSION['message'];
    $toast_bg = $msg_type == 'success' ? '#28a745' : ($msg_type == 'danger' ? '#dc3545' : '#ffc107');
    $toast_icon = $msg_type == 'success' ? 'check-circle-fill' : 'exclamation-circle-fill';
    $toast_color = $msg_type == 'warning' ? 'color:#333;' : 'color:white;';
    echo '
    <!-- TOAST NOTIFICATION -->
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index:9999;">
        <div id="orderToast" class="toast align-items-center border-0 show" role="alert" 
             style="background:' . $toast_bg . ';border-radius:14px;box-shadow:0 8px 30px rgba(0,0,0,0.2);min-width:300px;">
            <div class="d-flex">
                <div class="toast-body fw-semibold" style="' . $toast_color . 'padding:14px 16px;">
                    <i class="bi bi-' . $toast_icon . ' me-2"></i>' . $msg_text . '
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        var toastEl = document.getElementById("orderToast");
        if (toastEl) {
            var toast = new bootstrap.Toast(toastEl, { delay: 4000 });
            toast.show();
            toastEl.addEventListener("hidden.bs.toast", function() {
                toastEl.parentElement.remove();
            });
        }
    });
    </script>';
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}

// Helper: badge class berdasarkan status
function statusBadgeClass($status) {
    switch ($status) {
        case 'pending':  return 'bg-warning text-dark';
        case 'proses':   return 'bg-info';
        case 'selesai':  return 'bg-success';
        default:         return 'bg-danger';
    }
}

// Helper: label status
function statusLabel($status) {
    $labels = ['pending' => 'Pending', 'proses' => 'Proses', 'selesai' => 'Selesai', 'batal' => 'Batal'];
    return $labels[$status] ?? ucfirst($status);
}

// Helper: label metode pembayaran
function metodeLabel($metode) {
    $labels = ['cash' => 'Tunai', 'qris' => 'QRIS', 'bank_transfer' => 'Transfer', 'e_wallet' => 'E-Wallet'];
    return $labels[$metode] ?? ucfirst($metode);
}
?>

<?php if ($level == 1): ?>
<!-- ============================================ -->
<!-- TAMPILAN ADMIN -->
<!-- ============================================ -->
<div class="col-lg-9 mt-2">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #541A1A; color: white;">
            <span>
                <i class="bi bi-clock-history me-2"></i> Pesanan Yang Masuk
            </span>
            <span class="badge bg-light text-dark"><?php echo count($orders); ?> Pesanan</span>
        </div>
        <div class="card-body">
            <!-- Search & Filter -->
            <div class="row mb-3 g-2">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" id="searchOrder" placeholder="Cari pesanan...">
                    </div>
                </div>
                <div class="col-md-4">
                    <select class="form-select" id="filterStatus">
                        <option value="">Semua Status</option>
                        <option value="pending">Pending</option>
                        <option value="proses">Proses</option>
                        <option value="selesai">Selesai</option>
                        <option value="batal">Batal</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped" id="orderTable">
                    <thead class="table-dark">
                        <tr>
                            <th style="width:8%;">Kode</th>
                            <th style="width:15%;">Nama</th>
                            <th style="width:17%;">Tanggal</th>
                            <th style="width:15%;">Total</th>
                            <th style="width:12%;">Status</th>
                            <th style="width:10%;">Metode</th>
                            <th style="width:23%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($orders) > 0): ?>
                            <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><strong>#<?php echo $order['id_pesanan']; ?></strong></td>
                                <td><?php echo htmlspecialchars($order['username'] ?? 'Unknown'); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($order['tanggal_pesanan'])); ?></td>
                                <td class="fw-bold">Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?></td>
                                <td>
                                    <span class="badge <?php echo statusBadgeClass($order['status']); ?>"
                                          style="font-size:0.75rem;padding:4px 10px;min-width:65px;display:inline-block;">
                                        <?php echo statusLabel($order['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary" style="font-size:0.7rem;padding:3px 8px;">
                                        <?php echo metodeLabel($order['metode_pembayaran'] ?? 'cash'); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <!-- Tombol Detail -->
                                        <button class="btn btn-primary btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalDetail<?php echo $order['id_pesanan']; ?>"
                                                title="Detail Pesanan">
                                            <i class="bi bi-eye"></i> Detail
                                        </button>

                                        <!-- Tombol Edit -->
                                        <?php if ($order['status'] != 'selesai' && $order['status'] != 'batal'): ?>
                                        <button class="btn btn-warning btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalUpdate<?php echo $order['id_pesanan']; ?>"
                                                title="Edit Status">
                                            <i class="bi bi-pencil"></i> Edit
                                        </button>
                                        <?php else: ?>
                                        <button class="btn btn-secondary btn-sm" disabled title="Pesanan sudah selesai/batal">
                                            <i class="bi bi-pencil"></i> Edit
                                        </button>
                                        <?php endif; ?>

                                        <!-- Tombol Hapus -->
                                        <?php if ($order['status'] != 'selesai'): ?>
                                        <form action="proses/crud_produk.php" method="post" class="d-inline"
                                              onsubmit="return confirm('Yakin hapus pesanan #<?php echo $order['id_pesanan']; ?>?')">
                                            <input type="hidden" name="action" value="delete_order">
                                            <input type="hidden" name="id_pesanan" value="<?php echo $order['id_pesanan']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus Pesanan">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                        <?php else: ?>
                                        <button class="btn btn-secondary btn-sm" disabled title="Pesanan selesai tidak bisa dihapus">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="bi bi-inbox display-4 text-muted d-block mb-2"></i>
                                <p class="text-muted">Belum ada pesanan masuk</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <!-- END table -->

            <div class="row mt-3 align-items-center">
                <div class="col-md-6">
                    <small class="text-muted">
                        <i class="bi bi-info-circle"></i> Menampilkan <?php echo count($orders); ?> pesanan
                    </small>
                </div>
                <div class="col-md-6 text-end">
                    <nav>
                        <ul class="pagination pagination-sm justify-content-end">
                            <li class="page-item disabled"><a class="page-link" href="#">«</a></li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">»</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
        <!-- END card-body -->
    </div>
    <!-- END card -->

    <!-- ================================================================ -->
    <!-- SEMUA MODAL DI SINI — DI LUAR TABEL                             -->
    <!-- Inilah kunci perbaikan: modal <div> TIDAK BOLEH berada di dalam  -->
    <!-- <tbody>/<tr>/<td>. Letakkan setelah </table> atau </div> card.   -->
    <!-- ================================================================ -->
    <?php foreach ($orders as $order): ?>

    <!-- MODAL DETAIL -->
    <div class="modal fade" id="modalDetail<?php echo $order['id_pesanan']; ?>" tabindex="-1"
         aria-labelledby="modalDetailLabel<?php echo $order['id_pesanan']; ?>" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background-color:#541A1A;color:white;">
                    <h5 class="modal-title" id="modalDetailLabel<?php echo $order['id_pesanan']; ?>">
                        <i class="bi bi-receipt me-2"></i> Detail Pesanan #<?php echo $order['id_pesanan']; ?>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Info 2 kolom -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card bg-light mb-2">
                                <div class="card-body py-2">
                                    <table class="table table-sm table-borderless mb-0">
                                        <tr>
                                            <td style="width:40%;"><strong>Kode Pesanan</strong></td>
                                            <td>: <strong>#<?php echo $order['id_pesanan']; ?></strong></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Nama</strong></td>
                                            <td>: <?php echo htmlspecialchars($order['username'] ?? 'Unknown'); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Tanggal</strong></td>
                                            <td>: <?php echo date('d/m/Y H:i', strtotime($order['tanggal_pesanan'])); ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light mb-2">
                                <div class="card-body py-2">
                                    <table class="table table-sm table-borderless mb-0">
                                        <tr>
                                            <td style="width:40%;"><strong>Status</strong></td>
                                            <td>:
                                                <span class="badge <?php echo statusBadgeClass($order['status']); ?>">
                                                    <?php echo statusLabel($order['status']); ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Metode</strong></td>
                                            <td>: <?php echo metodeLabel($order['metode_pembayaran'] ?? 'cash'); ?></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Alamat</strong></td>
                                            <td>: <?php echo nl2br(htmlspecialchars($order['alamat_pengiriman'] ?? '-')); ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Catatan -->
                    <?php if (!empty($order['catatan'])): ?>
                    <div class="alert alert-info mt-2">
                        <i class="bi bi-pencil me-1"></i>
                        <strong>Catatan:</strong> <?php echo nl2br(htmlspecialchars($order['catatan'])); ?>
                    </div>
                    <?php endif; ?>

                    <!-- Detail Produk -->
                    <h6 class="fw-bold mt-3 mb-2">
                        <i class="bi bi-box-seam me-1"></i> Detail Produk
                    </h6>

                    <?php if (count($order['details']) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="table-dark">
                                <tr>
                                    <th style="width:50%;">Produk</th>
                                    <th style="width:15%;" class="text-center">Jumlah</th>
                                    <th style="width:17%;" class="text-end">Harga</th>
                                    <th style="width:18%;" class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($order['details'] as $detail): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($detail['nama_produk']); ?></td>
                                    <td class="text-center"><?php echo $detail['jumlah']; ?></td>
                                    <td class="text-end">Rp <?php echo number_format($detail['harga_satuan'], 0, ',', '.'); ?></td>
                                    <td class="text-end">Rp <?php echo number_format($detail['subtotal'], 0, ',', '.'); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr class="table-success fw-bold">
                                    <td colspan="3" class="text-end">Total</td>
                                    <td class="text-end">Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-warning text-center py-4">
                        <i class="bi bi-exclamation-triangle-fill display-6 d-block mb-2"></i>
                        <p class="mb-0">Tidak ada detail produk untuk pesanan ini.</p>
                        <small class="text-muted">Pesanan mungkin telah dihapus atau belum memiliki produk.</small>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <?php if ($order['status'] == 'selesai'): ?>
                    <a href="/TuretCoffe/report" class="btn btn-sm btn-success">
                        <i class="bi bi-file-earmark-bar-graph"></i> Lihat Laporan
                    </a>
                    <?php endif; ?>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- END MODAL DETAIL -->

    <!-- MODAL UPDATE STATUS (hanya untuk status yang masih bisa diubah) -->
    <?php if ($order['status'] != 'selesai' && $order['status'] != 'batal'): ?>
    <div class="modal fade" id="modalUpdate<?php echo $order['id_pesanan']; ?>" tabindex="-1"
         aria-labelledby="modalUpdateLabel<?php echo $order['id_pesanan']; ?>" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="proses/update_order.php" method="post"
                      id="formUpdate<?php echo $order['id_pesanan']; ?>">
                    <div class="modal-header" style="background-color:#541A1A;color:white;">
                        <h5 class="modal-title" id="modalUpdateLabel<?php echo $order['id_pesanan']; ?>">
                            <i class="bi bi-pencil-square me-2"></i> Update Status #<?php echo $order['id_pesanan']; ?>
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id_pesanan" value="<?php echo $order['id_pesanan']; ?>">
                        <div class="mb-3">
                            <label class="form-label fw-bold"><i class="bi bi-tag"></i> Status</label>
                            <select name="status" class="form-select">
                                <option value="pending"  <?php echo $order['status'] == 'pending'  ? 'selected' : ''; ?>>Pending</option>
                                <option value="proses"   <?php echo $order['status'] == 'proses'   ? 'selected' : ''; ?>>Proses</option>
                                <option value="selesai"  <?php echo $order['status'] == 'selesai'  ? 'selected' : ''; ?>>Selesai</option>
                                <option value="batal"    <?php echo $order['status'] == 'batal'    ? 'selected' : ''; ?>>Batal</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold"><i class="bi bi-arrow-right-circle"></i> Progres</label>
                            <select name="status_progres" class="form-select">
                                <option value="dibuat"   <?php echo (($order['status_progres'] ?? 'dibuat') == 'dibuat')   ? 'selected' : ''; ?>>Dibuat</option>
                                <option value="diproses" <?php echo (($order['status_progres'] ?? '') == 'diproses') ? 'selected' : ''; ?>>Diproses</option>
                                <option value="selesai"  <?php echo (($order['status_progres'] ?? '') == 'selesai')  ? 'selected' : ''; ?>>Selesai</option>
                                <option value="diterima" <?php echo (($order['status_progres'] ?? '') == 'diterima') ? 'selected' : ''; ?>>Diterima</option>
                            </select>
                        </div>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i>
                            Status saat ini: <strong><?php echo statusLabel($order['status']); ?></strong>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle"></i> Batal
                        </button>
                        <button type="submit" class="btn" style="background-color:#541A1A;color:white;"
                                id="updateBtn<?php echo $order['id_pesanan']; ?>">
                            <i class="bi bi-check-circle"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- END MODAL UPDATE -->
    <?php endif; ?>

    <?php endforeach; ?>
    <!-- END semua modal admin -->

    <div style="height:20px;"></div>
</div>
<!-- END col-lg-9 admin -->

<?php else: ?>
<!-- ============================================ -->
<!-- TAMPILAN PELANGGAN -->
<!-- ============================================ -->
<div class="col-lg-9 mt-2">

    <!-- KERANJANG BELANJA -->
    <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0):
        // Hitung total keranjang
        $total = 0;
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['harga'] * $item['qty'];
        }
    ?>
    <div class="card shadow-sm mb-4">
        <div class="card-header" style="background-color: #f8f9fa; border-bottom: 2px solid #541A1A;">
            <h5 class="mb-0 fw-bold" style="color: #541A1A;">
                <i class="bi bi-cart-fill me-2"></i> Keranjang Belanja
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%;">No</th>
                            <th style="width:25%;">Produk</th>
                            <th style="width:20%;">Varian</th>
                            <th style="width:15%;">Harga</th>
                            <th style="width:10%;">Jumlah</th>
                            <th style="width:15%;">Sub Total</th>
                            <th style="width:10%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($_SESSION['cart'] as $key => $item):
                            $subtotal = $item['harga'] * $item['qty'];
                            list($id_produk, $id_varian, $id_user) = explode('_', $key);
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><strong><?php echo htmlspecialchars($item['nama_produk']); ?></strong></td>
                            <td>
                                <?php if (isset($item['varian_berat']) && $item['varian_berat'] != 'Aksesoris' && $item['varian_berat'] != 'Tanpa Varian'): ?>
                                <span class="badge bg-info"><?php echo $item['varian_berat']; ?></span>
                                <?php endif; ?>
                                <?php if (isset($item['suhu']) && $item['suhu']): ?>
                                <span class="badge <?php echo $item['suhu'] == 'panas' ? 'bg-danger' : 'bg-primary'; ?>">
                                    <?php echo ucfirst($item['suhu']); ?>
                                </span>
                                <?php endif; ?>
                            </td>
                            <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                            <td><?php echo $item['qty']; ?></td>
                            <td class="fw-bold">Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                            <td>
                                <button class="btn btn-danger btn-sm remove-item" data-key="<?php echo $key; ?>">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-success">
                            <td colspan="5" class="text-end fw-bold fs-5">Total</td>
                            <td colspan="2" class="fw-bold fs-5 text-success">Rp <?php echo number_format($total, 0, ',', '.'); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white">
            <div class="row g-2">
                <div class="col-md-6">
                    <a href="/TuretCoffe/menu" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Lanjut Belanja
                    </a>
                </div>
                <div class="col-md-6 text-md-end">
                    <?php if (has_akses('checkout')): ?>
                    <button type="button" class="btn" style="background-color: #28a745; color: white;"
                            data-bs-toggle="modal" data-bs-target="#modalCheckout">
                        <i class="bi bi-check-circle"></i> Checkout
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CHECKOUT — di luar tabel keranjang -->
    <div class="modal fade" id="modalCheckout" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="/TuretCoffe/proses/checkout_action.php" method="post" id="checkoutForm">
                    <div class="modal-header" style="background-color: #541A1A; color: white;">
                        <h5 class="modal-title"><i class="bi bi-credit-card"></i> Checkout</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="action" value="checkout">
                        <div class="mb-3">
                            <label class="form-label fw-bold"><i class="bi bi-geo-alt"></i> Alamat Pengiriman</label>
                            <textarea name="alamat" class="form-control" rows="3"
                                      placeholder="Masukkan alamat lengkap pengiriman" required
                                      oninput="this.classList.remove('is-invalid')"></textarea>
                            <div class="invalid-feedback">Alamat pengiriman wajib diisi!</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold"><i class="bi bi-credit-card"></i> Metode Pembayaran</label>
                            <select name="metode_pembayaran" class="form-select">
                                <option value="cash">Tunai (Cash)</option>
                                <option value="qris">QRIS</option>
                                <option value="bank_transfer">Transfer Bank</option>
                                <option value="e_wallet">E-Wallet</option>
                            </select>
                        </div>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> Total yang harus dibayar:
                            <strong>Rp <?php echo number_format($total, 0, ',', '.'); ?></strong>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn" style="background-color: #28a745; color: white;"
                                id="btnCheckout">
                            <i class="bi bi-check-circle"></i> Bayar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- END MODAL CHECKOUT -->

    <?php else: ?>
    <!-- Keranjang kosong -->
    <div class="card shadow-sm mb-4">
        <div class="card-header" style="background-color: #f8f9fa; border-bottom: 2px solid #541A1A;">
            <h5 class="mb-0 fw-bold" style="color: #541A1A;">
                <i class="bi bi-cart-fill me-2"></i> Keranjang Belanja
            </h5>
        </div>
        <div class="card-body text-center py-5">
            <i class="bi bi-cart-x display-1 text-muted"></i>
            <p class="text-muted mt-3">Keranjang belanja kosong</p>
            <a href="/TuretCoffe/menu" class="btn" style="background-color: #541A1A; color: white;">
                <i class="bi bi-cup-hot-fill"></i> Lihat Menu
            </a>
        </div>
    </div>
    <?php endif; ?>

    <!-- HISTORY PESANAN -->
    <div class="card shadow-sm">
        <div class="card-header" style="background-color: #f8f9fa; border-bottom: 2px solid #541A1A;">
            <h5 class="mb-0 fw-bold" style="color: #541A1A;">
                <i class="bi bi-clock-history me-2"></i> Riwayat Pesanan
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%;">No</th>
                            <th style="width:15%;">Kode</th>
                            <th style="width:20%;">Tanggal</th>
                            <th style="width:20%;">Total</th>
                            <th style="width:15%;">Status</th>
                            <th style="width:25%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($orders) > 0): ?>
                            <?php
                            $no = 1;
                            foreach ($orders as $order):
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><strong>#<?php echo $order['id_pesanan']; ?></strong></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($order['tanggal_pesanan'])); ?></td>
                                <td>Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?></td>
                                <td>
                                    <span class="badge <?php echo statusBadgeClass($order['status']); ?>">
                                        <?php echo statusLabel($order['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-primary btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalDetailPelanggan<?php echo $order['id_pesanan']; ?>">
                                        <i class="bi bi-eye"></i> Detail
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="bi bi-inbox display-4 text-muted d-block mb-2"></i>
                                <p class="text-muted">Belum ada riwayat pesanan</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white">
            <small class="text-muted">Total <?php echo count($orders); ?> pesanan</small>
        </div>
    </div>
    <!-- END HISTORY PESANAN card -->

    <!-- SEMUA MODAL DETAIL PELANGGAN — di luar tabel -->
    <?php foreach ($orders as $order): ?>
    <div class="modal fade" id="modalDetailPelanggan<?php echo $order['id_pesanan']; ?>" tabindex="-1"
         aria-labelledby="modalDetailPelangganLabel<?php echo $order['id_pesanan']; ?>" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background-color:#541A1A;color:white;">
                    <h5 class="modal-title" id="modalDetailPelangganLabel<?php echo $order['id_pesanan']; ?>">
                        Detail Pesanan #<?php echo $order['id_pesanan']; ?>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card bg-light mb-2">
                                <div class="card-body py-2">
                                    <table class="table table-sm table-borderless mb-0">
                                        <tr>
                                            <td style="width:40%;"><strong>Kode</strong></td>
                                            <td>: <strong>#<?php echo $order['id_pesanan']; ?></strong></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Tanggal</strong></td>
                                            <td>: <?php echo date('d/m/Y H:i', strtotime($order['tanggal_pesanan'])); ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light mb-2">
                                <div class="card-body py-2">
                                    <table class="table table-sm table-borderless mb-0">
                                        <tr>
                                            <td style="width:40%;"><strong>Status</strong></td>
                                            <td>:
                                                <span class="badge <?php echo statusBadgeClass($order['status']); ?>">
                                                    <?php echo statusLabel($order['status']); ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Metode</strong></td>
                                            <td>: <?php echo metodeLabel($order['metode_pembayaran'] ?? 'cash'); ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold mt-3">Detail Produk</h6>

                    <?php if (count($order['details']) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="table-dark">
                                <tr>
                                    <th>Produk</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($order['details'] as $detail): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($detail['nama_produk']); ?></td>
                                    <td class="text-center"><?php echo $detail['jumlah']; ?></td>
                                    <td class="text-end">Rp <?php echo number_format($detail['harga_satuan'], 0, ',', '.'); ?></td>
                                    <td class="text-end">Rp <?php echo number_format($detail['subtotal'], 0, ',', '.'); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr class="table-success fw-bold">
                                    <td colspan="3" class="text-end">Total</td>
                                    <td class="text-end">Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-warning text-center py-3">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <p class="mb-0">Tidak ada detail produk untuk pesanan ini.</p>
                    </div>
                    <?php endif; ?>

                    <div class="mt-3">
                        <p><strong>Alamat:</strong> <?php echo nl2br(htmlspecialchars($order['alamat_pengiriman'] ?? '-')); ?></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <?php if ($order['status'] == 'selesai'): ?>
                    <a href="/TuretCoffe/menu" class="btn btn-sm"
                       style="background-color:#d4a373;color:#3a1212;font-weight:600;">
                        <i class="bi bi-cup-hot-fill"></i> Pesan Lagi
                    </a>
                    <?php endif; ?>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <!-- END semua modal pelanggan -->

    <div style="height:20px;"></div>
</div>
<!-- END col-lg-9 pelanggan -->

<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Hapus item dari keranjang ──────────────────────────────────
    document.querySelectorAll('.remove-item').forEach(function (btn) {
        btn.addEventListener('click', function () {
            let key = this.dataset.key;
            if (confirm('Hapus item ini dari keranjang?')) {
                let formData = new FormData();
                formData.append('action', 'remove');
                let parts = key.split('_');
                formData.append('id_produk', parts[0]);
                formData.append('id_varian', parts[1]);
                formData.append('id_user',   parts[2]);

                fetch('/TuretCoffe/proses/cart_action.php', { method: 'POST', body: formData })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) location.reload();
                        else alert(data.message || 'Gagal menghapus item');
                    })
                    .catch(err => alert('Terjadi kesalahan: ' + err));
            }
        });
    });

    // ── Checkout form submit ───────────────────────────────────────
    document.getElementById('checkoutForm')?.addEventListener('submit', function (e) {
        var alamat = this.querySelector('[name="alamat"]').value.trim();
        if (!alamat) {
            e.preventDefault();
            this.querySelector('[name="alamat"]').focus();
            this.querySelector('[name="alamat"]').classList.add('is-invalid');
            return false;
        }
        let btn = document.getElementById('btnCheckout');
        btn.disabled = true;
        btn.innerHTML = '<i class="bi bi-spinner bi-spin"></i> Memproses...';
        return true;
    });

    // ── Update form submit (tiap pesanan) ─────────────────────────
    document.querySelectorAll('[id^="formUpdate"]').forEach(function (form) {
        form.addEventListener('submit', function () {
            let id  = form.id.replace('formUpdate', '');
            let btn = document.getElementById('updateBtn' + id);
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="bi bi-spinner bi-spin"></i> Menyimpan...';
            }
            return true;
        });
    });

    // ── Search & filter tabel admin ───────────────────────────────
    const searchInput  = document.getElementById('searchOrder');
    const filterStatus = document.getElementById('filterStatus');

    function filterTable() {
        let search = searchInput?.value?.toLowerCase() || '';
        let status = filterStatus?.value?.toLowerCase() || '';
        document.querySelectorAll('#orderTable tbody tr').forEach(function (row) {
            let text      = row.textContent.toLowerCase();
            let rowStatus = row.querySelector('.badge')?.textContent?.toLowerCase() || '';
            row.style.display = (text.includes(search) && (!status || rowStatus.includes(status))) ? '' : 'none';
        });
    }

    searchInput?.addEventListener('keyup',  filterTable);
    filterStatus?.addEventListener('change', filterTable);
});
</script>

<style>
/* ── Tabel ── */
.table th { white-space: nowrap; font-weight: 600; vertical-align: middle; }
.table td { vertical-align: middle; padding: 10px 12px; }

/* ── Pagination ── */
.pagination .page-item.active .page-link { background-color: #541A1A; border-color: #541A1A; color: white; }
.pagination .page-link { color: #541A1A; }
.pagination .page-link:hover { background-color: rgba(84,26,26,.1); }

/* ── Badge ── */
.badge { font-weight: 500; }

/* ── Modal ── */
.modal-header { border-bottom: none; }
.modal-footer { border-top: none; }
.table-borderless td { padding: 4px 8px; }

/* ── Table accent ── */
.table-striped > tbody > tr:nth-of-type(odd) > * { --bs-table-accent-bg: rgba(84,26,26,.03); }
.table-hover   > tbody > tr:hover              > * { --bs-table-accent-bg: rgba(84,26,26,.07); }

/* ── Responsive ── */
@media (max-width: 768px) {
    .table td, .table th { padding: 6px 8px; font-size: .8rem; }
    .d-flex.gap-1 { flex-wrap: wrap; }
    .btn-sm { font-size: .7rem; padding: 2px 6px; }
}
</style>