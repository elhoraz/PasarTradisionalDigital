<?= $this->extend('layout/buyer') ?>

<?= $this->section('styles') ?>
<style>
    body { background-color: var(--bg-main); }
    
    .browse-layout {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 3rem;
        max-width: 1300px;
        margin: 3rem auto;
        padding: 0 1.5rem;
    }
    
    /* Elegant Sidebar */
    .filter-sidebar {
        position: sticky;
        top: calc(var(--header-height) + 2rem);
        height: fit-content;
    }
    
    .filter-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        padding: 2rem;
        box-shadow: var(--shadow-sm);
    }
    
    .filter-section {
        margin-bottom: 2rem;
        padding-bottom: 2rem;
        border-bottom: 1px solid var(--border);
    }
    .filter-section:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
    
    .filter-title {
        font-weight: 700;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--text-primary);
        margin-bottom: 1.5rem;
        display: block;
    }
    
    .cat-list { list-style: none; padding: 0; }
    .cat-item { margin-bottom: 0.75rem; }
    .cat-link {
        color: var(--text-secondary);
        font-size: 0.95rem;
        transition: var(--transition);
        display: flex;
        justify-content: space-between;
    }
    .cat-link:hover, .cat-link.active { color: var(--primary); font-weight: 600; padding-left: 5px; }
    
    /* Product Grid Styling */
    .results-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2.5rem;
    }
    
    .results-count { font-size: 1.1rem; color: var(--text-secondary); }
    .results-count strong { color: var(--text-primary); }
    
    .grid-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 2rem;
    }

    @media (max-width: 992px) {
        .browse-layout { grid-template-columns: 1fr; }
        .filter-sidebar { display: none; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="browse-layout">
    <!-- Sidebar -->
    <aside class="filter-sidebar">
        <div class="filter-card">
            <div class="filter-section">
                <span class="filter-title">Kategori</span>
                <ul class="cat-list">
                    <?php $currentCat = $_GET['category'] ?? ''; ?>
                    <li class="cat-item">
                        <a href="<?= site_url('buyer/products') ?>" class="cat-link <?= $currentCat == '' ? 'active' : '' ?>">
                            Semua Kategori
                        </a>
                    </li>
                    <?php if(!empty($categories)): foreach($categories as $cat): ?>
                    <li class="cat-item">
                        <a href="<?= site_url('buyer/products?category='.$cat['id_category']) ?>" class="cat-link <?= $currentCat == $cat['id_category'] ? 'active' : '' ?>">
                            <?= esc($cat['nama_category']) ?>
                        </a>
                    </li>
                    <?php endforeach; endif; ?>
                </ul>
            </div>
            
            <div class="filter-section">
                <span class="filter-title">Filter Lainnya</span>
                <div class="mb-3">
                    <label class="pasar-checkbox">
                        <input type="checkbox"> <span>Produk Terverifikasi</span>
                    </label>
                </div>
                <div class="mb-3">
                    <label class="pasar-checkbox">
                        <input type="checkbox"> <span>Stok Tersedia</span>
                    </label>
                </div>
            </div>

            <a href="<?= site_url('buyer/products') ?>" class="btn-pasar btn-pasar-outline w-100" style="font-size:0.85rem;">Reset Filter</a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="browse-content">
        <div class="results-header">
            <div class="results-count">
                Menampilkan <strong><?= count($products) ?></strong> Produk
            </div>
            <div style="display:flex; gap:1rem;">
                <select class="btn-pasar btn-pasar-outline" style="padding: 0.5rem 1rem; font-size:0.9rem; -webkit-appearance: none; background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%23007CB2%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E'); background-repeat: no-repeat; background-position: right .7rem top 50%; background-size: .65rem auto; padding-right: 2.5rem;">
                    <option>Terbaru</option>
                    <option>Harga Terendah</option>
                    <option>Harga Tertinggi</option>
                </select>
            </div>
        </div>

        <?php if(!empty($products)): ?>
            <div class="grid-container">
                <?php foreach($products as $prod): ?>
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
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="text-align:center; padding: 5rem 2rem; background:white; border-radius:var(--radius-lg); border:1px dashed var(--border);">
                <div style="font-size:4rem; opacity:0.2; margin-bottom:1.5rem;"><i class="bi bi-box-seam"></i></div>
                <h3>Belum Ada Produk</h3>
                <p class="text-secondary">Maaf, kategori ini belum memiliki produk yang tersedia.</p>
                <a href="<?= site_url('buyer/products') ?>" class="btn-pasar btn-pasar-primary mt-3">Lihat Semua Produk</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
