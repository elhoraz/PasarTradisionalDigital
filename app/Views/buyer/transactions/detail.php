<?= $this->extend('layout/buyer') ?>

<?= $this->section('styles') ?>
<style>
    body { background-color: var(--bg-main); }
    
    .transaction-container {
        max-width: 1000px;
        margin: 2rem auto;
        padding: 0 1rem;
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: 2rem;
    }
    
    .card-block {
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
        border-bottom: 1px solid var(--border);
        padding-bottom: 1rem;
    }
    
    /* Payment Instruction Cards */
    .payment-instruction {
        background: var(--bg-main);
        border: 1px solid var(--primary-light);
        border-radius: var(--radius-md);
        padding: 2rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .payment-instruction::before {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 100%; height: 4px;
        background: var(--primary);
    }
    .payment-qr {
        width: 200px;
        height: 200px;
        background: white;
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 10px;
        margin: 1.5rem auto;
    }
    .bank-account-box {
        background: white;
        border: 1px dashed var(--border);
        border-radius: var(--radius-sm);
        padding: 1.5rem;
        margin: 1.5rem 0;
        text-align: left;
    }
    .copy-btn {
        background: var(--bg-main);
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        padding: 0.2rem 0.5rem;
        font-size: 0.8rem;
        cursor: pointer;
        color: var(--text-primary);
    }
    .copy-btn:hover { background: var(--border); }
    
    /* Upload Drag & Drop */
    .upload-zone {
        border: 2px dashed var(--border);
        border-radius: var(--radius-md);
        padding: 3rem 2rem;
        text-align: center;
        background: white;
        cursor: pointer;
        transition: var(--transition);
        position: relative;
    }
    .upload-zone:hover, .upload-zone.dragover {
        border-color: var(--primary);
        background: rgba(45, 106, 79, 0.02);
    }
    .upload-icon {
        font-size: 2.5rem;
        color: var(--primary-light);
        margin-bottom: 1rem;
    }
    .upload-input {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        opacity: 0; cursor: pointer;
    }
    .preview-img {
        max-width: 100%;
        max-height: 200px;
        border-radius: var(--radius-sm);
        display: none;
        margin: 1rem auto 0;
    }
    
    /* Vertical Timeline */
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    .timeline::before {
        content: '';
        position: absolute;
        top: 0; left: 11px;
        height: 100%; width: 2px;
        background: var(--border);
    }
    .timeline-step {
        position: relative;
        margin-bottom: 2rem;
    }
    .timeline-step:last-child { margin-bottom: 0; }
    .timeline-indicator {
        position: absolute;
        left: -30px;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: white;
        border: 2px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2;
    }
    .timeline-step.completed .timeline-indicator {
        background: var(--success);
        border-color: var(--success);
        color: white;
    }
    .timeline-step.current .timeline-indicator {
        border-color: var(--primary);
        border-width: 4px;
        animation: pulseRing 2s infinite;
    }
    @keyframes pulseRing {
        0% { box-shadow: 0 0 0 0 rgba(45, 106, 79, 0.4); }
        70% { box-shadow: 0 0 0 10px rgba(45, 106, 79, 0); }
        100% { box-shadow: 0 0 0 0 rgba(45, 106, 79, 0); }
    }
    .timeline-content h5 { margin: 0 0 0.25rem 0; font-size: 0.95rem; }
    .timeline-content p { margin: 0; font-size: 0.85rem; color: var(--text-muted); }
    .timeline-step.completed .timeline-content h5, 
    .timeline-step.current .timeline-content h5 { font-weight: 700; color: var(--text-primary); }
    .timeline-step.future .timeline-content h5 { color: var(--text-muted); }
    
    
    /* ═══════ QRIS Premium Payment Section ═══════ */
    .qris-pay-section {
        margin-top: 2.5rem;
        border-top: 1px solid var(--border);
        padding-top: 2.5rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .qris-pay-glow {
        position: absolute;
        top: -60px; left: 50%;
        transform: translateX(-50%);
        width: 300px; height: 300px;
        background: radial-gradient(circle, rgba(45,106,79,0.08) 0%, transparent 70%);
        pointer-events: none;
        animation: qrisGlowPulse 4s ease-in-out infinite;
    }
    @keyframes qrisGlowPulse {
        0%, 100% { opacity: 0.5; transform: translateX(-50%) scale(0.9); }
        50% { opacity: 1; transform: translateX(-50%) scale(1.15); }
    }
    .qris-pay-icon {
        width: 64px; height: 64px;
        margin: 0 auto 1rem;
        background: linear-gradient(135deg, #2d6a4f 0%, #40916c 100%);
        border-radius: 18px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.8rem; color: #fff;
        box-shadow: 0 8px 24px rgba(45,106,79,0.3);
        animation: qrisIconFloat 3s ease-in-out infinite;
    }
    @keyframes qrisIconFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-6px); }
    }
    .qris-pay-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.25rem; font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.5rem;
    }
    .qris-pay-desc {
        font-size: 0.85rem; color: var(--text-muted);
        margin-bottom: 1.75rem; max-width: 360px;
        margin-left: auto; margin-right: auto;
        line-height: 1.6;
    }
    /* Button */
    .qris-pay-btn {
        position: relative; overflow: hidden;
        display: inline-flex; align-items: center; justify-content: center;
        width: 100%; padding: 1.1rem 2rem;
        background: linear-gradient(135deg, #2d6a4f 0%, #40916c 50%, #52b788 100%);
        background-size: 200% 200%;
        color: #fff; border: none; border-radius: 14px;
        font-size: 1.05rem; font-weight: 700;
        font-family: 'Plus Jakarta Sans', sans-serif;
        cursor: pointer;
        box-shadow: 0 6px 20px rgba(45,106,79,0.35);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .qris-pay-btn:hover {
        transform: translateY(-3px) scale(1.015);
        box-shadow: 0 12px 32px rgba(45,106,79,0.45);
        background-position: 100% 100%;
    }
    .qris-pay-btn:active { transform: translateY(0) scale(0.98); }
    .qris-btn-content { position: relative; z-index: 2; display: flex; align-items: center; gap: 0.6rem; }
    .qris-btn-shimmer {
        position: absolute; top: 0; left: -100%; width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        animation: qrisShimmer 3s infinite;
        z-index: 1;
    }
    @keyframes qrisShimmer {
        0% { left: -100%; }
        100% { left: 200%; }
    }
    .qris-pay-btn.qris-btn-loading {
        pointer-events: none; opacity: 0.7;
    }
    .qris-pay-btn.qris-btn-loading .qris-btn-content::after {
        content: ''; display: inline-block;
        width: 18px; height: 18px;
        border: 2px solid rgba(255,255,255,0.4);
        border-top-color: #fff; border-radius: 50%;
        animation: qrisSpin 0.6s linear infinite; margin-left: 8px;
    }
    @keyframes qrisSpin { to { transform: rotate(360deg); } }
    /* Badges */
    .qris-pay-badges {
        display: flex; flex-wrap: wrap; justify-content: center; gap: 0.5rem;
        margin-top: 1.25rem;
    }
    .qris-pay-badges span {
        background: var(--bg-main); border: 1px solid var(--border);
        border-radius: 20px; padding: 0.3rem 0.85rem;
        font-size: 0.75rem; color: var(--text-secondary); font-weight: 600;
        transition: all 0.3s ease;
    }
    .qris-pay-badges span:hover {
        border-color: var(--primary); color: var(--primary);
        transform: translateY(-2px);
    }

    /* Receipt */
    .receipt-block {
        border: 1px solid var(--primary-light);
        background: linear-gradient(135deg, #f8fcf9 0%, #fff 100%);
    }
    .receipt-inner {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 1.75rem;
    }
    @media print {
        body * { visibility: hidden; }
        #receipt-print, #receipt-print * { visibility: visible; }
        #receipt-print { position: absolute; left: 0; top: 0; width: 100%; }
    }

    @media (max-width: 768px) {
        .transaction-container { grid-template-columns: 1fr; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container" style="max-width: 1000px; margin: 1.5rem auto 0; padding: 0 1rem;">
    <a href="<?= site_url('buyer/transactions') ?>" style="color:var(--text-secondary);"><i class="bi bi-arrow-left"></i> Kembali ke Daftar Transaksi</a>
</div>

<div class="transaction-container">
    <!-- LEFT COLUMN: Main Content -->
    <div>
        <?php if ($transaction['status'] === 'menunggu_pembayaran'): ?>
            <!-- Payment Instructions -->
            <div class="card-block" style="border-top: 4px solid var(--primary);">
                <div style="text-align:center; margin-bottom: 2rem;">
                    <div style="font-size: 0.9rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; font-weight: 700;">Selesaikan Pembayaran Dalam</div>
                    <div id="countdown-timer" style="font-size: 2.5rem; font-weight: 800; color: var(--danger); font-family: 'Plus Jakarta Sans', monospace; margin-top: 0.5rem; display:flex; justify-content:center; gap:10px;">
                        <span class="timer-box">24</span><span style="color:var(--text-primary)">:</span><span class="timer-box">00</span><span style="color:var(--text-primary)">:</span><span class="timer-box">00</span>
                    </div>
                    <div style="font-size: 0.85rem; color: var(--text-muted); margin-top: 0.5rem;">Jatuh tempo: <?= date('d M Y, H:i', strtotime($transaction['tanggal_transaction'] . ' +1 day')) ?></div>
                </div>
                
                <?php 
                    $method = strtolower($transaction['nama_method']);
                    $isCOD = (strpos($method, 'tunai') !== false || strpos($method, 'cod') !== false);
                ?>

                <?php if ($isCOD): ?>
                    <div class="payment-instruction" style="border-color:var(--success); background:rgba(40, 167, 69, 0.05);">
                        <div style="font-size:2.5rem; color:var(--success); margin-bottom:0.5rem;"><i class="bi bi-wallet2"></i></div>
                        <h3 style="font-family:'Plus Jakarta Sans',serif; font-size:1.2rem; font-weight:800; color:var(--success);">Bayar di Tempat (COD)</h3>
                        <p class="text-secondary" style="font-size:0.9rem;">Siapkan uang tunai sejumlah total pesanan saat kurir tiba.</p>
                    </div>
                <?php endif; ?>

                <div style="background: white; padding: 1.5rem; border-radius: 12px; text-align: center; border: 1px solid var(--border); box-shadow: 0 4px 6px rgba(0,0,0,0.02); margin-top:1rem;">
                    <div style="font-size:1rem; color:var(--text-muted); margin-bottom:0.25rem;">Total Tagihan</div>
                    <div style="font-size:2rem; font-weight:800; color:var(--primary-dark);">Rp <?= number_format($transaction['total_harga'], 0, ',', '.') ?></div>
                </div>

                <?php if (!$isCOD && !empty($snapToken)): ?>
                    <div class="qris-pay-section">
                        <div class="qris-pay-glow"></div>
                        <div class="qris-pay-icon">
                            <i class="bi bi-qr-code-scan"></i>
                        </div>
                        <h4 class="qris-pay-title">Bayar via Midtrans</h4>
                        <p class="qris-pay-desc">Klik tombol di bawah untuk membuka halaman pembayaran aman dari Midtrans.</p>
                        
                        <button id="pay-button" class="qris-pay-btn">
                            <span class="qris-btn-shimmer"></span>
                            <span class="qris-btn-content">
                                <i class="bi bi-shield-lock-fill"></i>
                                Bayar Sekarang
                            </span>
                        </button>
                    </div>

                    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?= getenv('MIDTRANS_CLIENT_KEY') ?>"></script>
                    <script>
                        document.getElementById('pay-button').addEventListener('click', function(){
                            this.classList.add('qris-btn-loading');
                            const btn = this;
                            snap.pay('<?= esc($snapToken) ?>', {
                                onSuccess: function(result){ window.location.reload(); },
                                onPending: function(result){ 
                                    btn.classList.remove('qris-btn-loading');
                                    PasarAlert.success("Menunggu pembayaran Anda!"); 
                                },
                                onError: function(result){ 
                                    btn.classList.remove('qris-btn-loading');
                                    PasarAlert.error("Pembayaran gagal!"); 
                                },
                                onClose: function(){ btn.classList.remove('qris-btn-loading'); }
                            });
                        });
                    </script>
                <?php endif; ?>

                <div style="margin-top: 1.5rem; text-align: center; padding-top: 1.5rem; border-top: 1px dashed var(--border);">
                    <button type="button" onclick="openCancelModal()" class="btn-pasar" style="background: transparent; color: var(--danger); border: 1px solid var(--danger); padding: 0.75rem 2rem; border-radius: 8px; font-weight: 600; width: 100%; transition: all 0.3s ease;">
                        <i class="bi bi-x-circle me-2"></i>Batalkan Pesanan
                    </button>
                </div>
                
                <!-- Cancel Reason Modal -->
                <div id="cancelModal" class="pasar-modal-backdrop" style="display: none; align-items: center; justify-content: center; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1050;">
                    <div class="pasar-modal" style="background: var(--bg-card); padding: 2rem; border-radius: var(--radius-lg); width: 90%; max-width: 400px; box-shadow: var(--shadow-lg); animation: slideInUp 0.3s forwards;">
                        <h3 style="font-family: 'Playfair Display', serif; margin-bottom: 1rem; color: var(--danger); text-align: center;"><i class="bi bi-exclamation-triangle me-2"></i>Batalkan Pesanan</h3>
                        <p style="font-size: 0.9rem; color: var(--text-secondary); text-align: center; margin-bottom: 1.5rem;">Apakah Anda yakin ingin membatalkan pesanan ini? Silakan berikan alasan pembatalan.</p>
                        
                        <form id="form-cancel-order" action="<?= site_url('buyer/transactions/cancel/' . $transaction['id_transaction']) ?>" method="post">
                            <?= csrf_field() ?>
                            <div class="pasar-form-group" style="margin-bottom: 1.5rem; text-align: left;">
                                <label for="alasan_batal" style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.5rem; display: block; font-weight: 500;">Pilih Alasan Pembatalan <span class="text-danger">*</span></label>
                                <select name="alasan_batal" id="alasan_batal" class="pasar-form-control has-value" style="padding: 0.75rem 1rem; cursor: pointer; background-color: var(--bg-main);" required>
                                    <option value="" disabled selected>Pilih Alasan</option>
                                    <option value="Ingin mengubah rincian pesanan (varian, jumlah)">Ingin mengubah rincian pesanan (varian, jumlah)</option>
                                    <option value="Ingin mengubah alamat pengiriman">Ingin mengubah alamat pengiriman</option>
                                    <option value="Menemukan harga yang lebih murah">Menemukan harga yang lebih murah</option>
                                    <option value="Penjual tidak segera merespon">Penjual tidak segera merespon</option>
                                    <option value="Berubah pikiran / Tidak jadi membeli">Berubah pikiran / Tidak jadi membeli</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div style="display: flex; gap: 1rem;">
                                <button type="button" onclick="closeCancelModal()" class="btn-pasar btn-pasar-outline w-100">Kembali</button>
                                <button type="submit" class="btn-pasar btn-pasar-danger w-100">Batalkan</button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <script>
                    function openCancelModal() {
                        const modal = document.getElementById('cancelModal');
                        modal.style.display = 'flex';
                        // Force reflow
                        void modal.offsetWidth;
                        modal.classList.add('show');
                    }
                    function closeCancelModal() {
                        const modal = document.getElementById('cancelModal');
                        modal.classList.remove('show');
                        setTimeout(() => {
                            modal.style.display = 'none';
                        }, 300);
                    }
                </script>
            </div>
        <?php endif; ?>

        <?php if ($transaction['bukti_pembayaran'] && $transaction['status'] !== 'menunggu_pembayaran'): ?>
            <div class="card-block">
                <div class="block-title">Bukti Pembayaran</div>
                <img src="<?= base_url('uploads/payments/' . $transaction['bukti_pembayaran']) ?>" alt="Bukti Pembayaran" style="max-width:300px; border-radius:var(--radius-sm); border:1px solid var(--border);">
            </div>
        <?php endif; ?>

        <?php if ($transaction['status'] !== 'menunggu_pembayaran' && $transaction['status'] !== 'dibatalkan'): ?>
            <!-- STRUK BELANJA -->
            <div class="card-block receipt-block" id="receipt-area">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
                    <div class="block-title" style="margin-bottom:0; border:none; padding:0;">
                        <i class="bi bi-receipt-cutoff text-primary"></i> Struk Belanja
                    </div>
                    <button onclick="printReceipt()" class="btn-pasar btn-pasar-outline" style="padding:0.4rem 1rem; font-size:0.85rem; border-radius:8px;">
                        <i class="bi bi-printer me-1"></i> Cetak
                    </button>
                </div>

                <div class="receipt-inner" id="receipt-print">
                    <div style="text-align:center; padding-bottom:1.25rem; border-bottom:2px dashed var(--border); margin-bottom:1.25rem;">
                        <div style="font-family:'Playfair Display',serif; font-size:1.3rem; font-weight:700; color:var(--primary-dark);">
                            <i class="bi bi-shop"></i> Pasar Digital
                        </div>
                        <div style="font-size:0.8rem; color:var(--text-muted); margin-top:0.25rem;">Struk Pembayaran Elektronik</div>
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.5rem; font-size:0.85rem; margin-bottom:1.25rem;">
                        <div>
                            <div style="color:var(--text-muted); font-size:0.75rem; text-transform:uppercase; letter-spacing:0.5px;">No. Pesanan</div>
                            <div style="font-weight:700;">#<?= $transaction['id_transaction'] ?></div>
                        </div>
                        <div style="text-align:right;">
                            <div style="color:var(--text-muted); font-size:0.75rem; text-transform:uppercase; letter-spacing:0.5px;">Tanggal</div>
                            <div style="font-weight:600;"><?= date('d/m/Y H:i', strtotime($transaction['tanggal_transaction'])) ?></div>
                        </div>
                        <div>
                            <div style="color:var(--text-muted); font-size:0.75rem; text-transform:uppercase; letter-spacing:0.5px;">Pembeli</div>
                            <div style="font-weight:600;"><?= esc($transaction['nama_pembeli']) ?></div>
                        </div>
                        <div style="text-align:right;">
                            <div style="color:var(--text-muted); font-size:0.75rem; text-transform:uppercase; letter-spacing:0.5px;">Pembayaran</div>
                            <div style="font-weight:600;"><?= esc($transaction['nama_method']) ?></div>
                        </div>
                    </div>

                    <div style="border-top:1px dashed var(--border); border-bottom:1px dashed var(--border); padding:1rem 0; margin-bottom:1rem;">
                        <?php foreach ($details as $i => $detail): ?>
                            <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:<?= $i < count($details)-1 ? '0.75rem' : '0' ?>; font-size:0.9rem;">
                                <div style="flex:1;">
                                    <div style="font-weight:600;"><?= esc($detail['nama_product']) ?></div>
                                    <div style="color:var(--text-muted); font-size:0.8rem;"><?= $detail['kuantitas'] ?> x Rp <?= number_format($detail['harga_satuan'], 0, ',', '.') ?></div>
                                </div>
                                <div style="font-weight:700; white-space:nowrap; margin-left:1rem;">Rp <?= number_format($detail['harga_satuan'] * $detail['kuantitas'], 0, ',', '.') ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div style="display:flex; justify-content:space-between; font-size:1.2rem; font-weight:800; color:var(--primary-dark);">
                        <span>TOTAL</span>
                        <span>Rp <?= number_format($transaction['total_harga'], 0, ',', '.') ?></span>
                    </div>

                    <div style="text-align:center; margin-top:1.25rem; padding-top:1rem; border-top:2px dashed var(--border);">
                        <div style="font-size:0.8rem; color:var(--success); font-weight:700;">
                            <i class="bi bi-check-circle-fill"></i> LUNAS
                        </div>
                        <div style="font-size:0.75rem; color:var(--text-muted); margin-top:0.25rem;">Terima kasih telah berbelanja di Pasar Digital</div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="card-block">
            <div class="block-title">Detail Pesanan</div>
            
            <?php if ($transaction['status'] === 'dibatalkan'): ?>
                <div style="background: rgba(220, 53, 69, 0.05); border: 1px solid var(--danger); border-radius: var(--radius-md); padding: 1.5rem; text-align: center; margin-bottom: 2rem;">
                    <div style="font-size: 3rem; color: var(--danger); margin-bottom: 0.5rem;"><i class="bi bi-x-circle"></i></div>
                    <h5 style="font-family: 'Playfair Display', serif; font-size: 1.25rem; font-weight: 700; color: var(--danger); margin-bottom: 0.5rem;">Pesanan Dibatalkan</h5>
                    
                    <?php if (!empty($transaction['alasan_batal'])): ?>
                        <div style="background: white; border-radius: 6px; padding: 1rem; margin-top: 1rem; border: 1px dashed var(--danger); text-align: left;">
                            <div style="font-size: 0.75rem; text-transform: uppercase; color: var(--danger); font-weight: 700; margin-bottom: 0.25rem;">Alasan Pembatalan:</div>
                            <div style="font-size: 0.9rem; color: var(--text-secondary); line-height: 1.5;"><?= nl2br(esc($transaction['alasan_batal'])) ?></div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div style="display:flex; justify-content:space-between; margin-bottom:1rem; font-size:0.9rem;">
                <span class="text-muted">Tanggal Pesanan:</span>
                <span style="font-weight:500;"><?= date('d M Y, H:i', strtotime($transaction['tanggal_transaction'])) ?></span>
            </div>
            <div style="display:flex; justify-content:space-between; margin-bottom:1rem; font-size:0.9rem;">
                <span class="text-muted">Metode Pembayaran:</span>
                <span style="font-weight:500; color:var(--primary);"><i class="bi bi-credit-card me-1"></i><?= esc($transaction['nama_method']) ?></span>
            </div>
            <div style="display:flex; justify-content:space-between; margin-bottom:1.5rem; font-size:0.9rem;">
                <span class="text-muted">Alamat Pengiriman:</span>
                <span style="font-weight:500; text-align:right; max-width:60%;"><?= nl2br(esc($transaction['alamat_pengiriman'])) ?></span>
            </div>
            
            <table style="width:100%; border-collapse:collapse; margin-bottom:1rem;">
                <thead style="background:var(--bg-main); font-size:0.85rem; color:var(--text-muted);">
                    <tr>
                        <th style="padding:0.75rem; text-align:left; border-radius:var(--radius-sm) 0 0 var(--radius-sm);">Produk</th>
                        <th style="padding:0.75rem; text-align:center;">Kuantitas</th>
                        <th style="padding:0.75rem; text-align:right; border-radius:0 var(--radius-sm) var(--radius-sm) 0;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($details as $detail): ?>
                        <tr style="border-bottom:1px solid var(--border);">
                            <td style="padding:1rem 0.5rem;">
                                <div style="display:flex; align-items:center; gap:1rem;">
                                    <?php $img = $detail['gambar'] ? base_url('uploads/products/'.$detail['gambar']) : 'https://placehold.co/50x50/e9ecef/a3a3a3'; ?>
                                    <img src="<?= $img ?>" style="width:50px; height:50px; border-radius:4px; object-fit:cover;">
                                    <div>
                                        <div style="font-weight:500; font-size:0.95rem;"><?= esc($detail['nama_product']) ?></div>
                                        <div style="font-size:0.8rem; color:var(--text-muted);"><i class="bi bi-shop"></i> <?= esc($detail['nama_toko']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td style="padding:1rem 0.5rem; text-align:center; font-weight:500;">x<?= $detail['kuantitas'] ?></td>
                            <td style="padding:1rem 0.5rem; text-align:right; font-weight:600;">Rp <?= number_format($detail['harga_satuan'] * $detail['kuantitas'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div style="display:flex; justify-content:space-between; padding-top:1rem; font-size:1.25rem; font-weight:700;">
                <span>Total</span>
                <span class="text-primary">Rp <?= number_format($transaction['total_harga'], 0, ',', '.') ?></span>
            </div>
            
            <?php if ($transaction['status'] === 'dikirim'): ?>
                <form action="<?= site_url('buyer/transactions/confirm/' . $transaction['id_transaction']) ?>" method="post" class="mt-4">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn-pasar btn-pasar-primary w-100" style="padding:1rem;">Pesanan Diterima (Selesaikan Pesanan)</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- RIGHT COLUMN: Timeline & Status -->
    <div>
        <div class="card-block" style="position:sticky; top:calc(var(--header-height) + 2rem);">
            <h4 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:1.1rem; margin-bottom:1.5rem;">Status Pesanan</h4>
            
            <?php 
                $statuses = ['menunggu_pembayaran', 'diproses', 'dikirim', 'selesai'];
                $currentIndex = array_search($transaction['status'], $statuses);
                $isCancelled = ($transaction['status'] === 'dibatalkan');
            ?>
            
            <div class="timeline <?= $isCancelled ? 'timeline-cancelled' : '' ?>" <?= $isCancelled ? 'style="opacity: 0.6;"' : '' ?>>
                <div class="timeline-step <?= $currentIndex >= 0 || $isCancelled ? 'completed' : 'future' ?>">
                    <div class="timeline-indicator"><i class="bi bi-check"></i></div>
                    <div class="timeline-content">
                        <h5>Pesanan Dibuat</h5>
                        <p><?= date('d M Y, H:i', strtotime($transaction['tanggal_transaction'])) ?></p>
                    </div>
                </div>
                
                <?php if ($isCancelled): ?>
                    <div class="timeline-step current" style="border-left-color: transparent;">
                        <div class="timeline-indicator" style="background: var(--danger); border-color: var(--danger); color: white;"><i class="bi bi-x"></i></div>
                        <div class="timeline-content">
                            <h5 style="color: var(--danger);">Dibatalkan</h5>
                            <p>Pesanan telah dibatalkan</p>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="timeline-step <?= $currentIndex >= 0 ? ($currentIndex == 0 ? 'current' : 'completed') : 'future' ?>">
                        <div class="timeline-indicator"><?= $currentIndex > 0 ? '<i class="bi bi-check"></i>' : '' ?></div>
                        <div class="timeline-content">
                            <h5>Menunggu Pembayaran</h5>
                            <p><?= $currentIndex == 0 ? 'Silakan lakukan pembayaran' : 'Pembayaran terkonfirmasi' ?></p>
                        </div>
                    </div>

                    
                    <div class="timeline-step <?= $currentIndex >= 1 ? ($currentIndex == 1 ? 'current' : 'completed') : 'future' ?>">
                        <div class="timeline-indicator"><?= $currentIndex > 1 ? '<i class="bi bi-check"></i>' : '' ?></div>
                        <div class="timeline-content">
                            <h5>Diproses Pedagang</h5>
                            <p><?= $currentIndex == 1 ? 'Pedagang sedang menyiapkan pesanan' : ($currentIndex > 1 ? 'Pesanan selesai disiapkan' : '') ?></p>
                        </div>
                    </div>
                    
                    <div class="timeline-step <?= $currentIndex >= 2 ? ($currentIndex == 2 ? 'current' : 'completed') : 'future' ?>">
                        <div class="timeline-indicator"><?= $currentIndex > 2 ? '<i class="bi bi-check"></i>' : '' ?></div>
                        <div class="timeline-content">
                            <h5>Dikirim</h5>
                            <p><?= $currentIndex == 2 ? 'Pesanan dalam perjalanan' : ($currentIndex > 2 ? 'Pesanan tiba' : '') ?></p>
                        </div>
                    </div>
                    
                    <div class="timeline-step <?= $currentIndex == 3 ? 'completed' : 'future' ?>">
                        <div class="timeline-indicator"><?= $currentIndex == 3 ? '<i class="bi bi-check"></i>' : '' ?></div>
                        <div class="timeline-content">
                            <h5>Selesai</h5>
                            <p><?= $currentIndex == 3 ? 'Transaksi berhasil' : '' ?></p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <?php if ($transaction['status'] === 'selesai' && empty($transaction['review'])): // Adjust if you have review check logic ?>
                <div class="mt-4 pt-3" style="border-top:1px dashed var(--border); text-align:center;">
                    <p style="font-size:0.9rem; color:var(--text-secondary); margin-bottom:1rem;">Bagaimana kualitas produk yang Anda terima?</p>
                    <a href="<?= site_url('buyer/reviews/create/'.$transaction['id_transaction'].'/'.$details[0]['id_product']) ?>" class="btn-pasar btn-pasar-outline w-100">Beri Ulasan</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Copy to clipboard
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            PasarAlert.success('Berhasil disalin: ' + text);
        });
    }

    // Countdown Timer Logic
    const timerElement = document.getElementById('countdown-timer');
    if (timerElement) {
        // Target is 24 hours from transaction date
        const transactionDate = new Date("<?= $transaction['tanggal_transaction'] ?>").getTime();
        const countDownDate = transactionDate + (24 * 60 * 60 * 1000); // +24 hours

        const timerBoxes = timerElement.querySelectorAll('.timer-box');

        const x = setInterval(function() {
            const now = new Date().getTime();
            const distance = countDownDate - now;

            if (distance < 0) {
                clearInterval(x);
                timerBoxes[0].innerHTML = "00";
                timerBoxes[1].innerHTML = "00";
                timerBoxes[2].innerHTML = "00";
                // Optionally add a styling to show expired status
                timerElement.style.color = "var(--text-muted)";
                return;
            }

            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            timerBoxes[0].innerHTML = hours.toString().padStart(2, '0');
            timerBoxes[1].innerHTML = minutes.toString().padStart(2, '0');
            timerBoxes[2].innerHTML = seconds.toString().padStart(2, '0');
        }, 1000);
    }

    // Print Receipt
    function printReceipt() {
        const content = document.getElementById('receipt-print').innerHTML;
        const win = window.open('', '_blank', 'width=400,height=600');
        win.document.write('<html><head><title>Struk Belanja - Pasar Digital</title>');
        win.document.write('<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">');
        win.document.write('<style>body{font-family:"Plus Jakarta Sans",sans-serif;padding:24px;font-size:14px;color:#333} .text-muted{color:#888}</style>');
        win.document.write('</head><body>');
        win.document.write(content);
        win.document.write('</body></html>');
        win.document.close();
        setTimeout(function(){ win.print(); }, 500);
    }
</script>
<?= $this->endSection() ?>
