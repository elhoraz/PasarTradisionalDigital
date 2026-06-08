<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 style="font-weight:800;margin:0;">Semua Pengguna</h5>
    <a href="<?= site_url('admin/users/create') ?>" class="btn btn-pd-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Pengguna</a>
</div>

<div class="card-pd">
<?php if (!empty($users)) : ?>
<div class="table-responsive">
    <table class="table-pd">
        <thead>
            <tr>
                <th style="padding-left:1.25rem;">#</th>
                <th>Nama</th>
                <th>Email</th>
                <th>No. HP</th>
                <th>Role</th>
                <th>Terdaftar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $i=>$user) : ?>
            <?php $rc=['admin'=>['badge-dibatalkan','Admin'],'pedagang'=>['badge-aktif','Pedagang'],'pembeli'=>['badge-dikirim','Pembeli']]; $r=$rc[$user['role']]??['badge-menunggu',$user['role']]; ?>
            <tr>
                <td style="padding-left:1.25rem;"><?= $i+1 ?></td>
                <td class="fw-semibold"><?= esc($user['nama']) ?></td>
                <td style="color:var(--pd-text-muted);"><?= esc($user['email']) ?></td>
                <td><?= esc($user['no_hp']??'-') ?></td>
                <td><span class="badge-status <?= $r[0] ?>"><?= $r[1] ?></span></td>
                <td style="color:var(--pd-text-muted);font-size:.85rem;"><?= $user['tanggal_daftar'] ? date('d M Y',strtotime($user['tanggal_daftar'])) : '-' ?></td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="<?= site_url('admin/users/edit/'.$user['id_user']) ?>" class="btn btn-pd-ghost btn-sm btn-icon" title="Edit"><i class="bi bi-pencil-square" style="color:var(--pd-primary);"></i></a>
                        <form action="<?= site_url('admin/users/delete/'.$user['id_user']) ?>" method="post" style="display:inline-block;">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-pd-ghost btn-sm btn-icon" onclick="return confirm('Yakin ingin menghapus pengguna ini?')" title="Hapus"><i class="bi bi-trash" style="color:var(--pd-danger);"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php else : ?>
<div class="empty-state"><i class="bi bi-people empty-icon"></i><h5>Belum Ada Pengguna</h5></div>
<?php endif; ?>
</div>
<?= $this->endSection() ?>
