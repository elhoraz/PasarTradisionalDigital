<?= $this->extend('layout/buyer') ?>

<?= $this->section('styles') ?>
<style>
    body { background-color: var(--bg-main); }
    
    .detail-container {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 1rem;
    }
    
    .product-main {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 2rem;
        display: grid;
        grid-template-columns: 55% 45%;
        gap: 3rem;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-sm);
    }
    
    /* Left Column: Images */
    .product-gallery {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .main-image-wrapper {
        border-radius: var(--radius-md);
        overflow: hidden;
        background: #f8f9fa;
        aspect-ratio: 1/1;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--border);
    }
    .main-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        cursor: zoom-in;
    }
    .thumbnails {
        display: flex;
        gap: 1rem;
    }
    .thumb-wrapper {
        width: 80px;
        height: 80px;
        border-radius: var(--radius-sm);
        border: 2px solid transparent;
        overflow: hidden;
        cursor: pointer;
        opacity: 0.6;
        transition: var(--transition);
    }
    .thumb-wrapper.active, .thumb-wrapper:hover {
        border-color: var(--primary);
        opacity: 1;
    }
    .thumb-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    /* Right Column: Info */
    .breadcrumb {
        font-size: 0.9rem;
        color: var(--text-muted);
        margin-bottom: 1rem;
    }
    .breadcrumb a { color: var(--text-muted); }
    .breadcrumb a:hover { color: var(--primary); }
    
    .product-title {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.5rem;
        line-height: 1.2;
    }
    
    .rating-row {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
        font-size: 0.95rem;
    }
    
    .price-row {
        font-size: 2.25rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 1.5rem;
    }
    .price-unit {
        font-size: 1.2rem;
        font-weight: 400;
        color: var(--text-secondary);
    }
    
    .divider {
        height: 1px;
        background: var(--border);
        margin: 1.5rem 0;
    }
    
    .seller-card-mini {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        background: var(--bg-main);
        border-radius: var(--radius-sm);
    }
    .seller-card-mini img {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        object-fit: cover;
    }
    
    .stock-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1rem;
        font-size: 0.95rem;
    }
    
    .quantity-selector {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 2rem;
    }
    .qty-input-group {
        display: flex;
        align-items: center;
        border: 1px solid var(--border);
        border-radius: var(--radius-pill);
        overflow: hidden;
    }
    .qty-btn {
        background: transparent;
        border: none;
        width: 40px;
        height: 40px;
        font-size: 1.2rem;
        cursor: pointer;
        color: var(--text-primary);
        transition: var(--transition);
    }
    .qty-btn:hover { background: var(--bg-main); }
    .qty-input {
        width: 50px;
        height: 40px;
        border: none;
        text-align: center;
        font-family: inherit;
        font-weight: 600;
        appearance: textfield;
    }
    .qty-input::-webkit-outer-spin-button, .qty-input::-webkit-inner-spin-button { display: none; }
    
    .action-buttons {
        display: flex;
        gap: 1rem;
    }
    .action-buttons button {
        flex: 1;
        padding: 1rem;
        font-size: 1.05rem;
    }
    
    /* Tabs Below Fold */
    .product-tabs {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        overflow: hidden;
    }
    .tab-nav {
        display: flex;
        border-bottom: 1px solid var(--border);
    }
    .tab-btn {
        padding: 1.25rem 2rem;
        background: transparent;
        border: none;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1.05rem;
        font-weight: 600;
        color: var(--text-secondary);
        cursor: pointer;
        position: relative;
    }
    .tab-btn.active {
        color: var(--primary);
    }
    .tab-btn.active::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: var(--primary);
        border-radius: 3px 3px 0 0;
    }
    .tab-content {
        padding: 2rem;
        display: none;
    }
    .tab-content.active {
        display: block;
    }
    
    /* Reviews */
    .review-summary {
        display: flex;
        gap: 3rem;
        margin-bottom: 3rem;
        padding-bottom: 2rem;
        border-bottom: 1px solid var(--border);
    }
    .review-big-score {
        text-align: center;
    }
    .review-big-score h2 {
        font-size: 4rem;
        color: var(--primary);
        margin: 0;
        line-height: 1;
    }
    .review-card {
        padding: 1.5rem 0;
        border-bottom: 1px dashed var(--border);
    }
    .review-card:last-child { border-bottom: none; }
    
    @media (max-width: 992px) {
        .product-main { grid-template-columns: 1fr; gap: 2rem; }
    }
    @media (max-width: 576px) {
        .product-main { padding: 1.25rem; }
        .action-buttons { flex-direction: column; }
        .tab-btn { padding: 1rem; width: 50%; text-align: center; }
        .review-summary { flex-direction: column; gap: 1.5rem; align-items: center; }
    }
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/medium-zoom@1.0.8/dist/style.min.css">
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php $isLoggedIn = session()->get('isLoggedIn'); ?>

