<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Pasar Digital') ?> - Belanja Segar dari Pasar</title>
    
    <!-- CSS & Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    
    <!-- Plugins CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/15.7.1/nouislider.min.css" />
    
    <!-- Pasar Digital CSS -->
    <link rel="stylesheet" href="<?= base_url('css/pasar.css') ?>">
    
    <?= $this->renderSection('styles') ?>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="pasar-navbar">
        <div class="container">
            <a href="<?= site_url('/') ?>" class="pasar-nav-brand">
                <i class="bi bi-shop"></i> Pasar Digital
            </a>
            
            <form action="<?= site_url('buyer/products') ?>" method="get" class="pasar-nav-search">
                <i class="bi bi-search"></i>
                <input type="text" name="search" placeholder="Cari sayuran segar, buah, atau nama toko..." value="<?= esc(isset($filters['search']) ? $filters['search'] : '') ?>">
            </form>
            
            <div class="pasar-nav-actions">
                <?php $isLoggedIn = session()->get('isLoggedIn'); ?>
                
                <a href="<?= site_url('buyer/cart') ?>" class="pasar-cart-btn" onclick="return requireAuth(<?= $isLoggedIn ? 'true' : 'false' ?>, 'buyer/cart')">
                    <i class="bi bi-cart3"></i>
                    <?php if ($isLoggedIn && isset($cart_count) && $cart_count > 0): ?>
                        <span class="pasar-cart-badge"><?= $cart_count ?></span>
                    <?php elseif ($isLoggedIn): ?>
                        <!-- We fetch the cart count via session or inject from BaseController if possible. For now static zero if unset. -->
                        <?php $cartModel = new \App\Models\CartModel(); $c = $cartModel->where('id_buyer', session()->get('id_buyer'))->countAllResults(); ?>
                        <?php if($c > 0): ?><span class="pasar-cart-badge"><?= $c ?></span><?php endif; ?>
                    <?php endif; ?>
                </a>

                <?php if ($isLoggedIn): ?>
                    <div style="position:relative; display:inline-block;" class="pasar-user-menu">
                        <div class="btn-pasar btn-pasar-outline" style="padding: 0.5rem 1rem; cursor: pointer;" onclick="document.getElementById('userDropdown').classList.toggle('show')">
                            <i class="bi bi-person-circle"></i> <?= esc(session()->get('nama')) ?> <i class="bi bi-chevron-down" style="font-size:0.7rem;"></i>
                        </div>
                        <div id="userDropdown" style="display:none; position:absolute; top:110%; right:0; background:white; border:1px solid var(--border); border-radius:var(--radius-sm); min-width:180px; box-shadow:var(--shadow-md); z-index:1001; overflow:hidden;">
                            <a href="<?= site_url('buyer/dashboard') ?>" style="display:block; padding:0.75rem 1rem; color:var(--text-primary); border-bottom:1px solid var(--border); font-size:0.9rem;"><i class="bi bi-grid"></i> Dashboard</a>
                            <a href="<?= site_url('buyer/profile') ?>" style="display:block; padding:0.75rem 1rem; color:var(--text-primary); border-bottom:1px solid var(--border); font-size:0.9rem;"><i class="bi bi-person-badge"></i> Profil / Akun</a>
                            <a href="<?= site_url('buyer/transactions') ?>" style="display:block; padding:0.75rem 1rem; color:var(--text-primary); border-bottom:1px solid var(--border); font-size:0.9rem;"><i class="bi bi-receipt"></i> Pesanan Saya</a>
                            <a href="<?= site_url('auth/logout') ?>" style="display:block; padding:0.75rem 1rem; color:var(--danger); font-size:0.9rem;"><i class="bi bi-box-arrow-right"></i> Keluar</a>
                        </div>
                        <style>
                            #userDropdown.show { display: block !important; }
                        </style>
                    </div>
                <?php else: ?>
                    <a href="<?= site_url('auth/login') ?>" class="btn-pasar btn-pasar-outline">Masuk</a>
                    <a href="<?= site_url('auth/register') ?>" class="btn-pasar btn-pasar-primary">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <!-- FOOTER -->
    <footer style="background:var(--bg-dark); color:#fff; padding: 4rem 0 2rem; margin-top: 4rem;">
        <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 1rem; display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem;">
            <div>
                <h4 style="color:#fff; display:flex; align-items:center; gap:0.5rem;"><i class="bi bi-shop"></i> Pasar Digital</h4>
                <p style="color:var(--text-muted); font-size:0.95rem; margin-top:1rem;">Platform digital untuk pedagang pasar tradisional dan pembeli. Jual beli produk segar langsung dari pasar ke rumah Anda.</p>
            </div>
            <div>
                <h5 style="color:#fff; margin-bottom:1.5rem; font-family:'Plus Jakarta Sans',sans-serif;">Layanan Pelanggan</h5>
                <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:0.75rem;">
                    <li><a href="#" style="color:var(--text-muted); text-decoration:none;">Pusat Bantuan</a></li>
                    <li><a href="#" style="color:var(--text-muted); text-decoration:none;">Cara Pembelian</a></li>
                    <li><a href="#" style="color:var(--text-muted); text-decoration:none;">Pengiriman</a></li>
                </ul>
            </div>
            <div>
                <h5 style="color:#fff; margin-bottom:1.5rem; font-family:'Plus Jakarta Sans',sans-serif;">Jelajahi</h5>
                <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:0.75rem;">
                    <li><a href="<?= site_url('buyer/products') ?>" style="color:var(--text-muted); text-decoration:none;">Semua Produk</a></li>
                    <li><a href="#" style="color:var(--text-muted); text-decoration:none;">Promo Hari Ini</a></li>
                    <li><a href="<?= site_url('auth/register') ?>" style="color:var(--text-muted); text-decoration:none;">Daftar Jadi Pedagang</a></li>
                </ul>
            </div>
            <div>
                <h5 style="color:#fff; margin-bottom:1.5rem; font-family:'Plus Jakarta Sans',sans-serif;">Ikuti Kami</h5>
                <div style="display:flex; gap:1rem;">
                    <a href="#" style="color:var(--text-muted); font-size:1.5rem;"><i class="bi bi-instagram"></i></a>
                    <a href="#" style="color:var(--text-muted); font-size:1.5rem;"><i class="bi bi-facebook"></i></a>
                    <a href="#" style="color:var(--text-muted); font-size:1.5rem;"><i class="bi bi-twitter-x"></i></a>
                </div>
            </div>
        </div>
        <div style="max-width: 1200px; margin: 3rem auto 0; padding: 1.5rem 1rem 0; border-top: 1px solid rgba(255,255,255,0.1); text-align:center; color:var(--text-muted); font-size:0.9rem;">
            &copy; 2026 Pasar Digital. Made with ❤️ in Indonesia.
        </div>
    </footer>

    <!-- AUTH GATE MODAL -->
    <div id="authGateModal" class="pasar-modal-backdrop">
        <div class="pasar-modal">
            <div class="pasar-modal__icon success"><i class="bi bi-shop"></i></div>
            <h3 class="pasar-modal__title">Pasar Digital</h3>
            <p class="pasar-modal__message">Masuk untuk melanjutkan belanja dan menikmati penawaran terbaik!</p>
            <div style="display:flex; flex-direction:column; gap:1rem;">
                <a href="<?= site_url('auth/login') ?>" class="btn-pasar btn-pasar-primary w-100" id="btnAuthLogin">Masuk</a>
                <a href="<?= site_url('auth/register') ?>" class="btn-pasar btn-pasar-outline w-100">Daftar</a>
                <a href="#" onclick="closeAuthGate(); return false;" style="color:var(--text-muted); font-size:0.9rem; margin-top:0.5rem;">Lanjut sebagai tamu?</a>
            </div>
            <input type="hidden" id="authGateRedirect" value="">
            
            <script>
                document.getElementById('btnAuthLogin').addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.getElementById('authGateRedirect').value;
                    let url = this.href;
                    // Note: Ideally we'd pass redirect target to login page via session or GET
                    window.location.href = url;
                });
            </script>
        </div>
    </div>

    <!-- Plugins JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/15.7.1/nouislider.min.js"></script>
    
    <!-- Core JS -->
    <script src="<?= base_url('js/pasar.js') ?>"></script>

    <!-- Handle Flash Messages globally using new PasarAlert -->
    <?php if (session()->getFlashdata('success')): ?>
    <script>document.addEventListener('DOMContentLoaded', () => PasarAlert.success("<?= addslashes(session()->getFlashdata('success')) ?>"));</script>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
    <script>document.addEventListener('DOMContentLoaded', () => PasarAlert.error("<?= addslashes(session()->getFlashdata('error')) ?>"));</script>
    <?php endif; ?>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
