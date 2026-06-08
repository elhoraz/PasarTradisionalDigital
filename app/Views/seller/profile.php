<?= $this->extend('layouts/seller') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8">
        <div class="pasar-card">
            <div class="pasar-card__header">
                <h4 class="m-0"><i class="bi bi-gear"></i> Pengaturan Profil Toko</h4>
            </div>
            <div class="pasar-card__body">
                <form action="<?= site_url('seller/profile/update') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="pasar-form-group">
                                <input type="text" name="nama_toko" id="nama_toko" class="pasar-form-control" value="<?= esc($seller['nama_toko']) ?>" required placeholder=" ">
                                <label for="nama_toko" class="pasar-form-label">Nama Toko</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="pasar-form-group">
                                <input type="text" name="alamat_toko" id="alamat_toko" class="pasar-form-control" value="<?= esc($seller['alamat_toko']) ?>" placeholder=" ">
                                <label for="alamat_toko" class="pasar-form-label">Lokasi/Alamat Toko</label>
                            </div>
                        </div>
                    </div>

                    <h5 class="mb-3" style="font-family:'Plus Jakarta Sans',sans-serif; color:var(--primary);"><i class="bi bi-bank"></i> Informasi Pembayaran</h5>
                    <p class="text-muted small mb-4">Informasi ini akan ditampilkan kepada pembeli saat mereka memilih metode pembayaran Transfer Bank atau QRIS.</p>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="pasar-form-group">
                                <input type="text" name="nama_bank" id="nama_bank" class="pasar-form-control" value="<?= esc($seller['nama_bank']) ?>" placeholder=" ">
                                <label for="nama_bank" class="pasar-form-label">Nama Bank (Misal: BCA, Mandiri)</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="pasar-form-group">
                                <input type="text" name="nomor_rekening" id="nomor_rekening" class="pasar-form-control" value="<?= esc($seller['nomor_rekening']) ?>" placeholder=" ">
                                <label for="nomor_rekening" class="pasar-form-label">Nomor Rekening</label>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label d-block mb-2" style="font-size:0.9rem; font-weight:600; color:var(--text-secondary);">Upload QRIS (Gopay/OVO/Dana/ShopeePay)</label>
                            <?php if ($seller['qris_image']): ?>
                                <div class="mb-2">
                                    <img src="<?= base_url('uploads/qris/' . $seller['qris_image']) ?>" alt="QRIS" style="max-width:150px; border-radius:8px; border:1px solid var(--border);">
                                </div>
                            <?php endif; ?>
                            <input type="file" name="qris_image" class="pasar-form-control" accept="image/*">
                            <div class="small text-muted mt-1">Format: JPG/PNG. Maks 2MB.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label d-block mb-2" style="font-size:0.9rem; font-weight:600; color:var(--text-secondary);">Foto Toko</label>
                            <?php if ($seller['foto_toko']): ?>
                                <div class="mb-2">
                                    <img src="<?= base_url('uploads/toko/' . $seller['foto_toko']) ?>" alt="Foto Toko" style="max-width:150px; border-radius:8px; border:1px solid var(--border);">
                                </div>
                            <?php endif; ?>
                            <input type="file" name="foto_toko" class="pasar-form-control" accept="image/*">
                            <div class="small text-muted mt-1">Foto ini akan muncul di profil toko publik.</div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn-pasar btn-pasar-primary" style="padding: 0.75rem 2rem;">
                            <i class="bi bi-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="pasar-card">
            <div class="pasar-card__header">
                <h4 class="m-0"><i class="bi bi-info-circle"></i> Info Akun</h4>
            </div>
            <div class="pasar-card__body">
                <div class="mb-3">
                    <label class="text-muted small d-block">Nama Pemilik</label>
                    <div style="font-weight:600;"><?= esc($seller['nama']) ?></div>
                </div>
                <div class="mb-3">
                    <label class="text-muted small d-block">Email</label>
                    <div style="font-weight:600;"><?= esc($seller['email']) ?></div>
                </div>
                <div class="mb-3">
                    <label class="text-muted small d-block">Nomor HP</label>
                    <div style="font-weight:600;"><?= esc($seller['no_hp']) ?></div>
                </div>
                <div class="mb-3">
                    <label class="text-muted small d-block">Status Verifikasi</label>
                    <?php if (($seller['status_verifikasi'] ?? '') === 'terverifikasi'): ?>
                        <span class="badge" style="background:var(--primary); color:white;">Terverifikasi</span>
                    <?php else: ?>
                        <span class="badge" style="background:var(--warning); color:black;">Menunggu Verifikasi</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
