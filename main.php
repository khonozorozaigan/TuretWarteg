<?php
// main.php
require_once "config.php";

// Cek login
check_login();

include "proses/connect.php";
$query = mysqli_query($conn, "SELECT * FROM tb_user WHERE username = '$_SESSION[username_turetcoffe]'");
$hasil = mysqli_fetch_array($query);

// Jika user tidak ditemukan, redirect ke login
if (!$hasil) {
    session_destroy();
    safe_redirect('/TuretCoffe/login');
}

// Get current page for active state
$current_page = isset($_GET['x']) ? $_GET['x'] : 'home';

// Bersihkan buffer sebelum HTML
while (ob_get_level() > 0) {
    ob_end_clean();
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TuretCoffe - Aplikasi Pemesanan Biji Kopi dan juga minuman</title>
    
    <!-- BOOTSTRAP CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.min.css">
    <link href="assets/css/style.css" rel="stylesheet">
    
    <style>
        /* Mencegah glitch pada modal */
        .modal {
            pointer-events: auto !important;
            background-color: rgba(0, 0, 0, 0.5);
        }
        .modal-backdrop {
            display: none !important;
        }
        .modal-content {
            pointer-events: auto !important;
            animation: modalFadeIn 0.3s ease;
            border: none;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }
        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: scale(0.95) translateY(-20px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }
        .modal-body {
            contain: layout style paint;
            padding: 1.5rem;
        }
        .modal form {
            contain: layout style;
        }
        .form-control:focus,
        .form-select:focus {
            border-color: #541A1A;
            box-shadow: 0 0 0 0.25rem rgba(84, 26, 26, 0.25);
        }
        .modal .btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
        .varian-row {
            transition: none !important;
        }
        body.modal-open {
            overflow: hidden !important;
            padding-right: 0 !important;
        }
        .modal-dialog {
            margin: 1.75rem auto;
            pointer-events: none;
        }
        .modal:hover {
            pointer-events: auto !important;
        }
        .btn-close-white {
            filter: brightness(0) invert(1);
        }
        .modal .form-label {
            margin-bottom: 0.25rem;
            font-weight: 600;
        }
        @media (max-width: 576px) {
            .modal-dialog {
                margin: 0.5rem;
            }
            .modal .row .col-md-6 {
                margin-bottom: 0.5rem;
            }
        }
        .modal-header {
            border-bottom: none;
            padding: 1.25rem 1.5rem;
            border-radius: 10px 10px 0 0;
        }
        .modal-header .modal-title {
            font-weight: 600;
        }
        .modal-footer {
            border-top: none;
            padding: 1rem 1.5rem 1.5rem;
            border-radius: 0 0 10px 10px;
        }
        .spinner-border-sm {
            width: 1rem;
            height: 1rem;
            border-width: 0.2em;
        }
        .modal.fade .modal-dialog {
            transition: transform 0.3s ease-out, opacity 0.3s ease-out;
        }
        .modal-body::-webkit-scrollbar {
            width: 6px;
        }
        .modal-body::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }
        .modal-body::-webkit-scrollbar-thumb {
            background: #541A1A;
            border-radius: 3px;
        }
        .modal-body::-webkit-scrollbar-thumb:hover {
            background: #3a1212;
        }
        /* Hilangkan semua animasi pada badge */
.badge {
    animation: none !important;
    transition: none !important;
}

.badge:hover {
    transform: none !important;
    animation: none !important;
}

/* Style role badge di header */
.navbar .badge {
    font-size: 0.7rem;
    padding: 3px 8px;
    border-radius: 4px;
    font-weight: 500;
    margin-left: 5px;
    vertical-align: middle;
    animation: none !important;
}

/* Hilangkan pulse animation */
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

/* Hapus animasi dari elemen yang memiliki class badge */
.badge.bg-danger,
.badge.bg-success,
.badge.bg-warning,
.badge.bg-info,
.badge.bg-primary,
.badge.bg-secondary {
    animation: none !important;
}
    </style>
