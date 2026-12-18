<?php
// sidebar.php
require_once "config.php";
include "proses/cek_akses.php";

$current_page = isset($_GET['x']) ? $_GET['x'] : 'home';
$level = isset($hasil['level']) ? $hasil['level'] : 0;
?>

<div class="col-lg-3">
    <nav class="navbar navbar-expand-lg bg-body-tertiary rounded border mt-2">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar"
                    aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar"
                 aria-labelledby="offcanvasNavbarLabel" style="width:280px">
                <div class="offcanvas-header" style="background-color:#541A1A;color:white;">
                    <h5 class="offcanvas-title"><i class="bi bi-cup-hot-fill me-2"></i>TuretCoffe</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav nav-pills flex-column">
                        <!-- Home - SEMUA USER -->
                        <li class="nav-item">
                            <a class="nav-link ps-2 <?php echo $current_page=='home'?'active text-white':'link-dark'; ?>"
                               href="/TuretCoffe/home"
                               style="<?php echo $current_page=='home'?'background-color:#541A1A;':''; ?>">
                                <i class="bi bi-house-door-fill"></i> Home
                            </a>
                        </li>
                        
                        <!-- Menu - SEMUA USER -->
                        <?php if(has_akses('menu')): ?>
                        <li class="nav-item">
                            <a class="nav-link ps-2 <?php echo $current_page=='menu'?'active text-white':'link-dark'; ?>"
                               href="/TuretCoffe/menu"
                               style="<?php echo $current_page=='menu'?'background-color:#541A1A;':''; ?>">
                                <i class="bi bi-cup-hot-fill"></i> Menu
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <!-- Order - SEMUA USER -->
                        <?php if(has_akses('order')): ?>
                        <li class="nav-item">
                            <a class="nav-link ps-2 <?php echo $current_page=='order'?'active text-white':'link-dark'; ?>"
                               href="/TuretCoffe/order"
                               style="<?php echo $current_page=='order'?'background-color:#541A1A;':''; ?>">
                                <i class="bi bi-cart-fill"></i> Order
                                <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                                <span class="badge bg-danger rounded-pill"><?php echo count($_SESSION['cart']); ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <!-- User - HANYA ADMIN -->
                        <?php if(has_akses('user')): ?>
                        <li class="nav-item">
                            <a class="nav-link ps-2 <?php echo $current_page=='user'?'active text-white':'link-dark'; ?>"
                               href="/TuretCoffe/user"
                               style="<?php echo $current_page=='user'?'background-color:#541A1A;':''; ?>">
                                <i class="bi bi-people-fill"></i> User
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <!-- Report - HANYA ADMIN -->
                        <?php if(has_akses('report')): ?>
                        <li class="nav-item">
                            <a class="nav-link ps-2 <?php echo $current_page=='report'?'active text-white':'link-dark'; ?>"
                               href="/TuretCoffe/report"
                               style="<?php echo $current_page=='report'?'background-color:#541A1A;':''; ?>">
                                <i class="bi bi-file-earmark-text-fill"></i> Report
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                    
                    <hr>
                    <div class="text-center">
                        <small class="text-muted"><i class="bi bi-cup-hot-fill text-danger"></i> TuretCoffe v2.0</small>
                        <!-- ROLE TIDAK DITAMPILKAN DI SIDEBAR -->
                    </div>
                </div>
            </div>
        </div>
    </nav>
</div>

<style>
.nav-pills .nav-link { border-radius:8px; margin-bottom:2px; transition:all 0.3s ease; }
.nav-pills .nav-link:hover { background-color:rgba(84,26,26,0.1); transform:translateX(3px); }
.nav-pills .nav-link.active { background-color:#541A1A !important; }
.nav-pills .nav-link i { margin-right:10px; font-size:1.1rem; }
.offcanvas-header { border-bottom:2px solid rgba(255,255,255,0.1); }
/* HAPUS ANIMASI PULSE */
.badge.bg-danger { 
    /* animation: pulse 2s infinite; - DIHAPUS */ 
}
@keyframes pulse { 0%{transform:scale(1);} 50%{transform:scale(1.1);} 100%{transform:scale(1);} }
@media (max-width:992px) { .offcanvas { max-width:300px; } }
@media (max-width:576px) { .offcanvas { max-width:280px; } }
</style>