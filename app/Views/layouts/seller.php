<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Seller Dashboard') ?> - Pasar Digital</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= base_url('css/pasar.css') ?>">
    
    <style>
        :root {
            --sidebar-width: 260px;
        }
        body {
            background-color: var(--bg-main);
            display: flex;
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }
        
        /* Sidebar */
        .pasar-sidebar {
            width: var(--sidebar-width);
            background: var(--bg-card);
            border-right: 1px solid var(--border);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }
        .sidebar-brand {
            height: var(--header-height);
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--accent);
            border-bottom: 1px solid var(--border);
            background: var(--primary-dark);
        }
        .sidebar-brand i { margin-right: 0.5rem; }
        
        .sidebar-menu {
            padding: 1.5rem 1rem;
            flex-grow: 1;
            overflow-y: auto;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.8rem 1rem;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: var(--radius-sm);
            margin-bottom: 0.25rem;
            transition: var(--transition);
            font-weight: 500;
        }
        .sidebar-link i { font-size: 1.2rem; }
        .sidebar-link:hover {
            background: rgba(212, 168, 83, 0.1);
            color: var(--accent);
        }
        .sidebar-link.active {
            background: var(--accent);
            color: white;
        }
        
        /* Main Content */
        .pasar-main-wrapper {
            flex-grow: 1;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
        }
        
        /* Topbar */
        .pasar-topbar {
            height: var(--header-height);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 900;
        }
        
        .pasar-content {
            padding: 2rem;
            flex-grow: 1;
        }
    </style>
    <?= $this->renderSection('styles') ?>
</head>
<body>

    <!-- Sidebar -->
    <aside class="pasar-sidebar">
        <a href="<?= site_url('seller/dashboard') ?>" class="sidebar-brand">
            <i class="bi bi-shop"></i> Pasar Digital
        </a>
        
        <div class="sidebar-menu">
            <div style="font-size:0.75rem; text-transform:uppercase; color:var(--text-muted); font-weight:700; margin:0 1rem 0.5rem; letter-spacing:1px;">Menu Pedagang</div>
            
            <a href="<?= site_url('seller/dashboard') ?>" class="sidebar-link <?= (url_is('seller/dashboard')) ? 'active' : '' ?>">
                <i class="bi bi-grid"></i> Dashboard
            </a>
            <a href="<?= site_url('seller/products') ?>" class="sidebar-link <?= (url_is('seller/products*')) ? 'active' : '' ?>">
                <i class="bi bi-box-seam"></i> Produk Saya
            </a>
            <a href="<?= site_url('seller/transactions') ?>" class="sidebar-link <?= (url_is('seller/transactions*')) ? 'active' : '' ?>">
                <i class="bi bi-receipt"></i> Pesanan Masuk
            </a>
            <a href="<?= site_url('seller/reviews') ?>" class="sidebar-link <?= (url_is('seller/reviews')) ? 'active' : '' ?>">
                <i class="bi bi-star"></i> Ulasan
            </a>
            <a href="<?= site_url('seller/profile') ?>" class="sidebar-link <?= (url_is('seller/profile')) ? 'active' : '' ?>">
                <i class="bi bi-gear"></i> Pengaturan Toko
            </a>
            
            <div style="margin-top:2rem; padding-top:1rem; border-top:1px dashed var(--border);">
                <a href="<?= site_url('/') ?>" class="sidebar-link">
                    <i class="bi bi-house"></i> Ke Halaman Publik
                </a>
            </div>
        </div>
        
        <div style="padding:1rem; border-top:1px solid var(--border);">
            <div style="display:flex; align-items:center; gap:1rem; margin-bottom:1rem;">
                <div style="width:40px; height:40px; border-radius:50%; background:var(--accent); color:white; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:1.2rem;">
                    <?= strtoupper(substr(session()->get('nama') ?? 'S', 0, 1)) ?>
                </div>
                <div style="overflow:hidden;">
                    <div style="font-weight:600; font-size:0.9rem; white-space:nowrap; text-overflow:ellipsis; overflow:hidden;"><?= esc(session()->get('nama')) ?></div>
                    <div style="font-size:0.8rem; color:var(--text-muted);">Pedagang</div>
                </div>
            </div>
            <a href="<?= site_url('auth/logout') ?>" class="btn-pasar btn-pasar-outline w-100" style="padding:0.5rem; font-size:0.9rem; border-color:var(--danger); color:var(--danger);">
                <i class="bi bi-box-arrow-right"></i> Keluar
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="pasar-main-wrapper">
        <header class="pasar-topbar">
            <h2 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:1.2rem; margin:0; font-weight:600; color:var(--text-primary);">
                <?= esc($title ?? 'Dashboard') ?>
            </h2>
            
            <div style="display:flex; align-items:center; gap:1.5rem;">
                <!-- Status Toko -->
                <?php $statusVerif = session()->get('status_verifikasi') ?? 'menunggu'; ?>
                <?php if($statusVerif == 'terverifikasi'): ?>
                    <span style="font-size:0.85rem; padding:0.4rem 0.8rem; background:rgba(45,106,79,0.1); color:var(--success); border-radius:var(--radius-pill); font-weight:600;"><i class="bi bi-check-circle-fill"></i> Toko Aktif</span>
                <?php else: ?>
                    <span style="font-size:0.85rem; padding:0.4rem 0.8rem; background:rgba(212,168,83,0.1); color:var(--warning); border-radius:var(--radius-pill); font-weight:600;"><i class="bi bi-clock-history"></i> Menunggu Verifikasi</span>
                <?php endif; ?>
            </div>
        </header>
        
        <main class="pasar-content">
            <?= $this->renderSection('content') ?>
        </main>
    </div>

    <script src="<?= base_url('js/pasar.js') ?>"></script>
    
    <?php if (session()->getFlashdata('success')): ?>
    <script>document.addEventListener('DOMContentLoaded', () => PasarAlert.success("<?= addslashes(session()->getFlashdata('success')) ?>"));</script>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
    <script>document.addEventListener('DOMContentLoaded', () => PasarAlert.error("<?= addslashes(session()->getFlashdata('error')) ?>"));</script>
    <?php endif; ?>
    
    <?= $this->renderSection('scripts') ?>
</body>
</html>
