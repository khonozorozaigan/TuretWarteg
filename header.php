<?php
// header.php
require_once "config.php";
include "proses/cek_akses.php";
include "proses/connect.php";

// Ambil data user terbaru (termasuk kolom baru)
$user_q    = mysqli_query($conn, "SELECT * FROM tb_user WHERE username = '" . mysqli_real_escape_string($conn, $_SESSION['username_turetcoffe']) . "'");
$user_data = mysqli_fetch_array($user_q);

$level        = $user_data['level']        ?? 0;
$username     = $user_data['username']     ?? 'User';
$nama_lengkap = $user_data['nama_lengkap'] ?? '';
$bio          = $user_data['bio']          ?? '';
$alamat_user  = $user_data['alamat']       ?? '';
$email        = $user_data['email']        ?? '';
$tema         = $user_data['tema']         ?? ($_SESSION['tema_turetcoffe'] ?? 'light');
$id_user      = $user_data['id']           ?? 0;

// Sinkron session tema
$_SESSION['tema_turetcoffe'] = $tema;

// Avatar initial
$initials = strtoupper(substr($nama_lengkap ?: $username, 0, 1));
?>

<!-- ===== DARK MODE VARS ===== -->
<style id="themeVars">
<?php if ($tema === 'dark'): ?>
:root {
    --tc-bg:       #1a1a1a;
    --tc-surface:  #252525;
    --tc-surface2: #2e2e2e;
    --tc-border:   #3a3a3a;
    --tc-text:     #e8e8e8;
    --tc-text2:    #aaa;
    --tc-input-bg: #2a2a2a;
}
body { background: var(--tc-bg) !important; color: var(--tc-text) !important; }
.card, .cc, .rstat, .spill, .rpt-tbl-wrap, .kpi-bar ~ * { background: var(--tc-surface) !important; }
.modal-content { background: var(--tc-surface) !important; color: var(--tc-text) !important; }
.modal-header  { background: #2c0a0a !important; }
.form-control, .form-select, .fancy-textarea { background: var(--tc-input-bg) !important; color: var(--tc-text) !important; border-color: var(--tc-border) !important; }
.dropdown-menu { background: var(--tc-surface2) !important; border-color: var(--tc-border) !important; }
.dropdown-item { color: var(--tc-text) !important; }
.dropdown-item:hover { background: var(--tc-surface) !important; }
.nav-link { color: var(--tc-text2) !important; }
.table, .rtbl, .rpt-tbl { color: var(--tc-text) !important; }
.rtbl tbody td, .rpt-tbl tbody td { border-color: var(--tc-border) !important; }
.rtbl tbody tr:hover td { background: #2a2a2a !important; }
.bg-body-tertiary { background: var(--tc-surface) !important; }
.border { border-color: var(--tc-border) !important; }
.text-muted { color: var(--tc-text2) !important; }
hr { border-color: var(--tc-border) !important; }
.invoice-container, .invoice-body, .info-box, .total-box { background: var(--tc-surface) !important; color: var(--tc-text) !important; }
.home-hero-card { background: linear-gradient(135deg, #1c0606 0%, #3a1010 55%, #5a1e1e 100%) !important; }
.stat-card, .feature-card, .quote-card { background: var(--tc-surface) !important; color: var(--tc-text) !important; }
.invoice-table thead th, .rpt-tbl thead th, .rtbl thead th { background: #1a0505 !important; }
<?php else: ?>
:root {
    --tc-bg:       #f0f2f5;
    --tc-surface:  #ffffff;
    --tc-surface2: #f8f9fa;
    --tc-border:   #e9ecef;
    --tc-text:     #222;
    --tc-text2:    #666;
    --tc-input-bg: #fff;
}
<?php endif; ?>
</style>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand navbar-dark sticky-top" style="background-color:#541A1A;" id="mainNavbar">
    <div class="container-lg">
        <a class="navbar-brand fw-bold" href="/TuretCoffe/home">
            <i class="bi bi-cup-hot-fill me-1"></i>TuretCoffe
        </a>
        <div class="collapse navbar-collapse justify-content-end">
            <ul class="navbar-nav align-items-center gap-1">

                <!-- Tema toggle cepat -->
                <li class="nav-item">
                    <button class="btn btn-sm rounded-circle d-flex align-items-center justify-content-center"
                            id="quickThemeBtn"
                            style="width:34px;height:34px;background:rgba(255,255,255,0.12);border:none;color:white;"
                            onclick="quickToggleTheme()" title="<?php echo $tema==='dark'?'Mode Terang':'Mode Gelap'; ?>">
                        <i class="bi bi-<?php echo $tema==='dark'?'sun-fill':'moon-stars-fill'; ?>"></i>
                    </button>
                </li>

                <!-- User dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 py-1 px-2"
                       href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"
                       style="border-radius:30px;background:rgba(255,255,255,0.1);">
                        <!-- Avatar -->
                        <div style="width:30px;height:30px;border-radius:50%;background:rgba(255,255,255,0.25);
                                    display:flex;align-items:center;justify-content:center;font-weight:900;
                                    font-size:0.85rem;color:white;flex-shrink:0;">
                            <?php echo htmlspecialchars($initials); ?>
                        </div>
                        <span style="font-size:0.88rem;font-weight:600;"><?php echo htmlspecialchars($username); ?></span>
                        <?php echo get_role_badge($level); ?>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end mt-2 shadow-lg" style="border-radius:16px;min-width:240px;padding:8px;border:1px solid rgba(0,0,0,0.08);">
                        <!-- Header info -->
                        <li>
                            <div class="px-3 py-2 mb-1" style="border-radius:10px;background:linear-gradient(135deg,#541A1A,#7B2D2D);">
                                <div class="d-flex align-items-center gap-3">
                                    <div style="width:42px;height:42px;border-radius:50%;background:rgba(255,255,255,0.2);
                                                display:flex;align-items:center;justify-content:center;
                                                font-size:1.1rem;font-weight:900;color:white;flex-shrink:0;">
                                        <?php echo htmlspecialchars($initials); ?>
                                    </div>
                                    <div>
                                        <div style="font-weight:700;color:white;font-size:0.9rem;">
                                            <?php echo htmlspecialchars($nama_lengkap ?: $username); ?>
                                        </div>
                                        <div style="font-size:0.75rem;color:rgba(255,255,255,0.65);">
                                            <?php echo htmlspecialchars($email ?: 'Belum ada email'); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <!-- Profile -->
                        <li>
                            <a class="dropdown-item rounded-3 py-2" href="#"
                               data-bs-toggle="modal" data-bs-target="#modalProfile"
                               style="font-size:0.87rem;">
                                <i class="bi bi-person-fill me-2" style="color:#541A1A;"></i> Profil Saya
                            </a>
                        </li>

                        <!-- Setting -->
                        <li>
                            <a class="dropdown-item rounded-3 py-2" href="#"
                               data-bs-toggle="modal" data-bs-target="#modalSetting"
                               style="font-size:0.87rem;">
                                <i class="bi bi-gear-fill me-2" style="color:#541A1A;"></i> Pengaturan
                            </a>
                        </li>

                        <li><hr class="dropdown-divider my-2"></li>

                        <!-- Logout -->
                        <li>
                            <a class="dropdown-item rounded-3 py-2" href="#"
                               onclick="confirmLogout(event)"
                               style="font-size:0.87rem;color:#dc3545;font-weight:600;">
                                <i class="bi bi-box-arrow-right me-2"></i> Keluar
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- ============================================================ -->
<!-- MODAL PROFILE                                                 -->
<!-- ============================================================ -->
<div class="modal fade" id="modalProfile" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:480px;">
        <div class="modal-content" style="border-radius:20px;overflow:hidden;border:none;">
            <!-- Header -->
            <div class="modal-header" style="background:linear-gradient(135deg,#2c0a0a,#541A1A);color:white;padding:24px 28px;">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:52px;height:52px;border-radius:50%;background:rgba(255,255,255,0.2);
                                display:flex;align-items:center;justify-content:center;
                                font-size:1.4rem;font-weight:900;color:white;">
                        <?php echo htmlspecialchars($initials); ?>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0 fw-bold">Profil Saya</h5>
                        <small style="opacity:0.7;">Informasi akun &amp; data diri</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body -->
            <div class="modal-body p-0">
                <form method="post" action="/TuretCoffe/proses/update_profile.php" id="formProfile">
                    <input type="hidden" name="action"  value="profile">
                    <input type="hidden" name="id_user" value="<?php echo $id_user; ?>">

                    <div class="p-4">
                        <!-- Username (read-only) -->
                        <div class="mb-3">
                            <label class="form-label fw-bold" style="font-size:0.83rem;color:#666;text-transform:uppercase;letter-spacing:0.5px;">
                                <i class="bi bi-at me-1"></i>Username
                            </label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($username); ?>"
                                   readonly style="background:#f5f5f5;font-weight:700;border-radius:10px;">
                            <small class="text-muted" style="font-size:0.75rem;">Username tidak dapat diubah</small>
                        </div>

                        <!-- Nama Lengkap -->
                        <div class="mb-3">
                            <label class="form-label fw-bold" style="font-size:0.83rem;color:#541A1A;text-transform:uppercase;letter-spacing:0.5px;">
                                <i class="bi bi-person-fill me-1"></i>Nama Lengkap
                            </label>
                            <div class="prof-input-wrap">
                                <input type="text" name="nama_lengkap" class="prof-input"
                                       value="<?php echo htmlspecialchars($nama_lengkap); ?>"
                                       placeholder="Masukkan nama lengkap Anda">
                            </div>
                        </div>

                        <!-- Bio -->
                        <div class="mb-3">
                            <label class="form-label fw-bold" style="font-size:0.83rem;color:#541A1A;text-transform:uppercase;letter-spacing:0.5px;">
                                <i class="bi bi-chat-quote-fill me-1"></i>Bio
                            </label>
                            <div class="prof-input-wrap">
                                <textarea name="bio" class="prof-input" rows="3"
                                          placeholder="Ceritakan sedikit tentang diri Anda..."
                                          style="resize:none;"><?php echo htmlspecialchars($bio); ?></textarea>
                                <div style="padding:5px 14px 8px;font-size:0.73rem;color:#bbb;border-top:1px solid #f0f0f0;">
                                    <i class="bi bi-info-circle me-1"></i>Contoh: Pecinta kopi dari Semarang
                                </div>
                            </div>
                        </div>

                        <!-- Alamat -->
                        <div class="mb-1">
                            <label class="form-label fw-bold" style="font-size:0.83rem;color:#541A1A;text-transform:uppercase;letter-spacing:0.5px;">
                                <i class="bi bi-geo-alt-fill me-1"></i>Alamat
                            </label>
                            <div class="prof-input-wrap">
                                <textarea name="alamat" class="prof-input" rows="2"
                                          placeholder="Jl. Merdeka No. 12, Semarang..."
                                          style="resize:none;"><?php echo htmlspecialchars($alamat_user); ?></textarea>
                                <div style="padding:5px 14px 8px;font-size:0.73rem;color:#bbb;border-top:1px solid #f0f0f0;">
                                    <i class="bi bi-lightbulb me-1"></i>Akan digunakan sebagai default alamat pengiriman
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="px-4 pb-4">
                        <button type="submit" class="btn w-100 fw-bold py-2"
                                style="background:linear-gradient(135deg,#541A1A,#7B2D2D);color:white;border-radius:12px;border:none;font-size:0.95rem;">
                            <i class="bi bi-check-circle-fill me-2"></i>Simpan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL SETTING                                                 -->
<!-- ============================================================ -->
<div class="modal fade" id="modalSetting" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:460px;">
        <div class="modal-content" style="border-radius:20px;overflow:hidden;border:none;">
            <!-- Header -->
            <div class="modal-header" style="background:linear-gradient(135deg,#2c0a0a,#541A1A);color:white;padding:20px 28px;">
                <div>
                    <h5 class="modal-title mb-0 fw-bold"><i class="bi bi-gear-fill me-2"></i>Pengaturan</h5>
                    <small style="opacity:0.7;">Email &amp; Tampilan</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4">

                <!-- === SECTION: GANTI EMAIL === -->
                <div class="setting-section mb-4">
                    <div class="setting-section-title">
                        <div class="sst-icon"><i class="bi bi-envelope-fill"></i></div>
                        <span>Ganti Email</span>
                    </div>
                    <form method="post" action="/TuretCoffe/proses/update_profile.php" id="formEmail">
                        <input type="hidden" name="action"  value="email">
                        <input type="hidden" name="id_user" value="<?php echo $id_user; ?>">
                        <div class="mb-3 mt-3">
                            <label class="form-label" style="font-size:0.82rem;color:#888;font-weight:700;">Email saat ini</label>
                            <div class="d-flex align-items-center gap-2 p-2 rounded-3" style="background:#f8f8f8;border:1.5px solid #eee;">
                                <i class="bi bi-envelope text-muted"></i>
                                <span style="font-size:0.88rem;color:#555;">
                                    <?php echo htmlspecialchars($email ?: 'Belum ada email'); ?>
                                </span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" style="font-size:0.82rem;color:#888;font-weight:700;">Email baru</label>
                            <div class="prof-input-wrap">
                                <input type="email" name="email" class="prof-input"
                                       placeholder="contoh@email.com" required>
                            </div>
                        </div>
                        <button type="submit" class="btn w-100 py-2 fw-bold"
                                style="background:#541A1A;color:white;border-radius:11px;border:none;font-size:0.88rem;">
                            <i class="bi bi-envelope-check-fill me-2"></i>Perbarui Email
                        </button>
                    </form>
                </div>

                <hr style="border-color:#f0f0f0;margin:24px 0;">

                <!-- === SECTION: TEMA === -->
                <div class="setting-section">
                    <div class="setting-section-title">
                        <div class="sst-icon"><i class="bi bi-palette-fill"></i></div>
                        <span>Pilihan Tema</span>
                    </div>
                    <p style="font-size:0.8rem;color:#aaa;margin:10px 0 14px;">Pilih tampilan yang nyaman untuk Anda</p>

                    <div class="d-flex gap-3">
                        <!-- Terang -->
                        <label class="tema-card <?php echo $tema==='light'?'tema-active':''; ?>" id="temaLight">
                            <input type="radio" name="tema_choice" value="light" <?php echo $tema==='light'?'checked':''; ?>
                                   onchange="applyTema('light')" style="display:none;">
                            <div class="tema-preview tema-light-preview">
                                <div class="tp-bar" style="background:#541A1A;"></div>
                                <div class="tp-content">
                                    <div class="tp-block" style="background:#f0f0f0;width:60%;"></div>
                                    <div class="tp-block" style="background:#e0e0e0;width:40%;"></div>
                                    <div class="tp-block" style="background:#e8e8e8;width:80%;"></div>
                                </div>
                            </div>
                            <div class="tema-label">
                                <i class="bi bi-sun-fill me-1" style="color:#E59500;"></i>
                                <span>Mode Terang</span>
                            </div>
                        </label>

                        <!-- Gelap -->
                        <label class="tema-card <?php echo $tema==='dark'?'tema-active':''; ?>" id="temaDark">
                            <input type="radio" name="tema_choice" value="dark" <?php echo $tema==='dark'?'checked':''; ?>
                                   onchange="applyTema('dark')" style="display:none;">
                            <div class="tema-preview tema-dark-preview">
                                <div class="tp-bar" style="background:#3a1010;"></div>
                                <div class="tp-content">
                                    <div class="tp-block" style="background:#3a3a3a;width:60%;"></div>
                                    <div class="tp-block" style="background:#2e2e2e;width:40%;"></div>
                                    <div class="tp-block" style="background:#333;width:80%;"></div>
                                </div>
                            </div>
                            <div class="tema-label">
                                <i class="bi bi-moon-stars-fill me-1" style="color:#7B9FD4;"></i>
                                <span>Mode Gelap</span>
                            </div>
                        </label>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- LOGOUT CONFIRM MODAL                                          -->
<!-- ============================================================ -->
<div class="modal fade" id="modalLogout" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:360px;">
        <div class="modal-content" style="border-radius:20px;overflow:hidden;border:none;">
            <div class="modal-body text-center p-5">
                <div style="width:70px;height:70px;border-radius:50%;background:#fff0f0;
                            display:flex;align-items:center;justify-content:center;
                            font-size:2rem;color:#dc3545;margin:0 auto 16px;">
                    <i class="bi bi-box-arrow-right"></i>
                </div>
                <h5 class="fw-bold mb-2">Keluar dari TuretCoffe?</h5>
                <p class="text-muted mb-4" style="font-size:0.88rem;">Anda akan keluar dari sesi ini dan diarahkan ke halaman login.</p>
                <div class="d-flex gap-2">
                    <button class="btn w-50 fw-bold py-2" data-bs-dismiss="modal"
                            style="border-radius:11px;background:#f5f5f5;color:#555;border:none;">
                        Batal
                    </button>
                    <a href="/TuretCoffe/logout" class="btn w-50 fw-bold py-2"
                       style="border-radius:11px;background:#dc3545;color:white;border:none;">
                        <i class="bi bi-box-arrow-right me-1"></i>Ya, Keluar
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== STYLES ===== -->
<style>
/* === PROFILE INPUTS === */
.prof-input-wrap {
    border: 2px solid #e8e8e8; border-radius: 12px; overflow: hidden;
    transition: border-color 0.25s, box-shadow 0.25s;
}
.prof-input-wrap:focus-within {
    border-color: #541A1A;
    box-shadow: 0 0 0 4px rgba(84,26,26,0.1);
}
.prof-input {
    width: 100%; border: none; background: transparent;
    padding: 11px 14px; font-size: 0.9rem; color: #333;
    outline: none; display: block;
}

/* === SETTING SECTION === */
.setting-section-title {
    display: flex; align-items: center; gap: 10px;
    font-weight: 800; font-size: 0.93rem; color: #222;
}
.sst-icon {
    width: 32px; height: 32px; border-radius: 9px; flex-shrink: 0;
    background: linear-gradient(135deg, #541A1A, #7B2D2D);
    display: flex; align-items: center; justify-content: center;
    font-size: 0.88rem; color: white;
}

/* === TEMA CARDS === */
.tema-card {
    flex: 1; cursor: pointer; border-radius: 14px;
    border: 2.5px solid #e8e8e8; overflow: hidden;
    transition: border-color 0.2s, box-shadow 0.2s; padding: 0;
}
.tema-card.tema-active {
    border-color: #541A1A;
    box-shadow: 0 0 0 3px rgba(84,26,26,0.15);
}
.tema-preview {
    height: 80px; padding: 0; overflow: hidden;
}
.tema-light-preview { background: #f0f0f0; }
.tema-dark-preview  { background: #1a1a1a; }
.tp-bar  { height: 12px; margin-bottom: 8px; }
.tp-content { padding: 6px 8px; }
.tp-block { height: 7px; border-radius: 3px; margin-bottom: 5px; }
.tema-label {
    padding: 8px 12px; font-size: 0.82rem; font-weight: 700;
    display: flex; align-items: center; justify-content: center;
    border-top: 1px solid #f0f0f0; color: #444;
}

/* Dark mode for modals */
body.dark-mode .prof-input { color: #e8e8e8; }
body.dark-mode .prof-input-wrap { border-color: #3a3a3a; background: #2a2a2a; }
body.dark-mode .modal-content { background: #252525; color: #e8e8e8; }
body.dark-mode .form-label { color: #ccc !important; }
body.dark-mode .setting-section-title { color: #e8e8e8; }
body.dark-mode .tema-label { border-color: #333; color: #ccc; }
body.dark-mode .tema-card { border-color: #3a3a3a; }
body.dark-mode .tema-card.tema-active { border-color: #7B2D2D; }
</style>

<!-- ===== SCRIPTS ===== -->
<script>
// Apply dark class to body on load
(function() {
    const tema = '<?php echo $tema; ?>';
    if (tema === 'dark') document.documentElement.classList.add('dark-mode');
    else document.documentElement.classList.remove('dark-mode');
})();

// Confirm logout
function confirmLogout(e) {
    e.preventDefault();
    var modal = new bootstrap.Modal(document.getElementById('modalLogout'));
    modal.show();
}

// Apply tema via AJAX then reload
function applyTema(val) {
    document.querySelectorAll('.tema-card').forEach(c => c.classList.remove('tema-active'));
    document.getElementById(val === 'dark' ? 'temaDark' : 'temaLight').classList.add('tema-active');

    const btn = document.getElementById('quickThemeBtn');

    fetch('/TuretCoffe/proses/update_profile.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=tema&tema=' + val + '&id_user=<?php echo $id_user; ?>'
    })
    .then(r => r.json())
    .then(d => {
        if (d.ok) {
            // Toast
            showToast(val === 'dark' ? '🌙 Mode Gelap diaktifkan' : '☀️ Mode Terang diaktifkan', val === 'dark' ? '#333' : '#541A1A');
            setTimeout(() => location.reload(), 800);
        }
    })
    .catch(() => location.reload());
}

// Quick toggle from navbar button
function quickToggleTheme() {
    const isDark = document.documentElement.classList.contains('dark-mode');
    applyTema(isDark ? 'light' : 'dark');
}

// Toast helper
function showToast(msg, bg) {
    const el = document.createElement('div');
    el.innerHTML = `<div style="position:fixed;bottom:24px;right:24px;background:${bg};color:white;
        padding:12px 20px;border-radius:12px;font-weight:700;font-size:0.86rem;
        box-shadow:0 8px 28px rgba(0,0,0,0.25);z-index:9999;">${msg}</div>`;
    document.body.appendChild(el);
    setTimeout(() => el.remove(), 1200);
}
</script>
