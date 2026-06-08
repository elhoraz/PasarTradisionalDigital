<?= $this->extend('layout/buyer') ?>

<?= $this->section('styles') ?>
<style>
    body { background-color: var(--bg-main); }
    
    .profile-container {
        max-width: 800px;
        margin: 3rem auto;
        padding: 0 1rem;
    }
    
    .profile-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 3rem;
        box-shadow: var(--shadow-sm);
    }
    
    .profile-header {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        margin-bottom: 2.5rem;
        padding-bottom: 2rem;
        border-bottom: 1px dashed var(--border);
    }
    
    .profile-avatar {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: 700;
        box-shadow: 0 8px 24px rgba(45, 106, 79, 0.2);
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="profile-container">
    <div class="profile-card">
        <div class="profile-header">
            <div class="profile-avatar">
                <?= substr(esc($user['nama']), 0, 1) ?>
            </div>
            <div>
                <h2 style="font-family:'Playfair Display', serif; font-size:1.75rem; margin-bottom:0.25rem;">Informasi Akun</h2>
                <p style="color:var(--text-muted); font-size:0.95rem;">Kelola data diri dan informasi kontak Anda.</p>
            </div>
        </div>

        <form action="<?= site_url('buyer/profile/update') ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="pasar-form-group">
                <input type="text" id="nama" name="nama" class="pasar-form-control" value="<?= esc($user['nama']) ?>" required placeholder=" ">
                <label for="nama" class="pasar-form-label">Nama Lengkap</label>
            </div>

            <div class="pasar-form-group">
                <input type="email" id="email" name="email" class="pasar-form-control" value="<?= esc($user['email']) ?>" required placeholder=" ">
                <label for="email" class="pasar-form-label">Email</label>
            </div>

            <div class="pasar-form-group">
                <input type="text" id="no_hp" name="no_hp" class="pasar-form-control" value="<?= esc($user['no_hp'] ?? '') ?>" required placeholder=" ">
                <label for="no_hp" class="pasar-form-label">Nomor WhatsApp</label>
            </div>

            <div class="pasar-form-group">
                <textarea id="alamat" name="alamat" class="pasar-form-control" rows="3" required placeholder=" "><?= esc($user['alamat'] ?? '') ?></textarea>
                <label for="alamat" class="pasar-form-label">Alamat Lengkap</label>
            </div>

            <div class="pasar-form-group">
                <input type="password" id="password" name="password" class="pasar-form-control" placeholder=" ">
                <label for="password" class="pasar-form-label">Password Baru (Kosongkan jika tidak ingin diubah)</label>
                <i class="bi bi-eye pasar-input-icon toggle-password" data-target="password"></i>
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <a href="<?= site_url('buyer/dashboard') ?>" class="btn-pasar btn-pasar-outline" style="flex:1;">Kembali</a>
                <button type="submit" class="btn-pasar btn-pasar-primary" style="flex:1;">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
