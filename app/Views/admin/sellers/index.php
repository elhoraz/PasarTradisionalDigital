<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<h5 style="font-weight:800;margin-bottom:1.5rem;">Verifikasi Pedagang</h5>
<div class="card-pd">
<?php if (!empty($sellers)) : ?>
<div class="table-responsive">
    <table class="table-pd">
        <thead><tr><th style="padding-left:1.25rem;">#</th><th>Nama</th><th>Toko</th><th>Email</th><th>No. HP</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($sellers as $i=>$seller) : ?>
            <?php $sm=['pending'=>['badge-pending','Pending'],'terverifikasi'=>['badge-terverifikasi','Terverifikasi'],'ditolak'=>['badge-ditolak','Ditolak']]; $st=$sm[$seller['status_verifikasi']]??['badge-pending',$seller['status_verifikasi']]; ?>
            <tr>
                <td style="padding-left:1.25rem;"><?= $i+1 ?></td>
                <td class="fw-semibold"><?= esc($seller['nama']) ?></td>
                <td><?= esc($seller['nama_toko']) ?></td>
                <td style="color:var(--pd-text-muted);font-size:.85rem;"><?= esc($seller['email']) ?></td>
                <td><?= esc($seller['no_hp']??'-') ?></td>
                <td><span class="badge-status <?= $st[0] ?>"><?= $st[1] ?></span></td>
                <td><a href="<?= site_url('admin/sellers/detail/'.$seller['id_seller']) ?>" class="btn btn-pd-ghost btn-sm"><i class="bi bi-eye"></i> Detail</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php else : ?>
<div class="empty-state"><i class="bi bi-person-check empty-icon"></i><h5>Tidak Ada Pedagang</h5><p>Belum ada pedagang yang terdaftar.</p></div>
<?php endif; ?>
</div>
<?= $this->endSection() ?>
