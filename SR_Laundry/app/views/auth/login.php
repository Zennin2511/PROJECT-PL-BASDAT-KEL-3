<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Login') ?> — <?= APP_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        .auth-page {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px 16px;
            background: linear-gradient(135deg, #EEF4FF 0%, #F4F7FE 100%);
        }
        .auth-card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 18px 40px rgba(15, 42, 99, 0.08);
            border: 1px solid var(--border-light);
        }
    </style>
</head>
<body>
<div class="auth-page">
    <div class="auth-card">
        <div style="text-align:center; margin-bottom:22px;">
            <div style="width:48px; height:48px; border-radius:14px; background:var(--blue-primary); color:#fff; display:inline-grid; place-items:center; font-size:20px; margin-bottom:10px;">
                <i class="fa-solid fa-soap"></i>
            </div>
            <h1 style="font-size:22px; font-weight:800;">Masuk ke <?= APP_NAME ?></h1>
            <p class="card-subtitle">Login dengan Email &amp; Password (Admin atau Pelanggan)</p>
        </div>

        <?php if (!empty($activeUser)): ?>
            <div class="alert alert-info" style="margin-bottom:16px; flex-direction:column; align-items:flex-start; gap:8px;">
                <div>
                    <i class="fa-solid fa-user-check"></i>
                    Sesi aktif: <strong><?= htmlspecialchars($activeUser['nama']) ?></strong> (<?= htmlspecialchars($activeUser['role']) ?>)
                </div>
                <div style="display:flex; gap:8px; width:100%;">
                    <a href="<?= BASE_URL ?>/<?= ($activeUser['role'] ?? '') === 'admin' ? 'dashboard' : 'home' ?>" class="btn btn-primary btn-sm" style="flex:1;">
                        Lanjut ke <?= ($activeUser['role'] ?? '') === 'admin' ? 'Dashboard' : 'Web' ?>
                    </a>
                    <a href="<?= BASE_URL ?>/auth/logout" class="btn btn-outline btn-sm">Keluar</a>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($flash)): ?>
            <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : htmlspecialchars($flash['type']) ?>" style="margin-bottom:16px;">
                <i class="fa-solid <?= $flash['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-info' ?>"></i>
                <div><?= htmlspecialchars($flash['message']) ?></div>
            </div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/auth/login" method="POST" style="display:flex; flex-direction:column; gap:14px;">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="nama@email.com" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; padding:11px; margin-top:4px;">
                <i class="fa-solid fa-right-to-bracket"></i> Masuk
            </button>
        </form>

        <div style="margin-top:18px; text-align:center; font-size:13px; color:var(--text-muted);">
            Belum punya akun pelanggan? <a href="<?= BASE_URL ?>/auth/register" style="color:var(--blue-primary); font-weight:700;">Daftar Sekarang</a>
        </div>
        <div style="margin-top:10px; text-align:center;">
            <a href="<?= BASE_URL ?>/home" style="font-size:12.5px; color:var(--text-muted);"><i class="fa-solid fa-arrow-left"></i> Kembali ke Web Publik</a>
        </div>
    </div>
</div>
</body>
</html>
