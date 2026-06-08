<?= $this->extend('layout/seller') ?>

<?= $this->section('content') ?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:3rem;">
    <div>
        <h2 style="font-size:2rem; margin-bottom:0.5rem;">Produk Toko</h2>
        <p class="text-secondary">Kelola daftar produk dan stok jualan Anda.</p>
    </div>
    <a href="<?= site_url('seller/products/create') ?>" class="btn-pasar btn-pasar-primary" style="padding: 1rem 2rem;">
        <i class="bi bi-plus-lg"></i> Tambah Produk Baru
    </a>
</div>

<div class="pasar-card">
    <?php if (!empty($products)) : ?>
        <div style="overflow-x:auto;">
            <table class="pasar-table">
                <thead>
                    <tr>
                        <th style="width: 40%;">Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p) : ?>
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:1.25rem;">
                                    <?php if($p['gambar']): ?>
                                        <img src="<?= base_url('uploads/products/'.$p['gambar']) ?>" style="width:60px; height:60px; border-radius:12px; object-fit:cover; border:1px solid var(--border);">
                                    <?php else: ?>
                                        <div style="width:60px; height:60px; border-radius:12px; background:var(--bg-main); display:flex; align-items:center; justify-content:center; color:var(--text-muted); border:1px solid var(--border);">
                                            <i class="bi bi-image" style="font-size:1.5rem;"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <div style="font-weight:700; color:var(--text-primary); font-size:1rem;"><?= esc($p['nama_product']) ?></div>
                                        <div style="font-size:0.8rem; color:var(--text-muted);">ID: #PROD-<?= $p['id_product'] ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="pasar-badge" style="background:rgba(45,106,79,0.05); color:var(--primary);"><?= esc($p['nama_category']) ?></span>
                            </td>
                            <td style="font-weight:700; color:var(--primary);">
                                Rp <?= number_format($p['harga'], 0, ',', '.') ?>
                            </td>
                            <td>
                                <div style="font-weight:600;"><?= $p['stok'] ?> <?= esc($p['satuan']) ?></div>
                                <?php if($p['stok'] <= 5): ?>
                                    <div style="font-size:0.7rem; color:var(--danger); font-weight:700; text-transform:uppercase;">Stok Menipis</div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="pasar-badge pasar-badge--<?= $p['status'] === 'aktif' ? 'success' : 'danger' ?>">
                                    <?= ucfirst($p['status']) ?>
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <div style="display:flex; gap:0.5rem; justify-content:flex-end;">
                                    <a href="<?= site_url('seller/products/edit/'.$p['id_product']) ?>" class="btn-pasar btn-pasar-outline" style="padding:0.5rem; width:38px; height:38px; border-radius:10px; border-color:var(--border); color:var(--text-secondary);">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?= site_url('seller/products/delete/'.$p['id_product']) ?>" method="post" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn-pasar btn-pasar-outline" style="padding:0.5rem; width:38px; height:38px; border-radius:10px; border-color:var(--border); color:var(--danger);">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else : ?>
        <div style="padding:5rem; text-align:center;">
            <div style="font-size:4rem; opacity:0.1; margin-bottom:1.5rem;"><i class="bi bi-box-seam"></i></div>
            <h3 style="margin-bottom:0.5rem;">Belum Ada Produk</h3>
            <p class="text-secondary mb-4">Anda belum menambahkan produk untuk dijual. Mulai tambahkan produk pertama Anda sekarang!</p>
            <a href="<?= site_url('seller/products/create') ?>" class="btn-pasar btn-pasar-primary" style="padding: 1rem 2.5rem;">
                <i class="bi bi-plus-lg"></i> Tambah Produk Pertama
            </a>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
