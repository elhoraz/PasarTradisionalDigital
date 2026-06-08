<?= $this->extend('layout/seller') ?>
<?= $this->section('content') ?>
<h5 style="font-weight:800;margin-bottom:1.5rem;">Ulasan Produk Saya</h5>
<?php if (!empty($reviews)) : ?>
    <?php foreach ($reviews as $productName => $productReviews) : ?>
        <div class="card-pd mb-3">
            <div class="card-header-pd"><h6><i class="bi bi-box-seam me-2"></i><?= esc($productName) ?></h6></div>
            <div class="card-body-pd">
                <?php foreach ($productReviews as $r) : ?>
                    <div class="d-flex justify-content-between pb-3 mb-3" style="border-bottom:1px solid var(--pd-border);">
                        <div>
                            <span class="fw-semibold"><?= esc($r['nama_pembeli']) ?></span>
                            <div class="star-rating"><?php for($i=1;$i<=5;$i++): ?><i class="bi bi-star<?= $i<=$r['rating']?'-fill star-fill':' star-empty' ?>" style="font-size:.75rem;"></i><?php endfor; ?></div>
                            <?php if($r['komentar']): ?><p class="mb-0 mt-1" style="color:var(--pd-text-muted);font-size:.85rem;"><?= esc($r['komentar']) ?></p><?php endif; ?>
                        </div>
                        <small style="color:var(--pd-text-muted);"><?= date('d M Y',strtotime($r['tanggal_ulasan'])) ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php else : ?>
    <div class="card-pd"><div class="empty-state"><i class="bi bi-chat-square-text empty-icon"></i><h5>Belum Ada Ulasan</h5><p>Ulasan dari pembeli akan tampil di sini.</p></div></div>
<?php endif; ?>
<?= $this->endSection() ?>
