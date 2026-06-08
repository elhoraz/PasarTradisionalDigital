<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h5 style="font-weight:800;margin:0;">Kelola Kategori</h5>
    <a href="<?= site_url('admin/categories/create') ?>" class="btn btn-pd-primary"><i class="bi bi-plus-lg"></i> Tambah Kategori</a>
</div>
<div class="card-pd">
<?php if (!empty($categories)) : ?>
<div class="table-responsive">
    <table class="table-pd">
        <thead><tr><th style="padding-left:1.25rem;">Ikon</th><th>Nama Kategori</th><th>Deskripsi</th><th>Jumlah Produk</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($categories as $cat) : ?>
            <tr>
                <td style="padding-left:1.25rem;">
                    <?php 
                    $icon = $cat['gambar_ikon'] ?? '';
                    if($icon && str_starts_with($icon, 'bi-')): ?>
                        <div style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,rgba(45,106,79,0.12),rgba(45,106,79,0.06));display:flex;align-items:center;justify-content:center;">
                            <i class="bi <?= esc($icon) ?>" style="font-size:1.4rem;color:var(--pd-primary);"></i>
                        </div>
                    <?php elseif($icon && !str_starts_with($icon, 'bi-')): ?>
                        <img src="<?= site_url('uploads/categories/'.$icon) ?>" class="rounded" style="width:44px;height:44px;object-fit:cover;">
                    <?php else: ?>
                        <div style="width:44px;height:44px;border-radius:12px;background:var(--pd-bg);border:1px dashed var(--pd-border);display:flex;align-items:center;justify-content:center;color:var(--pd-text-muted);">
                            <i class="bi bi-image" style="font-size:1.2rem;"></i>
                        </div>
                    <?php endif; ?>
                </td>
                <td class="fw-semibold"><?= esc($cat['nama_category']) ?></td>
                <td style="color:var(--pd-text-muted);font-size:.85rem;"><?= esc(substr($cat['deskripsi']??'-',0,60)) ?></td>
                <td><span class="badge-status badge-aktif"><?= $cat['jumlah_produk']??0 ?> produk</span></td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="<?= site_url('admin/categories/edit/'.$cat['id_category']) ?>" class="btn btn-pd-ghost btn-icon btn-sm"><i class="bi bi-pencil"></i></a>
                        <form action="<?= site_url('admin/categories/delete/'.$cat['id_category']) ?>" method="post" onsubmit="return confirm('Hapus kategori ini?')"><?= csrf_field() ?><button type="submit" class="btn btn-pd-ghost btn-icon btn-sm" style="color:var(--pd-danger);"><i class="bi bi-trash3"></i></button></form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php else : ?>
<div class="empty-state"><i class="bi bi-tags empty-icon"></i><h5>Belum Ada Kategori</h5><p>Tambahkan kategori produk pertama.</p><a href="<?= site_url('admin/categories/create') ?>" class="btn btn-pd-primary"><i class="bi bi-plus-lg"></i> Tambah</a></div>
<?php endif; ?>
</div>
<?= $this->endSection() ?>
