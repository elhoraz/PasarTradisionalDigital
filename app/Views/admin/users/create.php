<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="<?= site_url('admin/users') ?>" class="btn btn-pd-ghost btn-icon"><i class="bi bi-arrow-left" style="font-size:1.25rem;"></i></a>
    <h5 style="font-weight:800;margin:0;">Tambah Pengguna Baru</h5>
</div>

<div class="card-pd" style="max-width: 600px;">
    <form action="<?= site_url('admin/users/store') ?>" method="post">
        <?= csrf_field() ?>
        
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control <?= session('errors.nama') ? 'is-invalid' : '' ?>" value="<?= old('nama') ?>" required>
            <?php if(session('errors.nama')): ?><div class="invalid-feedback"><?= session('errors.nama') ?></div><?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control <?= session('errors.email') ? 'is-invalid' : '' ?>" value="<?= old('email') ?>" required>
            <?php if(session('errors.email')): ?><div class="invalid-feedback"><?= session('errors.email') ?></div><?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control <?= session('errors.password') ? 'is-invalid' : '' ?>" required>
            <?php if(session('errors.password')): ?><div class="invalid-feedback"><?= session('errors.password') ?></div><?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Nomor HP</label>
            <input type="text" name="no_hp" class="form-control <?= session('errors.no_hp') ? 'is-invalid' : '' ?>" value="<?= old('no_hp') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="3"><?= old('alamat') ?></textarea>
        </div>

        <div class="mb-4">
            <label class="form-label">Role Pengguna</label>
            <select name="role" class="form-select <?= session('errors.role') ? 'is-invalid' : '' ?>" required>
                <option value="">Pilih Role...</option>
                <option value="admin" <?= old('role') === 'admin' ? 'selected' : '' ?>>Admin</option>
                <option value="pedagang" <?= old('role') === 'pedagang' ? 'selected' : '' ?>>Pedagang</option>
                <option value="pembeli" <?= old('role') === 'pembeli' ? 'selected' : '' ?>>Pembeli</option>
            </select>
            <?php if(session('errors.role')): ?><div class="invalid-feedback"><?= session('errors.role') ?></div><?php endif; ?>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="<?= site_url('admin/users') ?>" class="btn btn-pd-outline">Batal</a>
            <button type="submit" class="btn btn-pd-primary">Simpan Pengguna</button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
