<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<?php $sm=['pending'=>['badge-pending','Pending'],'terverifikasi'=>['badge-terverifikasi','Terverifikasi'],'ditolak'=>['badge-ditolak','Ditolak']]; $st=$sm[$seller['status_verifikasi']]??['badge-pending',$seller['status_verifikasi']]; ?>
<a href="<?= site_url('admin/sellers') ?>" class="btn btn-pd-ghost mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-pd">
            <div class="card-header-pd"><h6>Informasi Pedagang</h6></div>
            <div class="card-body-pd">
                <div class="row">
                    <div class="col-md-6">
                        <table class="w-100" style="font-size:.875rem;">
                            <tr><td class="py-1" style="color:var(--pd-text-muted);width:40%;">Nama</td><td class="py-1 fw-semibold"><?= esc($seller['nama']) ?></td></tr>
                            <tr><td class="py-1" style="color:var(--pd-text-muted);">Email</td><td class="py-1"><?= esc($seller['email']) ?></td></tr>
                            <tr><td class="py-1" style="color:var(--pd-text-muted);">No. HP</td><td class="py-1"><?= esc($seller['no_hp']??'-') ?></td></tr>
                            <tr><td class="py-1" style="color:var(--pd-text-muted);">Nama Toko</td><td class="py-1 fw-semibold"><?= esc($seller['nama_toko']) ?></td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="w-100" style="font-size:.875rem;">
                            <tr><td class="py-1" style="color:var(--pd-text-muted);width:40%;">Alamat Toko</td><td class="py-1"><?= esc($seller['alamat_toko']??'-') ?></td></tr>
                            <tr><td class="py-1" style="color:var(--pd-text-muted);">Nomor KTP</td><td class="py-1"><?= esc($seller['nomor_ktp']??'-') ?></td></tr>
                            <tr><td class="py-1" style="color:var(--pd-text-muted);">Status</td><td class="py-1"><span class="badge-status <?= $st[0] ?>"><?= $st[1] ?></span></td></tr>
                        </table>
                    </div>
                </div>
                <?php if ($seller['foto_toko']) : ?>
                    <hr><label style="color:var(--pd-text-muted);font-size:.8rem;">Foto Toko</label>
                    <img src="<?= site_url('uploads/toko/'.$seller['foto_toko']) ?>" alt="Foto Toko" class="img-fluid rounded mt-2" style="max-height:300px;">
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-pd">
            <div class="card-header-pd"><h6>Aksi Verifikasi</h6></div>
            <div class="card-body-pd">
                <?php if ($seller['status_verifikasi']==='pending'): ?>
                    <p style="color:var(--pd-text-muted);font-size:.85rem;">Pedagang ini menunggu verifikasi.</p>
                    <form action="<?= site_url('admin/sellers/verify/'.$seller['id_seller']) ?>" method="post" class="mb-2"><?= csrf_field() ?><button type="submit" class="btn btn-pd-primary w-100"><i class="bi bi-check-circle"></i> Verifikasi</button></form>
                    <form action="<?= site_url('admin/sellers/reject/'.$seller['id_seller']) ?>" method="post"><?= csrf_field() ?><button type="submit" class="btn btn-pd-danger w-100" onclick="return confirm('Tolak pedagang ini?')"><i class="bi bi-x-circle"></i> Tolak</button></form>
                <?php elseif ($seller['status_verifikasi']==='terverifikasi'): ?>
                    <div class="text-center py-3"><i class="bi bi-check-circle-fill" style="font-size:3rem;color:var(--pd-primary);display:block;margin-bottom:.5rem;"></i><p class="fw-bold mb-0" style="color:var(--pd-primary);">Terverifikasi</p></div>
                <?php else: ?>
                    <div class="text-center py-3"><i class="bi bi-x-circle-fill" style="font-size:3rem;color:var(--pd-danger);display:block;margin-bottom:.5rem;"></i><p class="fw-bold mb-0" style="color:var(--pd-danger);">Ditolak</p></div>
                    <form action="<?= site_url('admin/sellers/verify/'.$seller['id_seller']) ?>" method="post" class="mt-3"><?= csrf_field() ?><button type="submit" class="btn btn-pd-primary w-100"><i class="bi bi-check-circle"></i> Verifikasi Ulang</button></form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
