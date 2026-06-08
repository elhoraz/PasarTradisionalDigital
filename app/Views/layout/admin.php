<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin') ?> — Pasar Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
    
    <!-- Pasar Digital CSS (memperbaiki bug UI pasar-card dll) -->
    <link rel="stylesheet" href="<?= base_url('css/pasar.css') ?>">
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar-pd">
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon"><i class="bi bi-shop"></i></div>
            <span class="sidebar-brand-text">Pasar Digital</span>
        </div>

        <div class="sidebar-label">Menu Utama</div>
        <a href="<?= site_url('admin/dashboard') ?>" class="sidebar-link <?= uri_string() === 'admin/dashboard' ? 'active' : '' ?>">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>

        <div class="sidebar-label">Manajemen</div>
        <a href="<?= site_url('admin/sellers') ?>" class="sidebar-link <?= str_starts_with(uri_string(), 'admin/sellers') ? 'active' : '' ?>">
            <i class="bi bi-person-check-fill"></i> Verifikasi Pedagang
        </a>
        <a href="<?= site_url('admin/categories') ?>" class="sidebar-link <?= str_starts_with(uri_string(), 'admin/categories') ? 'active' : '' ?>">
            <i class="bi bi-tags-fill"></i> Kategori
        </a>
        <a href="<?= site_url('admin/payment-methods') ?>" class="sidebar-link <?= str_starts_with(uri_string(), 'admin/payment-methods') ? 'active' : '' ?>">
            <i class="bi bi-credit-card-fill"></i> Metode Pembayaran
        </a>

        <div class="sidebar-label">Monitoring</div>
        <a href="<?= site_url('admin/transactions') ?>" class="sidebar-link <?= str_starts_with(uri_string(), 'admin/transactions') ? 'active' : '' ?>">
            <i class="bi bi-receipt"></i> Transaksi
        </a>
        <a href="<?= site_url('admin/users') ?>" class="sidebar-link <?= str_starts_with(uri_string(), 'admin/users') ? 'active' : '' ?>">
            <i class="bi bi-people-fill"></i> Pengguna
        </a>

        <div class="sidebar-footer">
            <a href="<?= site_url('auth/logout') ?>" class="sidebar-link" style="border:none;padding-left:0;">
                <i class="bi bi-box-arrow-left"></i> Keluar
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="main-content-pd">
        <header class="topbar-pd">
            <div class="page-title"><?= esc($title ?? 'Dashboard') ?></div>
            <div class="topbar-user">
                <span class="d-none d-md-inline" style="font-size:.85rem;color:var(--pd-text-muted);"><?= esc(session()->get('nama')) ?></span>
                <div class="topbar-avatar"><?= strtoupper(substr(session()->get('nama') ?? 'A', 0, 1)) ?></div>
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
