<?= $this->extend('layout/buyer') ?>

<?= $this->section('styles') ?>
<style>
    body { background-color: var(--bg-main); }
    
    .cart-layout {
        max-width: 1200px;
        margin: 3rem auto;
        padding: 0 1.5rem;
    }
    
    .cart-header {
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .cart-header h1 {
        font-size: 2rem;
        margin: 0;
    }
    
    .cart-grid {
        display: grid;
        grid-template-columns: 1fr 350px;
        gap: 2rem;
        align-items: start;
    }
    
    @media (max-width: 992px) {
        .cart-grid {
            grid-template-columns: 1fr;
        }
    }
    
    .cart-items {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .cart-item-card {
        display: flex;
        gap: 1.5rem;
        padding: 1.5rem;
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        box-shadow: var(--shadow-sm);
        transition: var(--transition);
        position: relative;
    }
    
    .cart-item-card:hover {
        box-shadow: var(--shadow-md);
        border-color: rgba(45, 106, 79, 0.2);
    }
    
    .cart-item-img {
        width: 120px;
        height: 120px;
        border-radius: var(--radius-sm);
        object-fit: cover;
        background-color: #f8f9fa;
        flex-shrink: 0;
    }
    
    .cart-item-details {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    
    .cart-item-title {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1.15rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.25rem;
    }
    
    .cart-item-shop {
        font-size: 0.85rem;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 0.25rem;
        margin-bottom: 1rem;
    }
    
    .cart-item-price {
        font-weight: 700;
        font-size: 1.1rem;
        color: var(--primary);
    }
    
    .cart-item-unit {
        font-size: 0.85rem;
        color: var(--text-muted);
        font-weight: 400;
    }
    
    .cart-item-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 1rem;
    }
    
    .qty-control {
        display: flex;
        align-items: center;
        background: var(--bg-main);
        border: 1px solid var(--border);
        border-radius: var(--radius-pill);
        padding: 0.25rem;
    }
    
    .qty-btn {
        background: none;
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: var(--text-primary);
        transition: var(--transition);
    }
    
    .qty-btn:hover {
        background: var(--bg-card);
        box-shadow: var(--shadow-sm);
        color: var(--primary);
    }
    
    .qty-input {
        width: 40px;
        text-align: center;
        border: none;
        background: none;
        font-weight: 600;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.95rem;
        -moz-appearance: textfield;
    }
    .qty-input::-webkit-outer-spin-button,
    .qty-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    
    .cart-item-subtotal {
        text-align: right;
    }
    
    .subtotal-label {
        font-size: 0.8rem;
        color: var(--text-muted);
        margin-bottom: 0.2rem;
    }
    
    .subtotal-value {
        font-weight: 700;
        font-size: 1.1rem;
        color: var(--text-primary);
    }
    
    .remove-btn {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: none;
        border: none;
        color: var(--text-muted);
        cursor: pointer;
        font-size: 1.25rem;
        transition: var(--transition);
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .remove-btn:hover {
        background: rgba(192, 57, 43, 0.1);
        color: var(--danger);
    }
    
    .summary-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius-md);
        padding: 2rem;
        box-shadow: var(--shadow-md);
        position: sticky;
        top: calc(var(--header-height) + 2rem);
    }
    
    .summary-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px dashed var(--border);
    }
    
    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 1rem;
        font-size: 0.95rem;
        color: var(--text-secondary);
    }
    
    .summary-total {
        display: flex;
        justify-content: space-between;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 2px solid var(--border);
        font-weight: 700;
        font-size: 1.25rem;
        color: var(--text-primary);
    }
    
    .empty-state {
        text-align: center;
        padding: 6rem 2rem;
        background: var(--bg-card);
        border-radius: var(--radius-lg);
        border: 1px dashed var(--border);
        box-shadow: var(--shadow-sm);
    }
    
    .empty-icon {
        font-size: 5rem;
        color: var(--border);
        margin-bottom: 1.5rem;
        display: inline-block;
        background: var(--bg-main);
        width: 120px;
        height: 120px;
        line-height: 120px;
        border-radius: 50%;
    }
    
    .empty-title {
        font-size: 1.75rem;
        margin-bottom: 0.5rem;
    }
    
    .empty-subtitle {
        color: var(--text-muted);
        margin-bottom: 2rem;
        font-size: 1.05rem;
    }
    
    @media (max-width: 576px) {
        .cart-item-card {
            flex-direction: column;
            gap: 1rem;
        }
        .cart-item-img {
            width: 100%;
            height: 180px;
        }
        .cart-item-actions {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }
        .cart-item-subtotal {
            text-align: left;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="cart-layout">
    <div class="cart-header">
        <div style="background: rgba(45, 106, 79, 0.1); color: var(--primary); width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
            <i class="bi bi-cart3"></i>
        </div>
        <h1>Keranjang Belanja</h1>
    </div>

    <?php if (!empty($cartItems)) : ?>
    <div class="cart-grid">
        <!-- Cart Items -->
        <div class="cart-items">
            <?php foreach ($cartItems as $item) : ?>
                <div class="cart-item-card">
                    <!-- Image -->
                    <?php $imgSrc = $item['gambar'] ? base_url('uploads/products/' . $item['gambar']) : 'https://placehold.co/400x400/e9ecef/a3a3a3?text=No+Image'; ?>
                    <img src="<?= $imgSrc ?>" alt="<?= esc($item['nama_product']) ?>" class="cart-item-img" onerror="this.src='https://placehold.co/400x400/e9ecef/a3a3a3?text=No+Image';">
                    
                    <!-- Details -->
                    <div class="cart-item-details">
                        <div>
                            <div class="cart-item-title"><?= esc($item['nama_product']) ?></div>
                            <div class="cart-item-shop"><i class="bi bi-shop"></i> <?= esc($item['nama_toko']) ?></div>
                            <div class="cart-item-price">Rp <?= number_format($item['harga'], 0, ',', '.') ?> <span class="cart-item-unit">/<?= esc($item['satuan']) ?></span></div>
                        </div>
                        
                        <div class="cart-item-actions">
                            <!-- Qty Control -->
                            <form action="<?= site_url('buyer/cart/update/' . $item['id_cart']) ?>" method="post" class="qty-form">
                                <?= csrf_field() ?>
                                <div class="qty-control">
                                    <button type="button" class="qty-btn" onclick="this.parentNode.querySelector('input[type=number]').stepDown(); this.form.submit();"><i class="bi bi-dash"></i></button>
                                    <input type="number" name="kuantitas" value="<?= $item['kuantitas'] ?>" min="1" max="<?= $item['stok'] ?>" class="qty-input" onchange="this.form.submit()">
                                    <button type="button" class="qty-btn" onclick="this.parentNode.querySelector('input[type=number]').stepUp(); this.form.submit();"><i class="bi bi-plus"></i></button>
                                </div>
                            </form>
                            
                            <!-- Subtotal -->
                            <div class="cart-item-subtotal">
                                <div class="subtotal-label">Subtotal</div>
                                <div class="subtotal-value">Rp <?= number_format($item['harga'] * $item['kuantitas'], 0, ',', '.') ?></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Remove Button -->
                    <form action="<?= site_url('buyer/cart/delete/' . $item['id_cart']) ?>" method="post">
                        <?= csrf_field() ?>
                        <button type="submit" class="remove-btn" onclick="return confirm('Hapus item ini dari keranjang?')" title="Hapus Item">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </form>
                </div>
            <?php endforeach; ?>
            
            <div style="margin-top: 1rem;">
                <a href="<?= site_url('buyer/products') ?>" class="btn-pasar btn-pasar-outline">
                    <i class="bi bi-arrow-left"></i> Lanjut Belanja
                </a>
            </div>
        </div>
        
        <!-- Summary Sidebar -->
        <div>
            <div class="summary-card">
                <h3 class="summary-title">Ringkasan Belanja</h3>
                
                <div class="summary-row">
                    <span>Total Harga (<?= count($cartItems) ?> Barang)</span>
                    <span>Rp <?= number_format($total, 0, ',', '.') ?></span>
                </div>
                
                <div class="summary-total">
                    <span>Total Tagihan</span>
                    <span style="color: var(--primary);">Rp <?= number_format($total, 0, ',', '.') ?></span>
                </div>
                
                <a href="<?= site_url('buyer/checkout') ?>" class="btn-pasar btn-pasar-primary w-100 mt-4" style="font-size: 1.1rem; padding: 1rem; border-radius: var(--radius-sm);">
                    Beli (<span id="cart-count"><?= count($cartItems) ?></span>)
                </a>
                
                <div style="margin-top: 1.5rem; font-size: 0.85rem; color: var(--text-muted); text-align: center; display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
                    <i class="bi bi-shield-check" style="color: var(--success); font-size: 1.25rem;"></i>
                    <span>Transaksi aman dan terpercaya</span>
                </div>
            </div>
        </div>
    </div>
    
    <?php else : ?>
    <!-- Empty State -->
    <div class="empty-state">
        <div class="empty-icon">
            <i class="bi bi-cart-x"></i>
        </div>
        <h2 class="empty-title">Keranjang Belanja Kosong</h2>
        <p class="empty-subtitle">Wah, keranjang belanjamu masih kosong nih. Yuk, mulai isi dengan produk segar pilihanmu!</p>
        <a href="<?= site_url('buyer/products') ?>" class="btn-pasar btn-pasar-primary" style="padding: 1rem 2.5rem; font-size: 1.1rem;">
            Mulai Belanja
        </a>
    </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
