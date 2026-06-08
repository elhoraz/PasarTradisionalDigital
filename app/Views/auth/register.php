<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Pasar Digital</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= base_url('css/pasar.css') ?>">
    <style>
        body {
            margin: 0;
            padding: 0;
            display: flex;
            min-height: 100vh;
            background-color: var(--bg-card);
        }
        
        /* Left Panel */
        .reg-left {
            width: 45%;
            background: linear-gradient(145deg, var(--primary-dark) 0%, var(--primary) 100%);
            color: white;
            padding: 4rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        .reg-left::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)' opacity='0.05'/%3E%3C/svg%3E");
            z-index: 1;
        }
        .reg-left-content { position: relative; z-index: 2; }
        
        .reg-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--accent);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .testimonial {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: var(--radius-md);
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin-top: 4rem;
        }
        
        /* Right Panel */
        .reg-right {
            width: 55%;
            padding: 4rem;
            overflow-y: auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .reg-form-wrapper {
            width: 100%;
            max-width: 500px;
        }
        
        .reg-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }
        
        /* Role Toggle Pills */
        .role-toggle {
            display: flex;
            background: var(--bg-main);
            padding: 0.5rem;
            border-radius: var(--radius-pill);
            margin-bottom: 2.5rem;
            border: 1px solid var(--border);
        }
        .role-pill {
            flex: 1;
            padding: 0.75rem;
            text-align: center;
            border-radius: var(--radius-pill);
            cursor: pointer;
            font-weight: 600;
            color: var(--text-secondary);
            transition: var(--transition);
        }
        .role-pill.active {
            background: white;
            color: var(--primary);
            box-shadow: var(--shadow-sm);
        }
        
        /* Seller Fields Reveal */
        .seller-fields {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.5s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.5s ease;
            opacity: 0;
        }
        .seller-fields.show {
            max-height: 500px;
            opacity: 1;
            margin-bottom: 1.5rem;
        }
        
        @media (max-width: 992px) {
            .reg-left { display: none; }
            .reg-right { width: 100%; padding: 2rem; }
        }
    </style>
