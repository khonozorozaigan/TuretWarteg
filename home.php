<div class="col-lg-9 mt-2">

    <!-- HERO SECTION -->
    <div class="home-hero-card mb-4">
        <div class="hero-bg-overlay"></div>
        <div class="hero-content">
            <div class="hero-badge">
                <i class="bi bi-cup-hot-fill"></i> Premium Coffee Shop
            </div>
            <h1 class="hero-title">Selamat Datang di<br><span class="brand-highlight">TuretCoffe</span></h1>
            <p class="hero-subtitle">Nikmati cita rasa kopi terbaik dari biji pilihan Nusantara — Arabica Gayo, Robusta Lampung, Kintamani, hingga Toraja. Diracik dengan penuh cinta untuk setiap tegukan.</p>
            <div class="hero-cta-group">
                <a href="/TuretCoffe/menu" class="btn-hero-primary">
                    <i class="bi bi-cup-hot-fill me-2"></i>Lihat Menu
                </a>
                <a href="/TuretCoffe/order" class="btn-hero-secondary">
                    <i class="bi bi-cart-fill me-2"></i>Order Sekarang
                </a>
            </div>
        </div>
        <div class="hero-float-icon">
            <i class="bi bi-cup-hot-fill"></i>
        </div>
    </div>

    <!-- STATS ROW -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card stat-card-1">
                <div class="stat-icon"><i class="bi bi-bag-heart-fill"></i></div>
                <div class="stat-info">
                    <div class="stat-value">50+</div>
                    <div class="stat-label">Menu Pilihan</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card stat-card-2">
                <div class="stat-icon"><i class="bi bi-geo-alt-fill"></i></div>
                <div class="stat-info">
                    <div class="stat-value">5</div>
                    <div class="stat-label">Asal Biji Kopi</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card stat-card-3">
                <div class="stat-icon"><i class="bi bi-star-fill"></i></div>
                <div class="stat-info">
                    <div class="stat-value">4.9★</div>
                    <div class="stat-label">Rating Pelanggan</div>
                </div>
            </div>
        </div>
    </div>

    <!-- FEATURED SECTION -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="feature-card">
                <div class="feature-icon" style="background:linear-gradient(135deg,#541A1A,#8B3A3A);">
                    <i class="bi bi-award-fill"></i>
                </div>
                <div class="feature-body">
                    <h6 class="feature-title">Biji Kopi Premium</h6>
                    <p class="feature-text">Dipilih langsung dari petani lokal terpercaya di seluruh kepulauan Indonesia.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="feature-card">
                <div class="feature-icon" style="background:linear-gradient(135deg,#7B4B2A,#A0612A);">
                    <i class="bi bi-lightning-charge-fill"></i>
                </div>
                <div class="feature-body">
                    <h6 class="feature-title">Proses Cepat</h6>
                    <p class="feature-text">Pesanan diproses kilat. Kopi segar langsung ke tangan Anda tanpa menunggu lama.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="feature-card">
                <div class="feature-icon" style="background:linear-gradient(135deg,#2D5A27,#4A8A40);">
                    <i class="bi bi-shield-check-fill"></i>
                </div>
                <div class="feature-body">
                    <h6 class="feature-title">Terjamin Kualitas</h6>
                    <p class="feature-text">Setiap produk melewati quality control ketat sebelum sampai ke tangan pelanggan.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="feature-card">
                <div class="feature-icon" style="background:linear-gradient(135deg,#1A3A6B,#2A5A9B);">
                    <i class="bi bi-truck-front-fill"></i>
                </div>
                <div class="feature-body">
                    <h6 class="feature-title">Gratis Ongkir</h6>
                    <p class="feature-text">Nikmati gratis ongkos kirim untuk setiap pembelian produk TuretCoffe.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- QUOTE CARD -->
    <div class="quote-card mb-4">
        <div class="quote-mark">"</div>
        <p class="quote-text">Secangkir kopi yang baik adalah awal dari hari yang lebih baik.</p>
        <div class="quote-author">— TuretCoffe</div>
    </div>

</div>