</head>
<body>
    <!-- Header -->
    <?php include "header.php"; ?>
    <!-- End Header -->

    <!-- Main Content -->
    <div class="container-lg main-content">
        <div class="row">
            <!-- Sidebar -->
            <?php include "sidebar.php"; ?>
            <!-- End Sidebar -->

            <!-- content -->
            <?php 
            if (isset($page) && file_exists($page)) {
                include $page; 
            } else {
                include "home.php";
            }
            ?>
            <!-- End Content -->
        </div>
    </div>
    <!-- End Main Content -->

    <!-- Footer -->
    <footer class="footer">
        <div class="container text-center">
            <small>Copyright &copy; 2026 Raihan Valentino Rokhim</small>
        </div>
    </footer>

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    
    <script>
    // Global functions
    function addVarianRow(produkId) {
        var container = document.getElementById('varianContainer_' + produkId);
        if (!container) return;
        var rowCount = container.querySelectorAll('.varian-row').length + 1;
        var row = document.createElement('div');
        row.className = 'row g-2 mb-2 varian-row';
        row.id = 'varianRow_' + produkId + '_' + rowCount;
        row.innerHTML = `
            <div class="col-5">
                <input type="text" name="varian_berat[]" class="form-control" placeholder="Contoh: 150g">
            </div>
            <div class="col-4">
                <input type="number" name="harga_tambahan[]" class="form-control" placeholder="Harga Tambahan" value="0" min="0">
            </div>
            <div class="col-3">
                <div class="input-group">
                    <input type="number" name="stok_varian[]" class="form-control" placeholder="Stok" value="0" min="0">
                    <button type="button" class="btn btn-danger btn-sm" onclick="removeVarianRow(this, ${produkId});">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        `;
        container.appendChild(row);
    }

    function removeVarianRow(btn, produkId) {
        var container = document.getElementById('varianContainer_' + produkId);
        if (!container) return;
        var rows = container.querySelectorAll('.varian-row');
        if (rows.length > 1) {
            var row = btn.closest('.varian-row');
            if (row) row.remove();
        } else {
            alert('Minimal harus ada 1 varian!');
        }
    }

    function closeModal(produkId) {
        var modal = document.getElementById('modalEditProduk' + produkId);
        if (modal) {
            var bsModal = bootstrap.Modal.getInstance(modal);
            if (bsModal) bsModal.hide();
        }
        var submitBtn = document.getElementById('submitBtn_' + produkId);
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-check-circle"></i> Update Produk';
        }
    }

    function handleEditSubmit(form, produkId) {
        var submitBtn = document.getElementById('submitBtn_' + produkId);
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="bi bi-spinner bi-spin"></i> Menyimpan...';
        }
        return true;
    }

    function closeCustomerModal(customerId) {
        var modal = document.getElementById('modalEditCustomer' + customerId);
        if (modal) {
            var bsModal = bootstrap.Modal.getInstance(modal);
            if (bsModal) bsModal.hide();
        }
        var submitBtn = document.getElementById('customerSubmitBtn_' + customerId);
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-check-circle"></i> Update Customer';
        }
    }

    function handleCustomerEditSubmit(form, customerId) {
        var submitBtn = document.getElementById('customerSubmitBtn_' + customerId);
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="bi bi-spinner bi-spin"></i> Menyimpan...';
        }
        return true;
    }

    function closeTambahProdukModal() {
        var modal = document.getElementById('modalTambahProduk');
        if (modal) {
            var bsModal = bootstrap.Modal.getInstance(modal);
            if (bsModal) bsModal.hide();
        }
        var submitBtn = document.getElementById('submitTambahBtn');
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-check-circle"></i> Tambah Produk';
        }
    }

    function closeTambahCustomerModal() {
        var modal = document.getElementById('modalTambahCustomer');
        if (modal) {
            var bsModal = bootstrap.Modal.getInstance(modal);
            if (bsModal) bsModal.hide();
        }
        var submitBtn = document.getElementById('customerTambahBtn');
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-check-circle"></i> Tambah Customer';
        }
        var form = document.getElementById('formTambahCustomer');
        if (form) form.reset();
    }

    function handleTambahCustomerSubmit(form) {
        var submitBtn = document.getElementById('customerTambahBtn');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="bi bi-spinner bi-spin"></i> Menyimpan...';
        }
        return true;
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.modal').forEach(function(modal) {
            modal.addEventListener('shown.bs.modal', function() {
                var firstInput = this.querySelector('input:not([type=hidden]):not([type=file])');
                if (firstInput) {
                    setTimeout(function() { firstInput.focus(); }, 150);
                }
            });
            modal.addEventListener('hidden.bs.modal', function() {
                var form = this.querySelector('form');
                if (form) form.classList.remove('was-validated');
            });
        });

        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
    </script>
</body>
</html>