<?php
// report.php
require_once "config.php";
include "proses/cek_akses.php";

// Hanya Admin
if ($hasil['level'] != 1) {
    echo '<div class="col-lg-9 mt-2">
            <div class="card">
                <div class="card-body text-center text-danger py-5">
                    <i class="bi bi-shield-exclamation display-1 text-danger"></i>
                    <h4 class="mt-3">Akses Ditolak</h4>
                    <p class="text-muted">Anda tidak memiliki akses ke halaman ini</p>
                </div>
            </div>
          </div>';
    return;
}

// Statistics (all time)
$total_produk     = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_produk"))['total'];
$total_pesanan    = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_pesanan"))['total'];
$total_pendapatan = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(total_harga) as total FROM tb_pesanan WHERE status='selesai'"))['total'];
$total_user       = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_user"))['total'];
$total_pending    = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_pesanan WHERE status='pending'"))['total'];
$total_selesai    = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_pesanan WHERE status='selesai'"))['total'];
$total_batal      = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_pesanan WHERE status='batal'"))['total'];

// Monthly revenue
$monthly_revenue = mysqli_query($conn, "SELECT 
    DATE_FORMAT(tanggal_pesanan, '%Y-%m') as bulan,
    SUM(total_harga) as pendapatan,
    COUNT(*) as jumlah_pesanan
    FROM tb_pesanan 
    WHERE status='selesai' 
    GROUP BY bulan 
    ORDER BY bulan ASC 
    LIMIT 12");

// Top products
$top_products = mysqli_query($conn, "SELECT 
    p.nama_produk,
    SUM(dp.jumlah) as terjual,
    SUM(dp.subtotal) as total_revenue
    FROM tb_detail_pesanan dp
    JOIN tb_produk p ON dp.id_produk = p.id_produk
    JOIN tb_pesanan ps ON dp.id_pesanan = ps.id_pesanan
    WHERE ps.status='selesai'
    GROUP BY dp.id_produk
    ORDER BY terjual DESC
    LIMIT 5");

// All orders
$all_orders = mysqli_query($conn, "SELECT 
    ps.id_pesanan, ps.tanggal_pesanan, ps.total_harga, ps.status, 
    ps.metode_pembayaran, ps.alamat_pengiriman,
    u.username
    FROM tb_pesanan ps
    LEFT JOIN tb_user u ON ps.id_user = u.id
    ORDER BY ps.id_pesanan DESC");

// Status counts
$status_counts = [];
$status_q = mysqli_query($conn, "SELECT status, COUNT(*) as jml FROM tb_pesanan GROUP BY status");
while ($s = mysqli_fetch_array($status_q)) $status_counts[$s['status']] = $s['jml'];

// Collect monthly data
$m_labels = []; $m_values = []; $m_counts = [];
while ($row = mysqli_fetch_array($monthly_revenue)) {
    $m_labels[] = $row['bulan'];
    $m_values[] = (float)$row['pendapatan'];
    $m_counts[] = (int)$row['jumlah_pesanan'];
}

// Collect top products
$tp_labels = []; $tp_values = []; $tp_revenue = [];
$top_products_data = [];
mysqli_data_seek($top_products, 0);
while ($p = mysqli_fetch_array($top_products)) {
    $tp_labels[]  = $p['nama_produk'];
    $tp_values[]  = (int)$p['terjual'];
    $tp_revenue[] = (float)$p['total_revenue'];
    $top_products_data[] = $p;
}

// Orders for table
$orders_table = [];
while ($o = mysqli_fetch_array($all_orders)) $orders_table[] = $o;

$avg_monthly = count($m_values) > 0 ? array_sum($m_values)/count($m_values) : 0;
$last_month  = count($m_values) > 0 ? end($m_values) : 0;
$conv_rate   = $total_pesanan > 0 ? round(($total_selesai/$total_pesanan)*100, 1) : 0;
?>

<style>
/* ===================== REPORT STYLES ===================== */
:root {
    --coffee:       #541A1A;
    --coffee-dark:  #2c0a0a;
    --coffee-mid:   #7B2D2D;
    --coffee-light: #f5e8e8;
    --gold:         #C8930A;
    --green-ok:     #1D6F42;
    --shadow-sm:    0 2px 12px rgba(0,0,0,0.06);
    --shadow-md:    0 6px 24px rgba(0,0,0,0.10);
    --radius:       18px;
}

.rpt-wrap { padding-bottom: 40px; }

/* === HERO BANNER === */
.rpt-hero {
    background: linear-gradient(135deg, #2c0a0a 0%, #541A1A 55%, #8B2E2E 100%);
    border-radius: var(--radius);
    padding: 28px 32px;
    color: white;
    position: relative;
    overflow: hidden;
    margin-bottom: 22px;
}
.rpt-hero::before {
    content: '';
    position: absolute; right: -40px; top: -40px;
    width: 220px; height: 220px;
    background: rgba(255,255,255,0.04);
    border-radius: 50%;
}
.rpt-hero::after {
    content: '\f55a'; /* bi-graph-up-arrow */
    font-family: "bootstrap-icons";
    position: absolute; right: 32px; bottom: -10px;
    font-size: 7rem; opacity: 0.06; line-height: 1;
}
.rpt-hero-top { display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 16px; }
.rpt-hero-badge {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.22);
    border-radius: 50px; padding: 4px 14px; font-size: 0.76rem; font-weight: 700;
    letter-spacing: 0.5px; margin-bottom: 10px; backdrop-filter: blur(4px);
}
.rpt-hero h2 { font-size: 1.55rem; font-weight: 900; margin: 0 0 6px; }
.rpt-hero p  { font-size: 0.85rem; opacity: 0.75; margin: 0; }
.rpt-hero-actions { display: flex; gap: 10px; flex-wrap: wrap; }
.btn-hero-action {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 10px 20px; border-radius: 12px;
    font-size: 0.86rem; font-weight: 700; border: none; cursor: pointer;
    transition: all 0.22s; text-decoration: none;
}
.btn-ha-print  { background: white; color: var(--coffee); box-shadow: 0 4px 16px rgba(0,0,0,0.2); }
.btn-ha-print:hover  { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.25); color: var(--coffee); }
.btn-ha-excel  { background: rgba(29,111,66,0.9); color: white; border: 2px solid rgba(255,255,255,0.2); }
.btn-ha-excel:hover  { background: var(--green-ok); transform: translateY(-2px); box-shadow: 0 8px 22px rgba(29,111,66,0.45); color: white; }

/* === STAT CARDS === */
.stat-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 14px; margin-bottom: 18px; }
@media(max-width:900px){ .stat-grid { grid-template-columns: repeat(2,1fr); } }
@media(max-width:500px){ .stat-grid { grid-template-columns: 1fr; } }

.rstat {
    background: white; border-radius: var(--radius);
    padding: 20px 22px; box-shadow: var(--shadow-sm);
    display: flex; align-items: flex-start; gap: 14px;
    border-top: 4px solid transparent;
    transition: transform 0.2s, box-shadow 0.2s;
    position: relative; overflow: hidden;
}
.rstat:hover { transform: translateY(-4px); box-shadow: var(--shadow-md); }
.rstat.rs1 { border-top-color: var(--coffee); }
.rstat.rs2 { border-top-color: #A0612A; }
.rstat.rs3 { border-top-color: var(--gold); }
.rstat.rs4 { border-top-color: var(--green-ok); }

.rstat-ico {
    width: 50px; height: 50px; border-radius: 14px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center; font-size: 1.5rem;
}
.rs1 .rstat-ico { background: #fff0f0; color: var(--coffee); }
.rs2 .rstat-ico { background: #fff5ee; color: #A0612A; }
.rs3 .rstat-ico { background: #fffbea; color: var(--gold); }
.rs4 .rstat-ico { background: #eaf7ee; color: var(--green-ok); }

.rstat-val { font-size: 1.6rem; font-weight: 900; color: #1a1a1a; line-height: 1.1; }
.rstat-val.small { font-size: 1.05rem; }
.rstat-lbl { font-size: 0.72rem; color: #aaa; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-top: 3px; }
.rstat-sub { font-size: 0.73rem; color: #888; margin-top: 5px; font-weight: 600; }
.rstat-bg  { position: absolute; right: -8px; bottom: -12px; font-size: 5.5rem; opacity: 0.035; pointer-events: none; }

/* === STATUS PILLS === */
.spill-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 12px; margin-bottom: 18px; }
@media(max-width:700px){ .spill-row { grid-template-columns: repeat(2,1fr); } }
.spill {
    background: white; border-radius: 14px; padding: 16px; text-align: center;
    box-shadow: var(--shadow-sm); border-bottom: 4px solid transparent; transition: transform 0.2s;
}
.spill:hover { transform: translateY(-3px); }
.spill-num { font-size: 1.75rem; font-weight: 900; color: #222; }
.spill-lbl { font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; margin-top: 3px; }
.spill-ico { font-size: 1.3rem; margin-bottom: 6px; }
.sp-a { border-bottom-color: #E59500; } .sp-a .spill-ico,.sp-a .spill-lbl { color: #E59500; }
.sp-b { border-bottom-color: #17A2B8; } .sp-b .spill-ico,.sp-b .spill-lbl { color: #17A2B8; }
.sp-c { border-bottom-color: #1D7A3A; } .sp-c .spill-ico,.sp-c .spill-lbl { color: #1D7A3A; }
.sp-d { border-bottom-color: #DC3545; } .sp-d .spill-ico,.sp-d .spill-lbl { color: #DC3545; }

/* === KPI BAR === */
.kpi-bar {
    background: linear-gradient(135deg, var(--coffee-dark), var(--coffee));
    border-radius: var(--radius); padding: 22px 28px; color: white;
    display: grid; grid-template-columns: 1fr 1px 1fr 1px 1fr; gap: 0;
    margin-bottom: 18px; box-shadow: 0 8px 32px rgba(84,26,26,0.28);
}
@media(max-width:700px){ .kpi-bar { grid-template-columns: 1fr; } .kpi-div { display: none; } }
.kpi-item { text-align: center; padding: 4px 18px; }
.kpi-div { width: 1px; background: rgba(255,255,255,0.12); margin: 4px 0; }
.kpi-lbl { font-size: 0.72rem; opacity: 0.65; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 5px; }
.kpi-val { font-size: 1.55rem; font-weight: 900; line-height: 1; }
.kpi-sub { font-size: 0.76rem; opacity: 0.7; margin-top: 4px; }

/* === CHART CARDS === */
.cc {
    background: white; border-radius: var(--radius);
    box-shadow: var(--shadow-sm); overflow: hidden; margin-bottom: 18px; height: 100%;
}
.cc-head {
    padding: 15px 20px; background: white;
    display: flex; align-items: center; justify-content: space-between;
    border-bottom: 2px solid #faf0f0;
}
.cc-ttl {
    display: flex; align-items: center; gap: 10px;
    font-weight: 800; font-size: 0.92rem; color: #222;
}
.cc-ico {
    width: 32px; height: 32px; border-radius: 9px; flex-shrink: 0;
    background: linear-gradient(135deg, var(--coffee), var(--coffee-mid));
    display: flex; align-items: center; justify-content: center;
    font-size: 0.88rem; color: white;
}
.cc-tag { font-size: 0.71rem; background: var(--coffee-light); color: var(--coffee); padding: 3px 10px; border-radius: 20px; font-weight: 700; }
.cc-body { padding: 20px; }

/* === TOP PRODUCTS LIST === */
.tp-row { display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px solid #fafafa; }
.tp-row:last-child { border-bottom: none; }
.tp-rank { width: 30px; height: 30px; border-radius: 9px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 0.83rem; }
.rk1 { background: linear-gradient(135deg,#FFD700,#FFA500); color: white; }
.rk2 { background: linear-gradient(135deg,#C0C0C0,#A8A8A8); color: white; }
.rk3 { background: linear-gradient(135deg,#CD7F32,#A05020); color: white; }
.rkn { background: #f0f0f0; color: #aaa; }
.tp-info { flex: 1; min-width: 0; }
.tp-name { font-weight: 700; font-size: 0.87rem; color: #333; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.tp-bar  { height: 5px; border-radius: 4px; background: #f0f0f0; margin: 4px 0; }
.tp-fill { height: 100%; border-radius: 4px; background: linear-gradient(90deg, var(--coffee), #C0392B); }
.tp-rev  { font-size: 0.72rem; color: #bbb; }
.tp-sold { font-size: 0.8rem; font-weight: 900; color: var(--coffee); white-space: nowrap; }

/* === TABLE === */
.rpt-tbl-wrap { background: white; border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow-sm); margin-bottom: 22px; }
.rpt-tbl-bar {
    padding: 16px 22px; display: flex; align-items: center;
    justify-content: space-between; border-bottom: 2px solid #faf0f0; flex-wrap: wrap; gap: 10px;
}
.rpt-tbl-bar-title { font-weight: 800; font-size: 0.95rem; color: #222; display: flex; align-items: center; gap: 8px; }
.tbl-cnt { font-size: 0.75rem; background: var(--coffee-light); color: var(--coffee); padding: 3px 10px; border-radius: 20px; font-weight: 800; }
.srch-box {
    display: flex; align-items: center; gap: 8px;
    background: #f9f9f9; border: 1.5px solid #eee; border-radius: 10px; padding: 7px 14px;
}
.srch-box input { border: none; background: transparent; outline: none; font-size: 0.83rem; color: #333; width: 130px; }
.srch-box:focus-within { border-color: var(--coffee); }

.rtbl { width: 100%; border-collapse: collapse; font-size: 0.85rem; }
.rtbl thead th {
    background: var(--coffee-dark); color: white;
    padding: 12px 15px; text-align: left;
    font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;
}
.rtbl tbody td { padding: 11px 15px; border-bottom: 1px solid #f7f7f7; color: #333; vertical-align: middle; }
.rtbl tbody tr:last-child td { border-bottom: none; }
.rtbl tbody tr:hover td { background: #fdf5f5; }
.td-id   { font-weight: 900; color: var(--coffee); }
.td-tot  { font-weight: 700; }
.td-addr { max-width: 120px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 0.78rem; color: #999; }
.td-met  { font-size: 0.79rem; color: #666; }
.sbadge {
    display: inline-block; padding: 3px 12px; border-radius: 20px;
    font-size: 0.72rem; font-weight: 800; letter-spacing: 0.2px;
}
.sb-pending { background: #fff3cd; color: #856404; }
.sb-proses  { background: #d1ecf1; color: #0c5460; }
.sb-selesai { background: #d4edda; color: #155724; }
.sb-batal   { background: #f8d7da; color: #721c24; }

.tbl-foot { padding: 12px 22px; border-top: 1px solid #f5f5f5; display: flex; align-items: center; justify-content: space-between; font-size: 0.81rem; color: #aaa; }

/* === PRINT === */
@media print {
    .no-print, nav.navbar, .col-lg-3, header { display: none !important; }
    .col-lg-9 { width: 100% !important; max-width: 100% !important; flex: 0 0 100% !important; padding: 8px !important; }
    .print-show { display: block !important; }
    .rpt-hero, .kpi-bar { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .cc, .rstat, .spill, .rpt-tbl-wrap { box-shadow: none !important; border: 1px solid #e0e0e0 !important; break-inside: avoid; }
    .rtbl thead th { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    body { font-size: 11px; }
    .row { display: flex !important; flex-wrap: wrap; }
    .col-lg-8 { flex: 0 0 66%; max-width: 66%; }
    .col-lg-4 { flex: 0 0 34%; max-width: 34%; }
    .col-lg-6 { flex: 0 0 50%; max-width: 50%; }
    canvas { max-height: 180px !important; }
    .stat-grid { grid-template-columns: repeat(4,1fr); }
    .spill-row { grid-template-columns: repeat(4,1fr); }
}
.print-show { display: none; }
.print-header {
    text-align: center; padding: 16px 0 14px;
    border-bottom: 3px solid var(--coffee); margin-bottom: 18px;
}
.print-header h2 { color: var(--coffee); font-weight: 900; font-size: 1.4rem; margin: 0; }
.print-header h4 { color: #444; font-size: 1rem; margin: 4px 0 0; }
.print-header p  { color: #888; font-size: 0.8rem; margin: 4px 0 0; }
</style>

<!-- ============ HTML ============ -->
<div class="col-lg-9 mt-2">
<div class="rpt-wrap" id="reportContent">

<!-- PRINT HEADER (hidden until print) -->
<div class="print-show print-header" id="printHeader">
    <h2><i class="bi bi-cup-hot-fill"></i> TuretCoffe</h2>
    <h4>Laporan Penjualan &amp; Analitik</h4>
    <p>Dicetak: <?php echo date('d F Y, H:i'); ?> WIB &nbsp;&bull;&nbsp; Admin: <?php echo htmlspecialchars($hasil['username'] ?? 'Admin'); ?></p>
</div>

<!-- HERO BANNER -->
<div class="rpt-hero no-print">
    <div class="rpt-hero-top">
        <div>
            <div class="rpt-hero-badge"><i class="bi bi-bar-chart-fill"></i> Laporan &amp; Analitik</div>
            <h2><i class="bi bi-cup-hot-fill me-2" style="opacity:0.8;"></i>Dashboard Laporan</h2>
            <p>Data real-time &nbsp;&bull;&nbsp; <?php echo date('d F Y'); ?> &nbsp;&bull;&nbsp; <?php echo count($orders_table); ?> total pesanan terdaftar</p>
        </div>
        <div class="rpt-hero-actions">
            <button class="btn-hero-action btn-ha-print" onclick="cetakLaporan()">
                <i class="bi bi-printer-fill"></i> Cetak / PDF
            </button>
            <button class="btn-hero-action btn-ha-excel" onclick="exportExcel()">
                <i class="bi bi-file-earmark-excel-fill"></i> Export Excel
            </button>
        </div>
    </div>
</div>

<!-- MOBILE BUTTONS (print only on small) -->
<div class="d-flex gap-2 mb-3 no-print d-lg-none">
    <button class="btn-hero-action btn-ha-print w-100" onclick="cetakLaporan()" style="justify-content:center;">
        <i class="bi bi-printer-fill"></i> Cetak
    </button>
    <button class="btn-hero-action btn-ha-excel w-100" onclick="exportExcel()" style="justify-content:center;">
        <i class="bi bi-file-earmark-excel-fill"></i> Excel
    </button>
</div>

<!-- STAT CARDS -->
<div class="stat-grid">
    <div class="rstat rs1">
        <div class="rstat-ico"><i class="bi bi-cup-hot-fill"></i></div>
        <div>
            <div class="rstat-val"><?php echo $total_produk; ?></div>
            <div class="rstat-lbl">Total Produk</div>
            <div class="rstat-sub"><i class="bi bi-circle-fill me-1" style="font-size:6px;color:#28a745;"></i>Aktif di katalog</div>
        </div>
        <div class="rstat-bg"><i class="bi bi-cup-hot-fill"></i></div>
    </div>
    <div class="rstat rs2">
        <div class="rstat-ico"><i class="bi bi-cart-check-fill"></i></div>
        <div>
            <div class="rstat-val"><?php echo $total_pesanan; ?></div>
            <div class="rstat-lbl">Total Pesanan</div>
            <div class="rstat-sub"><i class="bi bi-circle-fill me-1" style="font-size:6px;color:#A0612A;"></i><?php echo $conv_rate; ?>% konversi</div>
        </div>
        <div class="rstat-bg"><i class="bi bi-cart-check-fill"></i></div>
    </div>
    <div class="rstat rs3">
        <div class="rstat-ico"><i class="bi bi-cash-stack"></i></div>
        <div>
            <div class="rstat-val small">Rp <?php echo number_format($total_pendapatan ?? 0, 0, ',', '.'); ?></div>
            <div class="rstat-lbl">Total Pendapatan</div>
            <div class="rstat-sub"><i class="bi bi-circle-fill me-1" style="font-size:6px;color:var(--gold);"></i>Dari pesanan selesai</div>
        </div>
        <div class="rstat-bg"><i class="bi bi-cash-stack"></i></div>
    </div>
    <div class="rstat rs4">
        <div class="rstat-ico"><i class="bi bi-people-fill"></i></div>
        <div>
            <div class="rstat-val"><?php echo $total_user; ?></div>
            <div class="rstat-lbl">Total User</div>
            <div class="rstat-sub"><i class="bi bi-circle-fill me-1" style="font-size:6px;color:var(--green-ok);"></i>Terdaftar aktif</div>
        </div>
        <div class="rstat-bg"><i class="bi bi-people-fill"></i></div>
    </div>
</div>

<!-- STATUS PILLS -->
<div class="spill-row">
    <div class="spill sp-a">
        <div class="spill-ico"><i class="bi bi-hourglass-split"></i></div>
        <div class="spill-num"><?php echo $total_pending; ?></div>
        <div class="spill-lbl">Pending</div>
    </div>
    <div class="spill sp-b">
        <div class="spill-ico"><i class="bi bi-arrow-repeat"></i></div>
        <div class="spill-num"><?php echo $status_counts['proses'] ?? 0; ?></div>
        <div class="spill-lbl">Diproses</div>
    </div>
    <div class="spill sp-c">
        <div class="spill-ico"><i class="bi bi-check-circle-fill"></i></div>
        <div class="spill-num"><?php echo $total_selesai; ?></div>
        <div class="spill-lbl">Selesai</div>
    </div>
    <div class="spill sp-d">
        <div class="spill-ico"><i class="bi bi-x-circle-fill"></i></div>
        <div class="spill-num"><?php echo $total_batal; ?></div>
        <div class="spill-lbl">Dibatal</div>
    </div>
</div>

<!-- KPI BAR -->
<div class="kpi-bar no-print">
    <div class="kpi-item">
        <div class="kpi-lbl">Tingkat Konversi</div>
        <div class="kpi-val"><?php echo $conv_rate; ?>%</div>
        <div class="kpi-sub"><?php echo $total_selesai; ?> / <?php echo $total_pesanan; ?> pesanan</div>
    </div>
    <div class="kpi-div"></div>
    <div class="kpi-item">
        <div class="kpi-lbl">Rata-rata / Bulan</div>
        <div class="kpi-val" style="font-size:1.15rem;">Rp <?php echo number_format($avg_monthly, 0, ',', '.'); ?></div>
        <div class="kpi-sub">Pendapatan rata-rata</div>
    </div>
    <div class="kpi-div"></div>
    <div class="kpi-item">
        <div class="kpi-lbl">Pendapatan Bulan Ini</div>
        <div class="kpi-val" style="font-size:1.15rem;">Rp <?php echo number_format($last_month, 0, ',', '.'); ?></div>
        <div class="kpi-sub">Pesanan sudah selesai</div>
    </div>
</div>

<!-- CHARTS ROW 1 -->
<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="cc">
            <div class="cc-head">
                <div class="cc-ttl">
                    <div class="cc-ico"><i class="bi bi-graph-up"></i></div>
                    Tren Pendapatan Bulanan
                </div>
                <span class="cc-tag">12 bulan terakhir</span>
            </div>
            <div class="cc-body">
                <canvas id="revenueChart" style="height:240px;"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="cc">
            <div class="cc-head">
                <div class="cc-ttl">
                    <div class="cc-ico"><i class="bi bi-pie-chart-fill"></i></div>
                    Distribusi Status
                </div>
            </div>
            <div class="cc-body d-flex flex-column align-items-center justify-content-center">
                <canvas id="statusChart" style="height:195px;max-width:195px;"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- CHARTS ROW 2 -->
<div class="row g-3 mb-3">
    <div class="col-lg-6">
        <div class="cc">
            <div class="cc-head">
                <div class="cc-ttl">
                    <div class="cc-ico"><i class="bi bi-trophy-fill"></i></div>
                    Produk Terlaris
                </div>
                <span class="cc-tag">Top 5</span>
            </div>
            <div class="cc-body">
                <?php
                $max_tj = !empty($top_products_data) ? max(array_column($top_products_data,'terjual')) : 1;
                foreach ($top_products_data as $i => $p):
                    $pct = $max_tj > 0 ? round(($p['terjual']/$max_tj)*100) : 0;
                    $rcs = ['rk1','rk2','rk3','rkn','rkn'];
                    $rc  = $rcs[$i] ?? 'rkn';
                ?>
                <div class="tp-row">
                    <div class="tp-rank <?php echo $rc; ?>"><?php echo $i+1; ?></div>
                    <div class="tp-info">
                        <div class="tp-name"><?php echo htmlspecialchars($p['nama_produk']); ?></div>
                        <div class="tp-bar"><div class="tp-fill" style="width:<?php echo $pct; ?>%;"></div></div>
                        <div class="tp-rev">Rp <?php echo number_format($p['total_revenue'],0,',','.'); ?></div>
                    </div>
                    <div class="tp-sold"><?php echo $p['terjual']; ?> terjual</div>
                </div>
                <?php endforeach; ?>
                <?php if (empty($top_products_data)): ?>
                <div class="text-center text-muted py-5">
                    <i class="bi bi-inbox display-4 d-block mb-2"></i>Belum ada data produk terjual
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="cc">
            <div class="cc-head">
                <div class="cc-ttl">
                    <div class="cc-ico"><i class="bi bi-bar-chart-fill"></i></div>
                    Grafik Penjualan Produk
                </div>
            </div>
            <div class="cc-body d-flex align-items-center">
                <canvas id="productChart" style="height:225px;width:100%;"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- FULL TABLE -->
<div class="rpt-tbl-wrap">
    <div class="rpt-tbl-bar">
        <div class="rpt-tbl-bar-title">
            <div class="cc-ico"><i class="bi bi-table"></i></div>
            Rekap Semua Pesanan
            <span class="tbl-cnt"><?php echo count($orders_table); ?> pesanan</span>
        </div>
        <div class="srch-box no-print">
            <i class="bi bi-search" style="color:#ccc;font-size:0.85rem;"></i>
            <input type="text" id="tblSearch" placeholder="Cari ID, nama, status...">
        </div>
    </div>
    <div style="overflow-x:auto;">
        <table class="rtbl" id="tabelLaporan">
            <thead>
                <tr>
                    <th style="width:36px;">No</th>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>User</th>
                    <th>Total</th>
                    <th>Metode</th>
                    <th>Alamat</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($orders_table as $i => $o):
                $sc  = ['pending'=>'sb-pending','proses'=>'sb-proses','selesai'=>'sb-selesai','batal'=>'sb-batal'];
                $cls = $sc[$o['status']] ?? 'sb-pending';
            ?>
                <tr>
                    <td style="color:#ccc;font-size:0.75rem;"><?php echo $i+1; ?></td>
                    <td class="td-id">#<?php echo $o['id_pesanan']; ?></td>
                    <td style="white-space:nowrap;font-size:0.82rem;"><?php echo date('d/m/Y H:i', strtotime($o['tanggal_pesanan'])); ?></td>
                    <td style="font-size:0.85rem;"><?php echo htmlspecialchars($o['username'] ?? '-'); ?></td>
                    <td class="td-tot">Rp <?php echo number_format($o['total_harga'],0,',','.'); ?></td>
                    <td class="td-met"><?php echo ucwords(str_replace('_',' ',$o['metode_pembayaran'] ?? '-')); ?></td>
                    <td class="td-addr" title="<?php echo htmlspecialchars($o['alamat_pengiriman'] ?? ''); ?>">
                        <?php echo htmlspecialchars($o['alamat_pengiriman'] ?? '-'); ?>
                    </td>
                    <td><span class="sbadge <?php echo $cls; ?>"><?php echo ucfirst($o['status']); ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="tbl-foot no-print">
        <span>Menampilkan <strong id="visibleCount"><?php echo count($orders_table); ?></strong> dari <?php echo count($orders_table); ?> pesanan</span>
        <span>TuretCoffe &copy; <?php echo date('Y'); ?></span>
    </div>
</div>

</div><!-- /rpt-wrap -->
</div><!-- /col-lg-9 -->

<!-- ============ SCRIPTS ============ -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script>
// PHP → JS data
const revenueData = <?php echo json_encode(['labels'=>$m_labels,'values'=>$m_values,'counts'=>$m_counts]); ?>;
const productData = <?php echo json_encode(['labels'=>$tp_labels,'values'=>$tp_values,'revenue'=>$tp_revenue]); ?>;
const statusData  = <?php
    $sd = ['pending'=>$status_counts['pending']??0,'proses'=>$status_counts['proses']??0,'selesai'=>$status_counts['selesai']??0,'batal'=>$status_counts['batal']??0];
    echo json_encode($sd);
?>;

// ===== CHART 1: Revenue Line =====
const ctxRev = document.getElementById('revenueChart').getContext('2d');
const gradRev = ctxRev.createLinearGradient(0, 0, 0, 240);
gradRev.addColorStop(0, 'rgba(84,26,26,0.22)');
gradRev.addColorStop(1, 'rgba(84,26,26,0.01)');
new Chart(ctxRev, {
    type: 'line',
    data: {
        labels: revenueData.labels,
        datasets: [{
            label: 'Pendapatan',
            data: revenueData.values,
            borderColor: '#541A1A',
            backgroundColor: gradRev,
            borderWidth: 2.5, tension: 0.45, fill: true,
            pointBackgroundColor: '#541A1A', pointBorderColor: '#fff',
            pointBorderWidth: 2, pointRadius: 5, pointHoverRadius: 8,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#541A1A', titleColor:'#fff', bodyColor:'rgba(255,255,255,0.85)',
                padding: 12, cornerRadius: 10,
                callbacks: { label: ctx => ' Rp ' + new Intl.NumberFormat('id-ID').format(ctx.raw) }
            }
        },
        scales: {
            y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.04)', drawBorder: false },
                ticks: { callback: v => 'Rp '+new Intl.NumberFormat('id-ID').format(v), font:{size:10}, color:'#bbb' } },
            x: { grid: { display: false }, ticks: { font:{size:10}, color:'#bbb' } }
        }
    }
});

// ===== CHART 2: Status Donut =====
new Chart(document.getElementById('statusChart').getContext('2d'), {
    type: 'doughnut',
    data: {
        labels: ['Pending','Proses','Selesai','Batal'],
        datasets: [{
            data: [statusData.pending, statusData.proses, statusData.selesai, statusData.batal],
            backgroundColor: ['#E59500','#17A2B8','#1D7A3A','#DC3545'],
            borderWidth: 3, borderColor: '#fff', hoverOffset: 12
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false, cutout: '65%',
        plugins: {
            legend: { position:'bottom', labels:{ font:{size:11}, padding:14, usePointStyle:true } },
            tooltip: {
                backgroundColor: '#333', padding: 10, cornerRadius: 8,
                callbacks: { label: ctx => ' '+ctx.label+': '+ctx.raw+' pesanan' }
            }
        }
    }
});

// ===== CHART 3: Product Bar =====
new Chart(document.getElementById('productChart').getContext('2d'), {
    type: 'bar',
    data: {
        labels: productData.labels,
        datasets: [{
            label: 'Unit Terjual',
            data: productData.values,
            backgroundColor: ['rgba(84,26,26,0.88)','rgba(160,97,42,0.88)','rgba(200,147,10,0.88)','rgba(29,111,66,0.78)','rgba(108,92,231,0.78)'],
            borderRadius: 8, borderSkipped: false,
        }]
    },
    options: {
        indexAxis: 'y', responsive: true, maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#541A1A', padding: 10, cornerRadius: 8,
                callbacks: { label: ctx => ' '+ctx.raw+' unit terjual' }
            }
        },
        scales: {
            x: { beginAtZero: true, grid:{ color:'rgba(0,0,0,0.04)', drawBorder:false },
                ticks:{ font:{size:10}, color:'#bbb' } },
            y: { grid:{ display:false }, ticks:{ font:{size:10}, color:'#555' } }
        }
    }
});

// ===== SEARCH TABLE =====
const allRows = document.querySelectorAll('#tabelLaporan tbody tr');
document.getElementById('tblSearch').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    let vis = 0;
    allRows.forEach(tr => {
        const show = tr.textContent.toLowerCase().includes(q);
        tr.style.display = show ? '' : 'none';
        if (show) vis++;
    });
    document.getElementById('visibleCount').textContent = vis;
});

// ===== CETAK PDF =====
function cetakLaporan() {
    document.getElementById('printHeader').style.display = 'block';
    window.print();
    setTimeout(() => { document.getElementById('printHeader').style.display = 'none'; }, 2000);
}

// ===== EXPORT EXCEL (3 sheets) =====
function exportExcel() {
    const wb = XLSX.utils.book_new();

    // --- Sheet 1: Rekap Pesanan ---
    const rows = [
        ['LAPORAN PENJUALAN TURETCOFFE'],
        ['Tanggal Export: ' + new Date().toLocaleString('id-ID')],
        ['Total Pesanan: ' + allRows.length],
        [],
        ['No','ID Pesanan','Tanggal','User','Total (Rp)','Metode Pembayaran','Alamat Pengiriman','Status']
    ];
    allRows.forEach((tr, i) => {
        const td = tr.querySelectorAll('td');
        const rawTot = td[4].textContent.trim().replace('Rp ','').replace(/\./g,'');
        rows.push([
            i+1,
            td[1].textContent.trim(),
            td[2].textContent.trim(),
            td[3].textContent.trim(),
            parseInt(rawTot) || 0,
            td[5].textContent.trim(),
            td[6].getAttribute('title') || td[6].textContent.trim(),
            td[7].textContent.trim()
        ]);
    });
    const ws1 = XLSX.utils.aoa_to_sheet(rows);
    ws1['!cols'] = [{wch:5},{wch:14},{wch:20},{wch:20},{wch:18},{wch:22},{wch:38},{wch:12}];
    ws1['!merges'] = [{ s:{r:0,c:0}, e:{r:0,c:7} }];
    XLSX.utils.book_append_sheet(wb, ws1, 'Rekap Pesanan');

    // --- Sheet 2: Statistik ---
    const wsStats = XLSX.utils.aoa_to_sheet([
        ['STATISTIK RINGKASAN - TURETCOFFE'],
        [],
        ['Kategori','Nilai'],
        ['Total Produk', <?php echo $total_produk; ?>],
        ['Total Pesanan', <?php echo $total_pesanan; ?>],
        ['Total Pendapatan (Rp)', <?php echo $total_pendapatan ?? 0; ?>],
        ['Total User', <?php echo $total_user; ?>],
        ['Pesanan Pending', <?php echo $total_pending; ?>],
        ['Pesanan Proses', <?php echo $status_counts['proses'] ?? 0; ?>],
        ['Pesanan Selesai', <?php echo $total_selesai; ?>],
        ['Pesanan Dibatal', <?php echo $total_batal; ?>],
        ['Tingkat Konversi (%)', <?php echo $conv_rate; ?>],
        ['Rata-rata Pendapatan/Bulan (Rp)', <?php echo round($avg_monthly); ?>],
        [],
        ['PENDAPATAN BULANAN'],
        ['Bulan','Pendapatan (Rp)','Jumlah Pesanan'],
        <?php foreach(array_map(null,$m_labels,$m_values,$m_counts) as $r): echo "['".($r[0]??'')."', ".($r[1]??0).", ".($r[2]??0)."],\n"; endforeach; ?>
    ]);
    wsStats['!cols'] = [{wch:30},{wch:24},{wch:20}];
    wsStats['!merges'] = [{ s:{r:0,c:0}, e:{r:0,c:2} }];
    XLSX.utils.book_append_sheet(wb, wsStats, 'Statistik');

    // --- Sheet 3: Produk Terlaris ---
    const wsProd = XLSX.utils.aoa_to_sheet([
        ['PRODUK TERLARIS - TURETCOFFE'],
        [],
        ['Peringkat','Nama Produk','Unit Terjual','Total Revenue (Rp)'],
        <?php foreach($top_products_data as $i=>$p): echo "[".($i+1).", '".addslashes($p['nama_produk'])."', ".$p['terjual'].", ".$p['total_revenue']."],\n"; endforeach; ?>
    ]);
    wsProd['!cols'] = [{wch:10},{wch:34},{wch:16},{wch:24}];
    wsProd['!merges'] = [{ s:{r:0,c:0}, e:{r:0,c:3} }];
    XLSX.utils.book_append_sheet(wb, wsProd, 'Produk Terlaris');

    // Download file
    const fname = 'Laporan_TuretCoffe_' + new Date().toISOString().slice(0,10) + '.xlsx';
    XLSX.writeFile(wb, fname);

    // Toast sukses
    const toast = document.createElement('div');
    toast.innerHTML = `
        <div style="position:fixed;bottom:24px;right:24px;background:#1D6F42;color:white;
             padding:14px 20px;border-radius:14px;font-weight:700;font-size:0.87rem;
             box-shadow:0 8px 30px rgba(29,111,66,0.42);z-index:9999;
             display:flex;align-items:center;gap:10px;animation:slideUp 0.3s ease;">
            <i class="bi bi-file-earmark-check-fill" style="font-size:1.2rem;"></i>
            <div>
                <div>Excel berhasil diunduh!</div>
                <div style="font-size:0.75rem;opacity:0.8;">${fname}</div>
            </div>
        </div>`;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 4000);
}

// Slide up animation
const style = document.createElement('style');
style.textContent = '@keyframes slideUp{from{transform:translateY(20px);opacity:0;}to{transform:translateY(0);opacity:1;}}';
document.head.appendChild(style);
</script>
