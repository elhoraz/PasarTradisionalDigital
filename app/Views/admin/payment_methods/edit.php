<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <a href="<?= site_url('admin/payment-methods') ?>" class="btn btn-pd-ghost mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>
        <div class="card-pd">
            <div class="card-header-pd"><h6>Edit Metode Pembayaran</h6></div>
            <div class="card-body-pd">
                <form action="<?= site_url('admin/payment-methods/update/'.$method['id_method']) ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3"><label class="form-label">Nama Metode <span class="text-danger">*</span></label><input type="text" name="nama_method" class="form-control" value="<?= old('nama_method',$method['nama_method']) ?>" required></div>
                    <div class="mb-3"><label class="form-label">Keterangan</label><textarea name="keterangan" class="form-control" rows="3"><?= old('keterangan',$method['keterangan']) ?></textarea></div>
                    <div class="d-flex gap-2"><button type="submit" class="btn btn-pd-primary"><i class="bi bi-save"></i> Perbarui</button><a href="<?= site_url('admin/payment-methods') ?>" class="btn btn-pd-outline">Batal</a></div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
