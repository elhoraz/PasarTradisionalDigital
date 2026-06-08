<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Pedagang') ?> — Pasar Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
    
    <!-- Pasar Digital CSS (memperbaiki bug UI pasar-card dll) -->
    <link rel="stylesheet" href="<?= base_url('css/pasar.css') ?>">
    <style>
        .sidebar-pd { background: #14352A; }
        .sidebar-pd .sidebar-link.active { background: rgba(244,162,97,.12); border-left-color: var(--pd-accent); }
        .sidebar-pd .sidebar-brand-icon { background: var(--pd-accent); }
    </style>
</head>
<body>
    <aside class="sidebar-pd">
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon"><i class="bi bi-shop-window"></i></div>
            <span class="sidebar-brand-text">Pasar Digital</span>
        </div>

        <div class="sidebar-label">Menu</div>
        <a href="<?= site_url('seller/dashboard') ?>" class="sidebar-link <?= uri_string() === 'seller/dashboard' ? 'active' : '' ?>">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>

        <div class="sidebar-label">Toko Saya</div>
        <a href="<?= site_url('seller/products') ?>" class="sidebar-link <?= str_starts_with(uri_string(), 'seller/products') ? 'active' : '' ?>">
            <i class="bi bi-box-seam-fill"></i> Produk
        </a>
        <a href="<?= site_url('seller/transactions') ?>" class="sidebar-link <?= str_starts_with(uri_string(), 'seller/transactions') ? 'active' : '' ?>">
            <i class="bi bi-receipt"></i> Pesanan
        </a>
        <a href="<?= site_url('seller/reviews') ?>" class="sidebar-link <?= str_starts_with(uri_string(), 'seller/reviews') ? 'active' : '' ?>">
            <i class="bi bi-star-fill"></i> Ulasan
        </a>

        <div class="sidebar-footer">
            <a href="<?= site_url('auth/logout') ?>" class="sidebar-link" style="border:none;padding-left:0;">
                <i class="bi bi-box-arrow-left"></i> Keluar
            </a>
        </div>
    </aside>

    <div class="main-content-pd">
        <header class="topbar-pd">
            <div class="page-title"><?= esc($title ?? 'Dashboard') ?></div>
            <div class="topbar-user">
                <span class="d-none d-md-inline" style="font-size:.85rem;color:var(--pd-text-muted);"><?= esc(session()->get('nama')) ?></span>
                <div class="topbar-avatar" style="background:var(--pd-accent);"><?= strtoupper(substr(session()->get('nama') ?? 'S', 0, 1)) ?></div>
            </div>
        </header>

        <div class="content-area-pd">
            <?= $this->include('layout/partials/flash_messages') ?>
            <?= $this->renderSection('content') ?>
        </div>

        <footer class="footer-pd">Pasar Digital &copy; <?= date('Y') ?></footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
