<?= $this->extend('layout/buyer') ?>

<?= $this->section('styles') ?>
<style>
    body { background-color: var(--bg-main); }
    
    .dashboard-container {
        max-width: 1200px;
        margin: 3rem auto;
        padding: 0 1rem;
    }
    
    .welcome-card {
        background: var(--primary-dark);
        border-radius: var(--radius-lg);
        padding: 4rem;
        color: white;
        margin-bottom: 3rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        overflow: hidden;
    }
    
    .welcome-card::after {
        content: '';
        position: absolute;
        top: -20%; right: -10%; width: 300px; height: 300px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }
    
    .user-info h1 { color: white; font-size: 2.5rem; margin-bottom: 0.5rem; }
    .user-info p { opacity: 0.8; font-size: 1.1rem; }
    
    .profile-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 2.5rem;
    }
    
    .order-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem;
        border-bottom: 1px solid var(--border);
        transition: var(--transition);
    }
    .order-item:last-child { border-bottom: none; }
    .order-item:hover { background: rgba(45,106,79,0.02); }
    
    .order-id { font-weight: 700; color: var(--primary); margin-bottom: 0.25rem; }
    .order-date { font-size: 0.85rem; color: var(--text-muted); }
    
    @media (max-width: 992px) {
        .profile-grid { grid-template-columns: 1fr; }
        .welcome-card { padding: 3rem; flex-direction: column; text-align: center; gap: 2rem; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="dashboard-container">
    <!-- Welcome Header -->
    <div class="welcome-card">
        <div class="user-info">
            <span style="text-transform:uppercase; letter-spacing:2px; font-size:0.8rem; font-weight:700; opacity:0.7;">Dashboard Pembeli</span>
            <h1>Halo, <?= esc(session()->get('nama')) ?>!</h1>
            <p>Senang melihat Anda kembali. Ada yang ingin Anda masak hari ini?</p>
        </div>
        <div style="display:flex; gap:1rem;">
            <a href="<?= site_url('buyer/products') ?>" class="btn-pasar btn-pasar-accent" style="padding: 1rem 2rem;">Mulai Belanja</a>
        </div>
    </div>

    <div class="profile-grid">
        <!-- Main Column: Recent Activity -->
        <div>
            <div class="pasar-card">
                <div style="padding:1.5rem 2rem; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center;">
                    <h4 style="margin:0; font-family:'Plus Jakarta Sans',sans-serif; font-weight:700;">Pesanan Terbaru</h4>
                    <a href="<?= site_url('buyer/transactions') ?>" style="font-size:0.9rem; font-weight:600;">Lihat Semua Pesanan</a>
                </div>
                
                <?php if (!empty($transactions)): ?>
                    <div class="orders-list">
                        <?php foreach (array_slice($transactions, 0, 5) as $trx): ?>
                            <div class="order-item">
                                <div>
                                    <div class="order-id">#TRX-<?= $trx['id_transaction'] ?></div>
                                    <div class="order-date"><?= date('d M Y, H:i', strtotime($trx['tanggal_transaction'])) ?></div>
                                </div>
                                <div style="text-align:center;">
                                    <div style="font-weight:700; font-size:1.1rem;">Rp <?= number_format($trx['total_harga'], 0, ',', '.') ?></div>
                                    <div style="font-size:0.8rem; color:var(--text-muted);"><?= esc($trx['nama_method']) ?></div>
                                </div>
                                <div style="text-align:right;">
                                    <?php 
                                        $sm=['menunggu_pembayaran'=>'warning','diproses'=>'info','dikirim'=>'primary','selesai'=>'success','dibatalkan'=>'danger'];
                                        $st = $sm[$trx['status']] ?? 'info';
                                    ?>
                                    <span class="pasar-badge pasar-badge--<?= $st ?>"><?= str_replace('_', ' ', $trx['status']) ?></span>
                                    <a href="<?= site_url('buyer/transactions/detail/'.$trx['id_transaction']) ?>" style="display:block; font-size:0.85rem; margin-top:0.5rem; font-weight:600;">Detail Pesanan <i class="bi bi-chevron-right"></i></a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div style="padding:5rem; text-align:center;">
                        <div style="font-size:3rem; opacity:0.1; margin-bottom:1.5rem;"><i class="bi bi-cart-x"></i></div>
                        <p class="text-secondary">Anda belum memiliki riwayat pesanan.</p>
                        <a href="<?= site_url('buyer/products') ?>" class="btn-pasar btn-pasar-primary mt-3">Cari Produk Segar</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
