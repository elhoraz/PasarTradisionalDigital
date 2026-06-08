<?= $this->extend('layout/seller') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <a href="<?= site_url('seller/products') ?>" class="btn btn-pd-ghost mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>
        <div class="card-pd">
            <div class="card-header-pd"><h6>Tambah Produk Baru</h6></div>
            <div class="card-body-pd">
                <form action="<?= site_url('seller/products/store') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-8 mb-3"><label class="form-label">Nama Produk <span class="text-danger">*</span></label><input type="text" name="nama_product" class="form-control" value="<?= old('nama_product') ?>" required></div>
                        <div class="col-md-4 mb-3"><label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select name="id_category" class="form-select" required><option value="">-- Pilih --</option>
                                <?php foreach($categories as $cat): ?><option value="<?= $cat['id_category'] ?>" <?= old('id_category')==$cat['id_category']?'selected':'' ?>><?= esc($cat['nama_category']) ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3"><label class="form-label">Harga (Rp) <span class="text-danger">*</span></label><input type="number" name="harga" class="form-control" value="<?= old('harga') ?>" min="0" step="100" required></div>
                        <div class="col-md-4 mb-3"><label class="form-label">Stok <span class="text-danger">*</span></label><input type="number" name="stok" class="form-control" value="<?= old('stok') ?>" min="0" required></div>
                        <div class="col-md-4 mb-3"><label class="form-label">Satuan <span class="text-danger">*</span></label>
                            <select name="satuan" class="form-select" required>
                                <?php foreach(['pcs'=>'Pcs','kg'=>'Kg','ikat'=>'Ikat','liter'=>'Liter','bungkus'=>'Bungkus','ekor'=>'Ekor'] as $v=>$l): ?>
                                <option value="<?= $v ?>" <?= old('satuan')==$v?'selected':'' ?>><?= $l ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 mb-3"><label class="form-label">Deskripsi</label><textarea name="deskripsi" class="form-control" rows="3"><?= old('deskripsi') ?></textarea></div>
                        <div class="col-12 mb-3"><label class="form-label">Gambar Produk</label><input type="file" name="gambar" class="form-control" accept="image/*"></div>
                    </div>
                    <div class="d-flex gap-2 mt-2"><button type="submit" class="btn btn-pd-primary"><i class="bi bi-save"></i> Simpan</button><a href="<?= site_url('seller/products') ?>" class="btn btn-pd-outline">Batal</a></div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
