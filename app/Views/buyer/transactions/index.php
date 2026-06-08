<?= $this->extend('layout/buyer') ?>

<?= $this->section('styles') ?>
<style>
    body { background-color: var(--bg-main); }
    
    .transaction-list-container {
        max-width: 800px;
        margin: 2rem auto;
        padding: 0 1rem;
    }
    
    .transaction-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 1.5rem;
        margin-bottom: 1.25rem;
        transition: all 0.2s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    }
    
    .transaction-card:hover {
        border-color: rgba(45, 106, 79, 0.3);
        box-shadow: 0 8px 25px rgba(45, 106, 79, 0.08);
        transform: translateY(-2px);
    }
    
    .trx-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--border);
    }
    
    .trx-id {
        font-weight: 700;
        font-size: 1.1rem;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .trx-date {
        font-size: 0.85rem;
        color: var(--text-muted);
    }
    
    .trx-body {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
    }
    
    .trx-info {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }
    
    .trx-label {
        font-size: 0.85rem;
        color: var(--text-secondary);
    }
    
    .trx-price {
        font-weight: 800;
        font-size: 1.25rem;
        color: var(--primary);
    }
    
    .empty-cart {
        text-align: center;
        padding: 5rem 2rem;
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
    }
    
    .empty-cart i {
        font-size: 5rem;
        color: var(--border);
        margin-bottom: 1.5rem;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="transaction-list-container">
    <div style="margin-bottom: 2rem; display:flex; align-items:center; gap:0.75rem;">
        <div style="width:40px; height:40px; background:rgba(45, 106, 79, 0.1); color:var(--primary); border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.25rem;">
            <i class="bi bi-receipt-cutoff"></i>
        </div>
        <div>
            <h2 style="font-family:'Plus Jakarta Sans', sans-serif; font-weight:800; margin:0; font-size:1.5rem; color:var(--text-primary);">Riwayat Transaksi</h2>
            <p style="margin:0; font-size:0.9rem; color:var(--text-muted);">Pantau status dan riwayat belanjaan Anda di sini</p>
        </div>
    </div>

    <?php if (!empty($transactions)) : ?>
        <?php foreach ($transactions as $trx) : ?>
            <?php
                $statusMap = [
                    'menunggu_pembayaran' => ['warning', 'Menunggu Pembayaran'],
                    'diproses'            => ['info', 'Diproses'],
                    'dikirim'             => ['primary', 'Sedang Dikirim'],
                    'selesai'             => ['success', 'Selesai'],
                    'dibatalkan'          => ['danger', 'Dibatalkan']
                ];
                $s = $statusMap[$trx['status']] ?? ['secondary', $trx['status']];
            ?>
            <div class="transaction-card">
                <div class="trx-header">
                    <div>
                        <div class="trx-id"><i class="bi bi-bag-check"></i> Belanja - #<?= $trx['id_transaction'] ?></div>
                        <div class="trx-date"><?= date('d F Y, H:i', strtotime($trx['tanggal_transaction'])) ?> WIB</div>
                    </div>
                    <span class="badge bg-<?= $s[0] ?> bg-opacity-10 text-<?= $s[0] ?>" style="padding: 0.5rem 0.85rem; border-radius: 8px; font-weight: 600; border: 1px solid rgba(var(--bs-<?= $s[0] ?>-rgb), 0.2);">
                        <?= $s[1] ?>
                    </span>
                </div>
                <div class="trx-body">
                    <div class="trx-info">
                        <span class="trx-label">Total Belanja</span>
                        <span class="trx-price">Rp <?= number_format($trx['total_harga'], 0, ',', '.') ?></span>
                        <span style="font-size: 0.85rem; color: var(--text-muted); margin-top: 0.25rem;">
                            <i class="bi bi-credit-card me-1"></i> <?= esc($trx['nama_method']) ?>
                        </span>
                    </div>
                    <div>
                        <a href="<?= site_url('buyer/transactions/detail/'.$trx['id_transaction']) ?>" class="btn-pasar <?= $trx['status'] === 'menunggu_pembayaran' ? 'btn-pasar-primary' : 'btn-pasar-outline' ?>" style="padding: 0.5rem 1.25rem; border-radius: 10px;">
                            <?= $trx['status'] === 'menunggu_pembayaran' ? 'Bayar Sekarang' : 'Lihat Detail' ?>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else : ?>
        <div class="empty-cart">
            <i class="bi bi-receipt"></i>
            <h3 style="font-family:'Plus Jakarta Sans',sans-serif; font-weight:700; color:var(--text-primary); margin-bottom:0.5rem;">Belum Ada Transaksi</h3>
            <p style="color:var(--text-muted); margin-bottom:2rem;">Anda belum pernah melakukan pembelian. Yuk, mulai eksplorasi produk di Pasar Digital!</p>
            <a href="<?= site_url('buyer/products') ?>" class="btn-pasar btn-pasar-primary" style="padding:0.75rem 2rem; font-size:1.1rem; border-radius:12px;">
                <i class="bi bi-bag me-2"></i> Mulai Belanja
            </a>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
