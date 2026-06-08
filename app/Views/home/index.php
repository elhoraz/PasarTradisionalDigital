<?= $this->extend('layout/buyer') ?>

<?= $this->section('styles') ?>
<style>
    /* Hero Section - Luxury Refresh */
    .hero-container {
        margin: 2rem auto;
        padding: 0 1rem;
        max-width: 1300px;
    }
    
    .hero-main {
        position: relative;
        background: #1B4332;
        border-radius: var(--radius-lg);
        min-height: 580px;
        display: flex;
        align-items: center;
        overflow: hidden;
        color: white;
        padding: 4rem;
    }
    
    .hero-main::before {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background-image: url('https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&q=80&w=2000');
        background-size: cover;
        background-position: center;
        opacity: 0.25;
        z-index: 1;
    }
    
    .hero-content {
        position: relative;
        z-index: 2;
        max-width: 650px;
    }
    
    .hero-tagline {
        display: inline-block;
        background: var(--accent);
        color: var(--primary-dark);
        padding: 0.4rem 1.25rem;
        border-radius: var(--radius-pill);
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 1.5rem;
        animation: slideInDown 0.6s both;
    }
    
    .hero-title {
        font-size: 4rem;
        line-height: 1;
        margin-bottom: 1.5rem;
        color: white;
        font-weight: 700;
        animation: slideInLeft 0.8s both 0.2s;
    }
    
    .hero-desc {
        font-size: 1.25rem;
        opacity: 0.9;
        margin-bottom: 2.5rem;
        line-height: 1.6;
        animation: slideInLeft 0.8s both 0.4s;
    }
    
    @keyframes slideInLeft {
        from { transform: translateX(-50px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideInDown {
        from { transform: translateY(-30px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    /* Stats Grid */
    .hero-stats {
        display: flex;
        gap: 3rem;
        margin-top: 3rem;
        animation: fadeIn 1s both 0.6s;
    }
    
    .stat-item h3 { font-size: 2rem; color: var(--accent); margin: 0; font-family: 'Plus Jakarta Sans', sans-serif; }
    .stat-item p { font-size: 0.9rem; opacity: 0.7; margin: 0; }

    /* Category Artisan Style */
    .cat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 1.5rem;
        margin: 4rem 0;
    }
    
    .cat-card {
        background: white;
        padding: 2rem 1rem;
        border-radius: var(--radius-md);
        text-align: center;
        border: 1px solid var(--border);
        transition: var(--transition);
        cursor: pointer;
    }
    
    .cat-card:hover {
        border-color: var(--primary);
        transform: translateY(-5px);
        box-shadow: var(--shadow-md);
    }
    
    .cat-icon {
        font-size: 2.5rem;
        color: var(--primary);
        margin-bottom: 1rem;
        display: block;
    }
    
    .cat-name {
        font-weight: 600;
        font-size: 0.95rem;
        color: var(--text-primary);
    }

    /* Flash Sale Bar */
    .promo-banner {
        background: var(--bg-dark);
        border-radius: var(--radius-lg);
        padding: 3rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: white;
        margin-bottom: 5rem;
        position: relative;
        overflow: hidden;
    }
    
    .promo-banner::after {
        content: '';
        position: absolute;
        top: -50%; right: -10%; width: 400px; height: 400px;
        background: var(--primary);
        filter: blur(100px);
        opacity: 0.3;
        border-radius: 50%;
    }

    @media (max-width: 992px) {
        .hero-main { padding: 3rem; min-height: 450px; }
        .hero-title { font-size: 2.5rem; }
        .hero-stats { gap: 1.5rem; }
        .promo-banner { flex-direction: column; gap: 2rem; text-align: center; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="hero-container">
    <div class="hero-main">
        <div class="hero-content">
            <span class="hero-tagline">100% Produk Lokal & Segar</span>
            <h1 class="hero-title">Pasar Tradisional,<br>Kualitas Digital.</h1>
            <p class="hero-desc">Bawa kehangatan dan kesegaran pasar tradisional langsung ke depan pintu rumah Anda. Kami menghubungkan Anda dengan pedagang terbaik untuk bahan makanan pilihan.</p>
            
            <div style="display:flex; gap:1.5rem; flex-wrap:wrap;">
                <a href="<?= site_url('buyer/products') ?>" class="btn-pasar btn-pasar-primary" style="padding: 1rem 2.5rem;">Belanja Sekarang <i class="bi bi-arrow-right"></i></a>
                <a href="<?= site_url('auth/register') ?>" class="btn-pasar btn-pasar-outline" style="border-color:rgba(255,255,255,0.3); color:white; padding: 1rem 2.5rem;">Jadi Mitra Pedagang</a>
            </div>
            
            <div class="hero-stats">
                <div class="stat-item"><h3>100+</h3><p>Pedagang Aktif</p></div>
                <div class="stat-item"><h3>2k+</h3><p>Produk Segar</p></div>
                <div class="stat-item"><h3>15k+</h3><p>Pelanggan Puas</p></div>
            </div>
        </div>
    </div>
</div>

<div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 1rem;">
    
    <!-- Categories -->
    <div class="cat-grid">
        <?php 
            $defaultIcons = ['bi-grid', 'bi-tag', 'bi-box', 'bi-bag', 'bi-star', 'bi-shop'];
            if(!empty($categories)): foreach($categories as $i => $cat): 
                $isActive = (isset($selected_category) && $selected_category == $cat['id_category']) ? 'border-color: var(--primary); transform: translateY(-5px); box-shadow: var(--shadow-md);' : '';
                $catIcon = (!empty($cat['gambar_ikon']) && str_starts_with($cat['gambar_ikon'], 'bi-')) 
                           ? $cat['gambar_ikon'] 
                           : $defaultIcons[$i % count($defaultIcons)];
        ?>
            <a href="<?= site_url('filter/'.$cat['id_category']) ?>#produk-section" class="cat-card" style="<?= $isActive ?>">
                <i class="bi <?= esc($catIcon) ?> cat-icon"></i>
                <span class="cat-name"><?= esc($cat['nama_category']) ?></span>
            </a>
        <?php endforeach; endif; ?>
    </div>

    <!-- Featured Section -->
    <div id="produk-section" style="text-align:center; margin-bottom:4rem; padding-top:2rem;">
        <h2 class="section-title">
            <?= isset($selected_category) && !empty($selected_category) ? 'Produk Kategori Pilihan' : 'Produk Terlaris Minggu Ini' ?>
        </h2>
        <p class="text-secondary" style="max-width:600px; margin: -2rem auto 3rem;">
            <?= isset($selected_category) && !empty($selected_category) ? 'Menampilkan produk sesuai dengan kategori yang Anda pilih.' : 'Koleksi bahan pangan paling banyak dicari oleh pelanggan kami. Stok terbatas setiap harinya.' ?>
        </p>
    </div>
    
    <div class="row" style="<?= empty($products) ? 'display:block; text-align:center;' : 'display:grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap:2rem;' ?> margin-bottom:5rem;">
        <?php if(!empty($products)): foreach($products as $prod): ?>
        <div class="pasar-card pasar-product-card hover-lift">

            <a href="<?= site_url('buyer/products/detail/'.$prod['id_product']) ?>" class="pasar-product-img-wrapper" style="<?= $prod['stok'] == 0 ? 'position:relative;' : '' ?>">
                <?php $img = $prod['gambar'] ? base_url('uploads/products/'.$prod['gambar']) : 'https://placehold.co/400x400/e9ecef/a3a3a3?text=No+Image'; ?>
                <img src="<?= $img ?>" alt="<?= esc($prod['nama_product']) ?>" class="pasar-product-img" loading="lazy" style="<?= $prod['stok'] == 0 ? 'filter: grayscale(100%); opacity: 0.7;' : '' ?>">
                <?php if ($prod['stok'] == 0) : ?>
                    <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); background:rgba(0,0,0,0.7); color:white; padding:0.5rem 1rem; border-radius:4px; font-weight:700; font-size:0.9rem; white-space:nowrap; z-index:2;">STOK HABIS</div>
                <?php endif; ?>
            </a>
            <div class="pasar-product-body">
                <div class="pasar-product-seller" style="display:flex; justify-content:space-between; align-items:center;">
                    <span class="pasar-badge" style="background:rgba(45,106,79,0.05); padding:2px 8px; font-size:0.7rem;"><i class="bi bi-shop"></i> <?= esc($prod['nama_toko']) ?></span>
                    <span style="font-size:0.75rem; color:var(--text-muted); font-weight:600;">Stok: <?= $prod['stok'] ?></span>
                </div>
                <h3 class="pasar-product-title"><?= esc($prod['nama_product']) ?></h3>
                <div class="pasar-product-rating">
                    <i class="bi bi-star-fill star"></i> <span style="font-weight:600;">4.9</span> <span style="font-size:0.75rem; opacity:0.6;">(200+)</span>
                </div>
                <div class="pasar-product-price" style="<?= $prod['stok'] == 0 ? 'color:var(--text-muted);' : '' ?>">
                    Rp <?= number_format($prod['harga'], 0, ',', '.') ?> <span class="pasar-product-unit">/ <?= esc($prod['satuan']) ?></span>
                </div>
                <div class="pasar-product-action">
                    <form action="<?= site_url('buyer/cart/add') ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_product" value="<?= $prod['id_product'] ?>">
                        <input type="hidden" name="kuantitas" value="1">
                        <?php if ($prod['stok'] == 0) : ?>
                            <button type="button" class="btn-pasar w-100" style="padding:0.6rem; border-radius:var(--radius-sm); background:#e9ecef; color:#adb5bd; cursor:not-allowed;" disabled>Habis</button>
                        <?php else : ?>
                            <button type="submit" class="btn-pasar btn-pasar-primary w-100" style="padding:0.6rem; border-radius:var(--radius-sm);">+ Keranjang</button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; else: ?>
        <div class="col-12 text-center" style="padding: 4rem 2rem; background: rgba(0,0,0,0.02); border-radius: var(--radius-md);">
            <i class="bi bi-box-seam" style="font-size: 4rem; color: var(--text-muted); opacity: 0.5;"></i>
            <h4 style="margin-top: 1.5rem; color: var(--text-primary);">Belum ada produk</h4>
            <p class="text-secondary">Maaf, belum ada produk yang tersedia untuk kategori ini.</p>
            <a href="<?= site_url('filter') ?>#produk-section" class="btn-pasar btn-pasar-outline mt-3">Lihat Semua Produk</a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Promo Banner -->
    <div class="promo-banner">
        <div style="max-width: 500px;">
            <h2 style="color:white; font-size:2.5rem; margin-bottom:1rem;">Dapatkan Promo Khusus Pengguna Baru</h2>
            <p style="opacity:0.8; margin-bottom:0;">Diskon hingga 20% untuk transaksi pertama Anda. Segera daftar dan nikmati kemudahan belanja di Pasar Digital.</p>
        </div>
        <div>
            <a href="<?= site_url('auth/register') ?>" class="btn-pasar btn-pasar-accent" style="padding: 1.25rem 3rem; font-size:1.1rem; border-radius:var(--radius-md);">Daftar Gratis Sekarang</a>
        </div>
    </div>

    <!-- Features Section -->
    <div class="row" style="display:grid; grid-template-columns: repeat(3, 1fr); gap:3rem; margin-bottom:8rem;">
        <div style="text-align:center;">
            <div style="width:80px; height:80px; background:rgba(45,106,79,0.1); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem; font-size:2rem; color:var(--primary);">
                <i class="bi bi-truck"></i>
            </div>
            <h4>Pengiriman Cepat</h4>
            <p class="text-secondary">Kurir kami siap mengantarkan belanjaan Anda tepat waktu di hari yang sama.</p>
        </div>
        <div style="text-align:center;">
            <div style="width:80px; height:80px; background:rgba(212,168,83,0.1); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem; font-size:2rem; color:var(--accent);">
                <i class="bi bi-patch-check"></i>
            </div>
            <h4>Kualitas Terjamin</h4>
            <p class="text-secondary">Hanya bahan pangan segar pilihan yang kami pilihkan untuk dapur Anda.</p>
        </div>
        <div style="text-align:center;">
            <div style="width:80px; height:80px; background:rgba(41,128,185,0.1); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem; font-size:2rem; color:var(--info);">
                <i class="bi bi-shield-lock"></i>
            </div>
            <h4>Pembayaran Aman</h4>
            <p class="text-secondary">Keamanan transaksi adalah prioritas kami dengan berbagai metode pembayaran.</p>
        </div>
    </div>

</div>

<?= $this->endSection() ?>