<div class="detail-container">
    <div class="product-main">
        <!-- LEFT: Images -->
        <div class="product-gallery">
            <div class="main-image-wrapper">
                <?php $img = $product['gambar'] ? base_url('uploads/products/'.$product['gambar']) : 'https://placehold.co/800x800/e9ecef/a3a3a3?text=No+Image'; ?>
                <img src="<?= $img ?>" alt="<?= esc($product['nama_product']) ?>" class="main-image" data-zoomable>
            </div>
            <!-- Thumbnails (just repeating the main one for UI demonstration since DB only has 1 image) -->
            <div class="thumbnails">
                <div class="thumb-wrapper active">
                    <img src="<?= $img ?>" class="thumb-img">
                </div>
            </div>
        </div>
        
        <!-- RIGHT: Info -->
        <div class="product-info">
            <div class="breadcrumb">
                <a href="<?= site_url('/') ?>">Beranda</a> › 
                <a href="<?= site_url('buyer/products?category='.$product['id_category']) ?>"><?= esc($product['nama_category']) ?></a> › 
                <span style="color:var(--text-primary);"><?= esc($product['nama_product']) ?></span>
            </div>
            
            <h1 class="product-title"><?= esc($product['nama_product']) ?></h1>
            
            <div class="rating-row">
                <div style="color:#FFC107; font-size:1.1rem;">
                    <?php 
                    $rating = $avgRating ? floatval($avgRating['avg_rating']) : 0;
                    for($i=1; $i<=5; $i++) {
                        if($i <= $rating) echo '<i class="bi bi-star-fill"></i>';
                        elseif($i - 0.5 <= $rating) echo '<i class="bi bi-star-half"></i>';
                        else echo '<i class="bi bi-star"></i>';
                    }
                    ?>
                </div>
                <span style="font-weight:600;"><?= number_format($rating, 1) ?></span>
                <span class="text-muted">|</span>
                <a href="#reviews" onclick="document.querySelector('[data-tab=\'reviews\']').click();" style="text-decoration:underline;">
                    <?= $avgRating ? $avgRating['total_review'] : 0 ?> Ulasan
                </a>
            </div>
            
            <div class="price-row format-rupiah">
                <?= $product['harga'] ?> <span class="price-unit">/ <?= esc($product['satuan']) ?></span>
            </div>
            
            <div class="divider"></div>
            
            <div class="seller-card-mini">
                <!-- Fallback to a placehold.co image if we don't have seller photo joined properly or it's missing -->
                <img src="https://placehold.co/100x100/e9ecef/a3a3a3?text=Toko" alt="Toko">
                <div style="flex-grow:1;">
                    <h4 style="margin:0; font-family:'Plus Jakarta Sans',sans-serif; font-size:1.1rem; display:flex; align-items:center; gap:0.5rem;">
                        <?= esc($product['nama_toko']) ?> 
                        <?php if (($product['status_verifikasi'] ?? '') === 'terverifikasi'): ?>
                            <i class="bi bi-patch-check-fill text-primary" title="Toko Terverifikasi" style="font-size:0.9rem;"></i>
                        <?php endif; ?>
                    </h4>
                    <div style="display:flex; align-items:center; gap:0.5rem; margin-top:0.25rem;">
                        <span class="text-muted" style="font-size:0.85rem;"><i class="bi bi-geo-alt"></i> Pasar Tradisional</span>
                        <span style="color:var(--border);">|</span>
                        <span style="font-size:0.85rem; display:flex; align-items:center; gap:0.25rem;">
                            <i class="bi bi-star-fill text-warning"></i>
                            <span style="font-weight:600; color:var(--text-primary);"><?= $sellerRating && $sellerRating['avg_rating'] ? number_format($sellerRating['avg_rating'], 1) : 'Baru' ?></span>
                        </span>
                    </div>
                </div>
                <a href="<?= site_url('buyer/products?seller='.$product['id_seller']) ?>" class="btn-pasar btn-pasar-outline-accent" style="padding:0.4rem 1rem; border-radius:var(--radius-sm); font-size:0.9rem;">Kunjungi Toko</a>
            </div>
            
            <div class="divider"></div>
            
            <?php 
                $stok = $product['stok'];
                $stokClass = 'text-success';
                $stokIcon = 'bi-check-circle-fill';
                $stokText = 'Stok Tersedia';
                if ($stok == 0) {
                    $stokClass = 'text-danger';
                    $stokIcon = 'bi-x-circle-fill';
                    $stokText = 'Stok Habis';
                } elseif ($stok <= 10) {
                    $stokClass = 'text-warning';
                    $stokIcon = 'bi-exclamation-triangle-fill';
                    $stokText = "Hampir Habis (sisa $stok)";
                }
            ?>
            <div class="stock-info <?= $stokClass ?>">
                <i class="bi <?= $stokIcon ?>"></i>
                <strong><?= $stokText ?></strong>
            </div>
            
            <form action="<?= site_url('buyer/cart/add') ?>" method="post" id="addToCartForm">
                <?= csrf_field() ?>
                <input type="hidden" name="id_product" value="<?= $product['id_product'] ?>">
                
                <div class="quantity-selector">
                    <span style="font-weight:500;">Kuantitas</span>
                    <div class="qty-input-group">
                        <button type="button" class="qty-btn" id="btn-minus" <?= $stok == 0 ? 'disabled' : '' ?>>-</button>
                        <input type="number" name="kuantitas" id="qty-input" class="qty-input" value="1" min="1" max="<?= $stok ?>" <?= $stok == 0 ? 'disabled' : '' ?>>
                        <button type="button" class="qty-btn" id="btn-plus" <?= $stok == 0 ? 'disabled' : '' ?>>+</button>
                    </div>
                    <?php if($stok > 0): ?>
                        <span class="text-muted" style="font-size:0.85rem;">Maks. <?= $stok ?> <?= esc($product['satuan']) ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="action-buttons">
                    <button type="button" onclick="if(requireAuth(<?= $isLoggedIn ? 'true' : 'false' ?>, 'buyer/products/detail/<?= $product['id_product'] ?>')) { animateAddToCart(this); document.getElementById('addToCartForm').submit(); }" class="btn-pasar btn-pasar-outline" <?= $stok == 0 ? 'disabled' : '' ?>>
                        <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                    </button>
                    <button type="button" onclick="if(requireAuth(<?= $isLoggedIn ? 'true' : 'false' ?>, 'buyer/checkout')) { document.getElementById('addToCartForm').action = '<?= site_url('buyer/cart/add_and_checkout') ?>'; document.getElementById('addToCartForm').submit(); }" class="btn-pasar btn-pasar-primary" <?= $stok == 0 ? 'disabled' : '' ?>>
                        Beli Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- TABS: Description & Reviews -->
    <div class="product-tabs" id="reviews">
        <div class="tab-nav">
            <button class="tab-btn active" data-tab="desc">Deskripsi Produk</button>
            <button class="tab-btn" data-tab="reviews">Ulasan Pembeli (<?= count($reviews) ?>)</button>
        </div>
        
        <div class="tab-content active" id="tab-desc">
            <h4 style="margin-bottom:1rem; font-family:'Playfair Display',serif;">Detail Produk</h4>
            <div style="line-height:1.8; color:var(--text-secondary);">
                <?= nl2br(esc($product['deskripsi'])) ?>
                
                <?php if(empty($product['deskripsi'])): ?>
                    <p><em>Tidak ada deskripsi untuk produk ini.</em></p>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="tab-content" id="tab-reviews">
            <?php if(!empty($reviews)): ?>
                <div class="review-summary">
                    <div class="review-big-score">
                        <h2><?= number_format($rating, 1) ?></h2>
                        <div style="color:#FFC107; font-size:1.2rem; margin:0.5rem 0;">
                            <?php 
                            for($i=1; $i<=5; $i++) {
                                if($i <= $rating) echo '<i class="bi bi-star-fill"></i>';
                                elseif($i - 0.5 <= $rating) echo '<i class="bi bi-star-half"></i>';
                                else echo '<i class="bi bi-star"></i>';
                            }
                            ?>
                        </div>
                        <span class="text-muted">Dari <?= count($reviews) ?> ulasan</span>
                    </div>
                    
                    <div style="flex-grow:1; max-width:400px;">
                        <!-- Mock progress bars for visual completeness -->
                        <?php for($i=5; $i>=1; $i--): ?>
                            <div style="display:flex; align-items:center; gap:1rem; margin-bottom:0.5rem;">
                                <div style="display:flex; align-items:center; gap:0.25rem; width:45px; color:var(--text-secondary); font-size:0.9rem;">
                                    <?= $i ?> <i class="bi bi-star-fill text-warning"></i>
                                </div>
                                <div style="flex-grow:1; height:8px; background:var(--border); border-radius:4px; overflow:hidden;">
                                    <?php $w = $i == 5 ? '70%' : ($i == 4 ? '20%' : '5%'); ?>
                                    <div style="height:100%; width:<?= $w ?>; background:var(--warning);"></div>
                                </div>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
                
                <div class="reviews-list">
                    <?php foreach($reviews as $rev): ?>
                    <div class="review-card">
                        <div style="display:flex; gap:1rem;">
                            <!-- Initial Avatar -->
                            <div style="width:48px; height:48px; border-radius:50%; background:var(--primary-light); color:white; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:1.2rem;">
                                <?= strtoupper(substr($rev['nama_pembeli'], 0, 1)) ?>
                            </div>
                            
                            <div style="flex-grow:1;">
                                <div style="display:flex; justify-content:space-between; margin-bottom:0.25rem;">
                                    <h5 style="margin:0; font-family:'Plus Jakarta Sans',sans-serif; font-size:1rem;"><?= esc($rev['nama_pembeli']) ?></h5>
                                    <span class="text-muted" style="font-size:0.85rem;"><?= date('d M Y', strtotime($rev['tanggal_ulasan'])) ?></span>
                                </div>
                                
                                <div style="color:#FFC107; font-size:0.85rem; margin-bottom:0.5rem;">
                                    <?php for($i=1; $i<=5; $i++) { echo $i <= $rev['rating'] ? '<i class="bi bi-star-fill"></i>' : '<i class="bi bi-star"></i>'; } ?>
                                </div>
                                
                                <p style="color:var(--text-secondary); margin:0;">
                                    <?= nl2br(esc($rev['komentar'])) ?>
                                    <?php if(empty($rev['komentar'])) echo "<em>User tidak memberikan komentar.</em>"; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div style="text-align:center; padding: 3rem;">
                    <div style="font-size:3rem; color:var(--border); margin-bottom:1rem;"><i class="bi bi-chat-square-text"></i></div>
                    <h5 style="color:var(--text-secondary);">Belum Ada Ulasan</h5>
                    <p class="text-muted">Jadilah yang pertama memberikan ulasan untuk produk ini setelah membeli!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/medium-zoom@1.0.8/dist/medium-zoom.min.js"></script>