<style>
/* ======= HOME HERO ======= */
.home-hero-card {
    position: relative;
    background: linear-gradient(135deg, #2c0a0a 0%, #541A1A 50%, #7B2D2D 100%);
    border-radius: 20px;
    padding: 48px 40px;
    color: white;
    overflow: hidden;
    min-height: 220px;
}
.hero-bg-overlay {
    position: absolute;
    top: -40px; right: -40px;
    width: 260px; height: 260px;
    background: rgba(255,255,255,0.04);
    border-radius: 50%;
}
.hero-bg-overlay::after {
    content:'';
    position:absolute;
    bottom:-80px; left:-80px;
    width:200px; height:200px;
    background:rgba(255,255,255,0.03);
    border-radius:50%;
}
.hero-float-icon {
    position: absolute;
    right: 36px; bottom: 24px;
    font-size: 6rem;
    opacity: 0.08;
    line-height: 1;
    pointer-events: none;
    user-select: none;
}
.hero-content { position: relative; z-index: 2; max-width: 520px; }
.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(255,255,255,0.15);
    border: 1px solid rgba(255,255,255,0.25);
    border-radius: 50px;
    padding: 4px 14px;
    font-size: 0.78rem;
    font-weight: 600;
    letter-spacing: 0.5px;
    margin-bottom: 14px;
    backdrop-filter: blur(4px);
}
.hero-title {
    font-size: 2rem;
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: 12px;
}
.brand-highlight {
    background: linear-gradient(90deg, #FFD700, #FFA500);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.hero-subtitle {
    font-size: 0.92rem;
    opacity: 0.85;
    line-height: 1.6;
    margin-bottom: 24px;
}
.hero-cta-group { display: flex; gap: 12px; flex-wrap: wrap; }
.btn-hero-primary {
    display: inline-flex; align-items: center;
    background: white;
    color: #541A1A;
    padding: 10px 22px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 0.9rem;
    text-decoration: none;
    transition: all 0.25s;
    box-shadow: 0 4px 16px rgba(0,0,0,0.2);
}
.btn-hero-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.25); color: #541A1A; }
.btn-hero-secondary {
    display: inline-flex; align-items: center;
    background: rgba(255,255,255,0.15);
    color: white;
    padding: 10px 22px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.9rem;
    text-decoration: none;
    border: 2px solid rgba(255,255,255,0.35);
    transition: all 0.25s;
    backdrop-filter: blur(4px);
}
.btn-hero-secondary:hover { background: rgba(255,255,255,0.25); color: white; transform: translateY(-2px); }

/* ======= STAT CARDS ======= */
.stat-card {
    display: flex; align-items: center; gap: 16px;
    background: white;
    border-radius: 16px;
    padding: 20px 22px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    border-left: 5px solid transparent;
    transition: transform 0.2s, box-shadow 0.2s;
}
.stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,0.1); }
.stat-card-1 { border-left-color: #541A1A; }
.stat-card-2 { border-left-color: #7B4B2A; }
.stat-card-3 { border-left-color: #C8930A; }
.stat-icon {
    width: 48px; height: 48px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem;
    flex-shrink: 0;
}
.stat-card-1 .stat-icon { background: #fff0f0; color: #541A1A; }
.stat-card-2 .stat-icon { background: #fff4ee; color: #7B4B2A; }
.stat-card-3 .stat-icon { background: #fffbea; color: #C8930A; }
.stat-value { font-size: 1.5rem; font-weight: 800; color: #222; line-height: 1; }
.stat-label { font-size: 0.78rem; color: #888; font-weight: 500; margin-top: 2px; }

/* ======= FEATURE CARDS ======= */
.feature-card {
    display: flex; align-items: flex-start; gap: 16px;
    background: white;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    transition: transform 0.2s, box-shadow 0.2s;
    height: 100%;
}
.feature-card:hover { transform: translateY(-3px); box-shadow: 0 8px 22px rgba(0,0,0,0.1); }
.feature-icon {
    width: 44px; height: 44px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem;
    color: white;
    flex-shrink: 0;
}
.feature-title { font-size: 0.95rem; font-weight: 700; color: #222; margin-bottom: 4px; }
.feature-text { font-size: 0.82rem; color: #666; line-height: 1.5; margin: 0; }

/* ======= QUOTE ======= */
.quote-card {
    background: linear-gradient(135deg, #fdf6ee, #fff8f0);
    border-radius: 16px;
    padding: 32px 36px;
    text-align: center;
    border: 1px solid #f0e0cc;
    position: relative;
    overflow: hidden;
}
.quote-mark {
    font-size: 5rem;
    color: #541A1A;
    opacity: 0.12;
    font-family: Georgia, serif;
    line-height: 0.7;
    position: absolute;
    top: 16px; left: 24px;
}
.quote-text {
    font-size: 1.1rem;
    font-style: italic;
    color: #4a2a1a;
    font-weight: 600;
    margin-bottom: 8px;
    position: relative;
}
.quote-author { font-size: 0.8rem; color: #541A1A; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; }

@media (max-width: 768px) {
    .home-hero-card { padding: 32px 24px; }
    .hero-title { font-size: 1.5rem; }
    .hero-float-icon { font-size: 4rem; }
}
</style>