</head>
<body>

    <!-- Left Panel -->
    <div class="reg-left">
        <div class="reg-left-content">
            <a href="<?= site_url('/') ?>" class="reg-brand"><i class="bi bi-shop"></i> Pasar Digital</a>
            
            <div style="margin-top: 6rem;">
                <h1 style="font-family:'Playfair Display',serif; font-size:3.5rem; line-height:1.1; margin-bottom:1.5rem;">Bergabung Bersama Kami</h1>
                <p style="font-size:1.2rem; color:rgba(255,255,255,0.9); max-width:400px; line-height:1.6;">Akses ribuan produk segar dari pasar tradisional langsung ke dapur Anda. Atau mulai kembangkan bisnis toko Anda secara digital.</p>
            </div>
        </div>
        
        <div class="reg-left-content testimonial">
            <i class="bi bi-quote" style="font-size:2rem; color:var(--accent); opacity:0.8;"></i>
            <p style="font-size:1.1rem; font-style:italic; margin-bottom:1rem; line-height:1.6;">"Sejak bergabung menjadi pedagang di Pasar Digital, omzet toko sayur saya meningkat pesat dan saya bisa menjangkau pembeli lebih luas."</p>
            <div style="display:flex; align-items:center; gap:1rem;">
                <img src="https://placehold.co/50x50/e9ecef/a3a3a3" style="width:40px; height:40px; border-radius:50%;">
                <div>
                    <div style="font-weight:600; font-size:0.95rem;">Bapak Supri</div>
                    <div style="font-size:0.85rem; color:rgba(255,255,255,0.7);">Pedagang Sayur, Pasar Induk</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Panel -->
    <div class="reg-right">
        <div class="reg-form-wrapper">
            <h2 class="reg-title">Buat Akun</h2>
            <p style="color:var(--text-secondary); margin-bottom:2rem;">Lengkapi data diri Anda untuk memulai</p>
            
            <!-- Error Messages Summary -->
            <?php if (session()->getFlashdata('errors')): ?>
                <div style="background:rgba(192, 57, 43, 0.1); border-left:4px solid var(--danger); padding:1rem; border-radius:4px; margin-bottom:2rem; color:var(--danger); font-size:0.9rem;">
                    <ul style="margin:0; padding-left:1rem;">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach ?>
                    </ul>
                </div>
            <?php endif ?>

            <form action="<?= site_url('auth/register') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                
                <div class="role-toggle">
                    <div class="role-pill active" id="btn-pembeli" onclick="setRole('pembeli')">
                        <i class="bi bi-basket2"></i> Pembeli
                    </div>
                    <div class="role-pill" id="btn-pedagang" onclick="setRole('pedagang')">
                        <i class="bi bi-shop-window"></i> Pedagang
                    </div>
                </div>
                
                <input type="hidden" name="role" id="input-role" value="<?= old('role', 'pembeli') ?>">

                <!-- Basic Fields -->
                <div class="pasar-form-group">
                    <input type="text" name="nama" id="nama" class="pasar-form-control" value="<?= old('nama') ?>" required placeholder=" ">
                    <label for="nama" class="pasar-form-label">Nama Lengkap</label>
                </div>

                <div class="pasar-form-group">
                    <input type="email" name="email" id="email" class="pasar-form-control" value="<?= old('email') ?>" required placeholder=" ">
                    <label for="email" class="pasar-form-label">Alamat Email</label>
                </div>

                <!-- Password Row -->
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:1rem;">
                    <div class="pasar-form-group">
                        <input type="password" name="password" id="password" class="pasar-form-control" required placeholder=" ">
                        <label for="password" class="pasar-form-label">Password</label>
                        <i class="bi bi-eye toggle-password pasar-input-icon" data-target="password"></i>
                    </div>
                    <div class="pasar-form-group">
                        <input type="password" name="password_confirm" id="password_confirm" class="pasar-form-control" required placeholder=" ">
                        <label for="password_confirm" class="pasar-form-label">Konfirmasi</label>
                    </div>
                </div>

                <div class="pasar-form-group has-prefix">
                    <span class="pasar-input-prefix">+62</span>
                    <input type="text" name="no_hp" id="no_hp" class="pasar-form-control" value="<?= old('no_hp') ?>" required placeholder=" ">
                    <label for="no_hp" class="pasar-form-label">Nomor WhatsApp</label>
                </div>

                <div class="pasar-form-group">
                    <textarea name="alamat" id="alamat" class="pasar-form-control" rows="2" placeholder=" " required><?= old('alamat') ?></textarea>
                    <label for="alamat" class="pasar-form-label">Alamat Lengkap</label>
                </div>

                <!-- Seller Specific Fields -->
                <div class="seller-fields" id="seller-fields">
                    <div style="border-top:1px dashed var(--border); padding-top:1.5rem; margin-top:0.5rem;">
                        <h4 style="font-family:'Plus Jakarta Sans',sans-serif; margin-bottom:1rem; font-size:1rem;">Detail Toko (Khusus Pedagang)</h4>
                        
                        <div class="pasar-form-group">
                            <input type="text" name="nama_toko" id="nama_toko" class="pasar-form-control" value="<?= old('nama_toko') ?>" placeholder=" ">
                            <label for="nama_toko" class="pasar-form-label">Nama Toko / Kios</label>
                        </div>
                        
                        <div class="pasar-form-group">
                            <input type="text" name="alamat_toko" id="alamat_toko" class="pasar-form-control" value="<?= old('alamat_toko') ?>" placeholder=" ">
                            <label for="alamat_toko" class="pasar-form-label">Lokasi Toko (Misal: Los Sayur Blok A)</label>
                        </div>
                        
                        <div class="pasar-form-group">
                            <label class="pasar-form-label" style="position:static; transform:none; color:var(--text-secondary); margin-bottom:0.5rem; display:block;">Foto KTP untuk Verifikasi <span class="text-danger">*</span></label>
                            <input type="file" name="foto_ktp" id="foto_ktp" class="pasar-form-control" style="padding:0.75rem 1rem;" accept="image/jpeg,image/png">
                            <div style="font-size:0.8rem; color:var(--text-muted); margin-top:0.25rem;">Format JPG/PNG. Maks 2MB. Hanya digunakan untuk verifikasi.</div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-pasar btn-pasar-primary w-100" style="padding:1rem; font-size:1.1rem; margin-top:1rem;" onclick="setBtnLoading(this, true);">
                    Daftar Sekarang <i class="bi bi-arrow-right"></i>
                </button>

                <div style="text-align:center; margin-top:2rem; font-size:0.95rem; color:var(--text-secondary);">
                    Sudah punya akun? <a href="<?= site_url('auth/login') ?>" style="font-weight:600;">Masuk di sini</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Core JS -->
    <script src="<?= base_url('js/pasar.js') ?>"></script>
    <script>
        function setRole(role) {
            document.getElementById('input-role').value = role;
            
            // Toggle Pills
            document.getElementById('btn-pembeli').classList.remove('active');
            document.getElementById('btn-pedagang').classList.remove('active');
            document.getElementById('btn-' + role).classList.add('active');
            
            // Toggle Fields
            const sellerFields = document.getElementById('seller-fields');
            const requiredFields = ['nama_toko', 'alamat_toko', 'foto_ktp'];
            
            if (role === 'pedagang') {
                sellerFields.classList.add('show');
                requiredFields.forEach(id => {
                    if(document.getElementById(id)) document.getElementById(id).setAttribute('required', 'required');
                });
            } else {
                sellerFields.classList.remove('show');
                requiredFields.forEach(id => {
                    if(document.getElementById(id)) document.getElementById(id).removeAttribute('required');
                });
            }
        }

        // Initialize state based on old input
        document.addEventListener('DOMContentLoaded', () => {
            const currentRole = document.getElementById('input-role').value;
            setRole(currentRole);
        });
    </script>
</body>
</html>
