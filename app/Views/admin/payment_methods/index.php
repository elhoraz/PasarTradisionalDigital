<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h5 style="font-weight:800;margin:0;">Metode Pembayaran</h5>
    <a href="<?= site_url('admin/payment-methods/create') ?>" class="btn btn-pd-primary"><i class="bi bi-plus-lg"></i> Tambah</a>
</div>
<div class="card-pd">
<?php if (!empty($methods)) : ?>
<div class="table-responsive">
    <table class="table-pd">
        <thead><tr><th style="padding-left:1.25rem;">#</th><th>Nama Metode</th><th>Keterangan</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($methods as $i=>$m) : ?>
            <tr>
                <td style="padding-left:1.25rem;"><?= $i+1 ?></td>
                <td class="fw-semibold"><?= esc($m['nama_method']) ?></td>
                <td style="color:var(--pd-text-muted);font-size:.85rem;"><?= esc($m['keterangan']??'-') ?></td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="<?= site_url('admin/payment-methods/edit/'.$m['id_method']) ?>" class="btn btn-pd-ghost btn-icon btn-sm"><i class="bi bi-pencil"></i></a>
                        <form action="<?= site_url('admin/payment-methods/delete/'.$m['id_method']) ?>" method="post" onsubmit="return confirm('Hapus metode ini?')"><?= csrf_field() ?><button type="submit" class="btn btn-pd-ghost btn-icon btn-sm" style="color:var(--pd-danger);"><i class="bi bi-trash3"></i></button></form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php else : ?>
<div class="empty-state"><i class="bi bi-credit-card empty-icon"></i><h5>Belum Ada Metode</h5><p>Tambahkan metode pembayaran.</p></div>
<?php endif; ?>
</div>
<?= $this->endSection() ?>
