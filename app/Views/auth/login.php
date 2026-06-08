<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Pasar Digital</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= base_url('css/pasar.css') ?>">
    <style>
        body {
            background-color: var(--bg-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%232D6A4F' fill-opacity='0.03' fill-rule='evenodd'/%3E%3C/svg%3E");
            padding: 2rem;
        }
        .auth-card {
            width: 100%;
            max-width: 440px;
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            padding: 3rem;
            position: relative;
            overflow: hidden;
            border: 1px solid var(--border);
        }
        .auth-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; height: 6px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--accent) 100%);
        }
        .auth-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        .auth-logo {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1rem;
            display: inline-block;
        }
        .auth-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--primary-dark);
            margin-bottom: 0.5rem;
        }
        .auth-subtitle {
            color: var(--text-secondary);
            font-size: 0.95rem;
        }
    </style>
</head>
<body>

    <div class="auth-card">
        <div class="auth-header">
            <a href="<?= site_url('/') ?>" class="auth-logo"><i class="bi bi-shop"></i></a>
            <h1 class="auth-title">Selamat Datang</h1>
            <p class="auth-subtitle">Masuk untuk melanjutkan ke Pasar Digital</p>
        </div>

        <form action="<?= site_url('auth/login') ?>" method="post">
            <?= csrf_field() ?>

            <div class="pasar-form-group">
                <input type="email" name="email" id="email" class="pasar-form-control <?= session('errors.email') ? 'is-invalid' : '' ?>" value="<?= old('email') ?>" required placeholder=" ">
                <label for="email" class="pasar-form-label">Email Anda</label>
                <?php if(session('errors.email')): ?>
                    <div class="pasar-feedback error"><i class="bi bi-exclamation-circle"></i> <?= session('errors.email') ?></div>
                <?php endif; ?>
            </div>

            <div class="pasar-form-group">
                <input type="password" name="password" id="password" class="pasar-form-control <?= session('errors.password') ? 'is-invalid' : '' ?>" required placeholder=" ">
                <label for="password" class="pasar-form-label">Password</label>
                <i class="bi bi-eye toggle-password pasar-input-icon" data-target="password"></i>
                <?php if(session('errors.password')): ?>
                    <div class="pasar-feedback error"><i class="bi bi-exclamation-circle"></i> <?= session('errors.password') ?></div>
                <?php endif; ?>
                <div style="text-align:right; margin-top:0.5rem;">
                    <a href="#" style="font-size:0.85rem; color:var(--text-secondary);">Lupa Password?</a>
                </div>
            </div>

            <button type="submit" class="btn-pasar btn-pasar-primary w-100 mt-2" style="padding:1rem; font-size:1.1rem;" onclick="setBtnLoading(this, true);">Masuk Sekarang</button>

            <div style="text-align:center; margin-top:2rem; font-size:0.95rem; color:var(--text-secondary);">
                Belum punya akun? <a href="<?= site_url('auth/register') ?>" style="font-weight:600;">Daftar di sini</a>
            </div>
            
            <div style="text-align:center; margin-top:1.5rem; font-size:0.85rem;">
                <a href="<?= site_url('/') ?>" style="color:var(--text-muted);"><i class="bi bi-arrow-left"></i> Kembali ke Beranda</a>
            </div>
        </form>
    </div>

    <!-- Core JS -->
    <script src="<?= base_url('js/pasar.js') ?>"></script>
    <?php if (session()->getFlashdata('error')): ?>
    <script>document.addEventListener('DOMContentLoaded', () => PasarAlert.error("<?= addslashes(session()->getFlashdata('error')) ?>"));</script>
    <?php endif; ?>
    <?php if (session()->getFlashdata('success')): ?>
    <script>document.addEventListener('DOMContentLoaded', () => PasarAlert.success("<?= addslashes(session()->getFlashdata('success')) ?>"));</script>
    <?php endif; ?>
</body>
</html>
