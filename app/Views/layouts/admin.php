<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin Dashboard') ?> - Pasar Digital</title>
    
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
        
        /* Admin Sidebar - Dark Green Theme */
        .pasar-sidebar {
            width: var(--sidebar-width);
            background: var(--primary-dark);
            color: rgba(255, 255, 255, 0.7);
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
            color: white;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(0, 0, 0, 0.2);
            text-decoration: none;
        }
        .sidebar-brand i { margin-right: 0.5rem; color: var(--accent); }
        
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
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            border-radius: var(--radius-sm);
            margin-bottom: 0.25rem;
            transition: var(--transition);
            font-weight: 500;
        }
        .sidebar-link i { font-size: 1.2rem; }
        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }
        .sidebar-link.active {
            background: var(--primary);
            color: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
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
        <a href="<?= site_url('admin/dashboard') ?>" class="sidebar-brand">
            <i class="bi bi-shield-lock-fill"></i> Admin Portal
        </a>
        
        <div class="sidebar-menu">
            <div style="font-size:0.75rem; text-transform:uppercase; color:rgba(255,255,255,0.4); font-weight:700; margin:0 1rem 0.5rem; letter-spacing:1px;">Core</div>
            
            <a href="<?= site_url('admin/dashboard') ?>" class="sidebar-link <?= (url_is('admin/dashboard')) ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            
            <div style="font-size:0.75rem; text-transform:uppercase; color:rgba(255,255,255,0.4); font-weight:700; margin:1.5rem 1rem 0.5rem; letter-spacing:1px;">Manajemen</div>
            
            <a href="<?= site_url('admin/sellers') ?>" class="sidebar-link <?= (url_is('admin/sellers*')) ? 'active' : '' ?>">
                <i class="bi bi-shop"></i> Verifikasi Pedagang
            </a>
            <a href="<?= site_url('admin/categories') ?>" class="sidebar-link <?= (url_is('admin/categories*')) ? 'active' : '' ?>">
                <i class="bi bi-tags"></i> Kategori Produk
            </a>
            <a href="<?= site_url('admin/payment-methods') ?>" class="sidebar-link <?= (url_is('admin/payment-methods*')) ? 'active' : '' ?>">
                <i class="bi bi-wallet2"></i> Metode Pembayaran
            </a>
            
            <div style="font-size:0.75rem; text-transform:uppercase; color:rgba(255,255,255,0.4); font-weight:700; margin:1.5rem 1rem 0.5rem; letter-spacing:1px;">Monitoring</div>
            
            <a href="<?= site_url('admin/transactions') ?>" class="sidebar-link <?= (url_is('admin/transactions*')) ? 'active' : '' ?>">
                <i class="bi bi-receipt"></i> Semua Transaksi
            </a>
            <a href="<?= site_url('admin/users') ?>" class="sidebar-link <?= (url_is('admin/users*')) ? 'active' : '' ?>">
                <i class="bi bi-people"></i> Data Pengguna
            </a>
        </div>
        
        <div style="padding:1rem; border-top:1px solid rgba(255,255,255,0.1); background:rgba(0,0,0,0.2);">
            <div style="display:flex; align-items:center; gap:1rem; margin-bottom:1rem;">
                <div style="width:40px; height:40px; border-radius:50%; background:var(--primary); color:white; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:1.2rem; border:2px solid rgba(255,255,255,0.2);">
                    A
                </div>
                <div style="overflow:hidden;">
                    <div style="font-weight:600; font-size:0.9rem; color:white; white-space:nowrap; text-overflow:ellipsis; overflow:hidden;">Administrator</div>
                    <div style="font-size:0.8rem; color:var(--accent);">System Admin</div>
                </div>
            </div>
            <a href="<?= site_url('auth/logout') ?>" class="btn-pasar w-100" style="padding:0.5rem; font-size:0.9rem; background:rgba(192, 57, 43, 0.2); color:#ff6b6b; border:1px solid rgba(192, 57, 43, 0.4);">
                <i class="bi bi-power"></i> Logout System
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="pasar-main-wrapper">
        <header class="pasar-topbar">
            <h2 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:1.2rem; margin:0; font-weight:600; color:var(--text-primary);">
                <?= esc($title ?? 'Dashboard') ?>
            </h2>
            
            <div style="display:flex; align-items:center; gap:1rem;">
                <a href="<?= site_url('/') ?>" target="_blank" class="btn-pasar btn-pasar-outline" style="padding:0.4rem 1rem; font-size:0.85rem;">
                    <i class="bi bi-box-arrow-up-right"></i> Lihat Web
                </a>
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