<script>
    // Image Zoom
    mediumZoom('[data-zoomable]', {
        margin: 24,
        background: 'rgba(255, 255, 255, 0.95)'
    });

    // Quantity Stepper
    const qtyInput = document.getElementById('qty-input');
    const btnMinus = document.getElementById('btn-minus');
    const btnPlus = document.getElementById('btn-plus');
    const max = parseInt(qtyInput.getAttribute('max')) || 0;

    if (max > 0) {
        btnMinus.addEventListener('click', () => {
            let val = parseInt(qtyInput.value);
            if (val > 1) qtyInput.value = val - 1;
        });

        btnPlus.addEventListener('click', () => {
            let val = parseInt(qtyInput.value);
            if (val < max) qtyInput.value = val + 1;
        });

        qtyInput.addEventListener('change', () => {
            let val = parseInt(qtyInput.value);
            if (isNaN(val) || val < 1) qtyInput.value = 1;
            if (val > max) qtyInput.value = max;
        });
    }

    // Tabs
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Remove active classes
            tabBtns.forEach(b => b.classList.remove('active'));
            tabContents.forEach(c => c.classList.remove('active'));
            
            // Add active class
            btn.classList.add('active');
            document.getElementById('tab-' + btn.dataset.tab).classList.add('active');
        });
    });
</script>
<?= $this->endSection() ?>
