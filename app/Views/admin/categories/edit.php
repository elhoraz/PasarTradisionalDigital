<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <a href="<?= site_url('admin/categories') ?>" class="btn btn-pd-ghost mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>
        <div class="card-pd">
            <div class="card-header-pd"><h6>Edit Kategori</h6></div>
            <div class="card-body-pd">
                <form action="<?= site_url('admin/categories/update/'.$category['id_category']) ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="nama_category" class="form-control" value="<?= old('nama_category', $category['nama_category']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"><?= old('deskripsi', $category['deskripsi']) ?></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Ikon Kategori</label>
                        <p style="font-size:0.82rem;color:var(--pd-text-muted);margin-bottom:0.75rem;">Pilih ikon yang sesuai dengan kategori:</p>
                        <div id="icon-picker" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(60px,1fr));gap:0.5rem;max-height:340px;overflow-y:auto;border:1px solid var(--pd-border);border-radius:12px;padding:1rem;">
                            <?php
                            $availableIcons = [
                                // === MAKANAN & PASAR ===
                                'bi-flower1'        => 'Sayuran',
                                'bi-apple'          => 'Buah',
                                'bi-egg-fried'      => 'Daging/Telur',
                                'bi-fire'           => 'Bumbu',
                                'bi-basket3-fill'   => 'Sembako',
                                'bi-cup-hot-fill'   => 'Minuman Panas',
                                'bi-cup-straw'      => 'Minuman Dingin',
                                'bi-cup-fill'       => 'Minuman',
                                'bi-cake2'          => 'Kue/Jajanan',
                                'bi-droplet'        => 'Minyak/Cair',
                                'bi-droplet-fill'   => 'Cairan',
                                'bi-flower2'        => 'Bunga',
                                'bi-flower3'        => 'Tanaman Hias',
                                'bi-tree-fill'      => 'Pohon',
                                'bi-tree'           => 'Tanaman',
                                'bi-snow'           => 'Produk Segar',
                                // === BARANG & ELEKTRONIK ===
                                'bi-bag-fill'       => 'Belanja',
                                'bi-bag-heart'      => 'Fashion',
                                'bi-basket3'        => 'Keranjang',
                                'bi-camera'         => 'Elektronik',
                                'bi-phone'          => 'Ponsel',
                                'bi-laptop'         => 'Laptop',
                                'bi-tools'          => 'Perkakas',
                                'bi-scissors'       => 'Kerajinan',
                                'bi-bucket'         => 'Ember',
                                // === HIBURAN & LAIN ===
                                'bi-controller'     => 'Mainan/Game',
                                'bi-joystick'       => 'Mainan',
                                'bi-bicycle'        => 'Olahraga',
                                'bi-stars'          => 'Premium',
                                'bi-palette'        => 'Seni',
                                'bi-music-note'     => 'Musik',
                                'bi-book'           => 'Buku',
                                'bi-heart-pulse'    => 'Kesehatan',
                                'bi-bandaid'        => 'Obat',
                                'bi-house-heart'    => 'Rumah Tangga',
                            ];
                            $currentIcon = old('gambar_ikon', $category['gambar_ikon'] ?? 'bi-tag');
                            foreach($availableIcons as $cls => $label):
                                $active = ($currentIcon === $cls) ? 'background:var(--pd-primary);color:#fff;border:none;' : 'background:var(--pd-bg);color:var(--pd-text-secondary);border:1px solid var(--pd-border);';
                            ?>
                            <div class="icon-pick-item" data-icon="<?= $cls ?>" 
                                 title="<?= $label ?>"
                                 onclick="selectIcon('<?= $cls ?>')"
                                 style="<?= $active ?>border-radius:10px;padding:0.6rem 0.4rem;text-align:center;cursor:pointer;transition:all 0.15s;">
                                <i class="bi <?= $cls ?>" style="font-size:1.4rem;display:block;"></i>
                                <small style="font-size:0.6rem;opacity:0.7;display:block;margin-top:2px;"><?= $label ?></small>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <input type="hidden" name="gambar_ikon" id="selected-icon" value="<?= old('gambar_ikon', $category['gambar_ikon'] ?? 'bi-tag') ?>">
                        <div class="mt-2" style="font-size:0.82rem;color:var(--pd-text-muted);">
                            Ikon dipilih: <strong id="selected-icon-label">
                                <i class="bi <?= esc($currentIcon) ?>" style="color:var(--pd-primary);"></i> 
                                <?= esc($currentIcon) ?>
                            </strong>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-pd-primary"><i class="bi bi-save"></i> Perbarui</button>
                        <a href="<?= site_url('admin/categories') ?>" class="btn btn-pd-outline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function selectIcon(cls) {
    document.getElementById('selected-icon').value = cls;
    document.getElementById('selected-icon-label').innerHTML = '<i class="bi ' + cls + '" style="color:var(--pd-primary);"></i> ' + cls;
    document.querySelectorAll('.icon-pick-item').forEach(function(el) {
        if (el.dataset.icon === cls) {
            el.style.background = 'var(--pd-primary)';
            el.style.color = '#fff';
            el.style.border = 'none';
        } else {
            el.style.background = 'var(--pd-bg)';
            el.style.color = 'var(--pd-text-secondary)';
            el.style.border = '1px solid var(--pd-border)';
        }
    });
}
</script>
<?= $this->endSection() ?>
