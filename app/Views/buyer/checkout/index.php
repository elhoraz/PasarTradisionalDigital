<?= $this->extend('layout/buyer') ?>

<?= $this->section('styles') ?>
<style>
    body { background-color: var(--bg-main); }
    
    .checkout-container {
        max-width: 1000px;
        margin: 2rem auto;
        padding: 0 1rem;
    }
    
    /* Stepper */
    .stepper {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 3rem;
        gap: 1rem;
    }
    .step {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--text-muted);
        font-weight: 500;
    }
    .step.active { color: var(--primary); }
    .step.completed { color: var(--success); }
    .step-number {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: var(--border);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        font-weight: 700;
    }
    .step.active .step-number { background: var(--primary); }
    .step.completed .step-number { background: var(--success); }
    .step-divider {
        width: 40px;
        height: 2px;
        background: var(--border);
    }
    .step.completed + .step-divider { background: var(--success); }
    
    /* Layout */
    .checkout-grid {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 2rem;
    }
    
    .checkout-block {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 2rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow-sm);
    }
    
    .block-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    /* Order Summary Item */
    .summary-item {
        display: flex;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    .summary-item img {
        width: 60px;
        height: 60px;
        border-radius: var(--radius-sm);
        object-fit: cover;
        border: 1px solid var(--border);
    }
    .summary-item-details { flex-grow: 1; }
    .summary-item-title { font-weight: 500; margin-bottom: 0.25rem; font-size:0.95rem;}
    .summary-item-meta { font-size: 0.85rem; color: var(--text-muted); }
    .summary-item-price { font-weight: 600; }
    
    /* Totals */
    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.75rem;
        font-size: 0.95rem;
        color: var(--text-secondary);
    }
    .summary-row.total {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--primary);
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px dashed var(--border);
    }
    
    .secure-note {
        text-align: center;
        font-size: 0.85rem;
        color: var(--text-muted);
        margin-top: 1rem;
    }
    
    @media (max-width: 768px) {
        .checkout-grid { grid-template-columns: 1fr; }
        .stepper { flex-wrap: wrap; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="checkout-container">
    
    <div class="stepper">
        <div class="step completed">
            <div class="step-number"><i class="bi bi-check"></i></div>
            Keranjang
        </div>
        <div class="step-divider"></div>
        <div class="step active">
            <div class="step-number">2</div>
            Checkout
        </div>
        <div class="step-divider"></div>
        <div class="step">
            <div class="step-number">3</div>
            Pembayaran
        </div>
    </div>
    
    <form action="<?= site_url('buyer/checkout/process') ?>" method="post" id="checkoutForm">
        <?= csrf_field() ?>
        
        <div class="checkout-grid">
            <!-- LEFT: Forms -->
            <div>
                <!-- Block 1: Alamat -->
                <div class="checkout-block">
                    <div class="block-title"><i class="bi bi-geo-alt text-primary"></i> Alamat Pengiriman</div>
                    
                    <?php $savedAddress = session()->get('alamat'); ?>
                    <?php if($savedAddress): ?>
                        <div style="background:var(--bg-main); padding:1rem; border-radius:var(--radius-sm); border:1px solid var(--border); margin-bottom:1rem; position:relative;">
                            <span style="position:absolute; right:1rem; top:1rem; font-size:0.85rem; color:var(--primary); font-weight:600; cursor:pointer;" onclick="document.getElementById('alamat-edit').style.display='block'; this.style.display='none';">Edit</span>
                            <div style="font-weight:600; margin-bottom:0.25rem;"><?= esc(session()->get('nama')) ?></div>
                            <div style="color:var(--text-secondary); font-size:0.95rem; line-height:1.5;">
                                <?= nl2br(esc($savedAddress)) ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="pasar-form-group" id="alamat-edit" <?= $savedAddress ? 'style="display:none;"' : '' ?>>
                        <textarea name="alamat_pengiriman" id="alamat" class="pasar-form-control" rows="3" required oninput="document.getElementById('charCount').innerText = this.value.length;"><?= esc(old('alamat_pengiriman', $savedAddress ?? '')) ?></textarea>
                        <label for="alamat" class="pasar-form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                        <div style="text-align:right; font-size:0.8rem; color:var(--text-muted); margin-top:0.25rem;">
                            <span id="charCount">0</span> / 200 karakter
                        </div>
                    </div>
                </div>
                
                <!-- Block 2: Metode Pembayaran -->
                <div class="checkout-block">
                    <div class="block-title"><i class="bi bi-wallet2 text-primary"></i> Pilih Metode Pembayaran</div>
                    
                    <?php 
                        // Find Midtrans method (QRIS or Transfer) and COD method
                        $midtransMethod = null;
                        $codMethod = null;
                        foreach ($paymentMethods as $pm) {
                            if (stripos($pm['nama_method'], 'tunai') !== false || stripos($pm['nama_method'], 'cod') !== false) {
                                $codMethod = $pm;
                            } else if (!$midtransMethod) {
                                $midtransMethod = $pm;
                            }
                        }
                    ?>

                    <?php if ($midtransMethod): ?>
                    <label class="pasar-radio-card">
                        <input type="radio" name="id_method" value="<?= $midtransMethod['id_method'] ?>" required checked>
                        <div class="pasar-radio-card-content">
                            <div class="radio-circle"></div>
                            <div style="font-size:1.5rem; color:var(--primary); width:32px; text-align:center;"><i class="bi bi-shield-check"></i></div>
                            <div style="flex:1;">
                                <div style="font-weight:600; margin-bottom:0.15rem;">Bayar Online (Midtrans)</div>
                                <div style="font-size:0.85rem; color:var(--text-muted);">QRIS, Transfer Bank, E-Wallet — otomatis terverifikasi</div>
                            </div>
                            <div style="display:flex; gap:0.4rem; align-items:center;">
                                <span style="background:var(--bg-main); border:1px solid var(--border); border-radius:6px; padding:0.15rem 0.5rem; font-size:0.7rem; font-weight:600; color:var(--text-secondary);">QRIS</span>
                                <span style="background:var(--bg-main); border:1px solid var(--border); border-radius:6px; padding:0.15rem 0.5rem; font-size:0.7rem; font-weight:600; color:var(--text-secondary);">Bank</span>
                            </div>
                        </div>
                    </label>
                    <?php endif; ?>

                    <?php if ($codMethod): ?>
                    <label class="pasar-radio-card">
                        <input type="radio" name="id_method" value="<?= $codMethod['id_method'] ?>" required>
                        <div class="pasar-radio-card-content">
                            <div class="radio-circle"></div>
                            <div style="font-size:1.5rem; color:var(--primary); width:32px; text-align:center;"><i class="bi bi-cash-stack"></i></div>
                            <div>
                                <div style="font-weight:600; margin-bottom:0.15rem;">Bayar di Tempat (COD)</div>
                                <div style="font-size:0.85rem; color:var(--text-muted);">Bayar tunai saat barang diterima</div>
                            </div>
                        </div>
                    </label>
                    <?php endif; ?>
                </div>
                
                <!-- We will handle Upload Bukti exclusively on the transaction detail page as instructed in the next section for accurate backend processing. -->
            </div>
            
            <!-- RIGHT: Summary -->
            <div>
                <div class="checkout-block" style="position:sticky; top:calc(var(--header-height) + 2rem);">
                    <div class="block-title">Ringkasan Pesanan</div>
                    
                    <div style="max-height:300px; overflow-y:auto; padding-right:0.5rem; margin-bottom:1.5rem;">
                        <?php foreach ($cartItems as $item) : ?>
                        <div class="summary-item">
                            <?php $img = $item['gambar'] ? base_url('uploads/products/'.$item['gambar']) : 'https://placehold.co/60x60/e9ecef/a3a3a3'; ?>
                            <img src="<?= $img ?>" alt="">
                            <div class="summary-item-details">
                                <div class="summary-item-title"><?= esc($item['nama_product']) ?></div>
                                <div class="summary-item-meta"><?= $item['kuantitas'] ?> x Rp <?= number_format($item['harga'], 0, ',', '.') ?></div>
                            </div>
                            <div class="summary-item-price">Rp <?= number_format($item['harga'] * $item['kuantitas'], 0, ',', '.') ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="summary-row">
                        <span>Subtotal Produk</span>
                        <span>Rp <?= number_format($total, 0, ',', '.') ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Biaya Penanganan</span>
                        <span>Gratis</span>
                    </div>
                    
                    <div class="summary-row total">
                        <span>Total Tagihan</span>
                        <span>Rp <?= number_format($total, 0, ',', '.') ?></span>
                    </div>
                    
                    <button type="submit" class="btn-pasar btn-pasar-primary w-100" style="padding:1rem; font-size:1.1rem; margin-top:1.5rem;" onclick="setBtnLoading(this, true); setTimeout(() => setBtnLoading(this, false), 5000);">
                        Konfirmasi Pesanan
                    </button>
                    
                    <div class="secure-note">
                        <i class="bi bi-shield-lock-fill text-success"></i> Transaksi aman & terenkripsi
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Initial char count
        const alamat = document.getElementById('alamat');
        if(alamat && alamat.value) {
            document.getElementById('charCount').innerText = alamat.value.length;
        }
    });
</script>
<?= $this->endSection() ?>
