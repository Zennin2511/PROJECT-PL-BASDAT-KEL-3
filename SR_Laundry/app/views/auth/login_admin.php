<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Login Admin') ?> — <?= APP_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=<?= @filemtime(__DIR__ . '/../../../public/assets/css/style.css') ?: '2' ?>">
    <style>
        .admin-auth-page {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px 16px;
            background: linear-gradient(135deg, #0932A8 0%, #0F47E3 60%, #1D5BFF 100%);
        }
        .admin-auth-card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 24px 48px rgba(7, 25, 82, 0.35);
        }
    </style>
</head>
<body>
<div class="admin-auth-page">
    <div class="admin-auth-card">
        <div style="text-align:center; margin-bottom:22px;">
            <div style="width:50px; height:50px; border-radius:14px; background:var(--blue-primary); color:#fff; display:inline-grid; place-items:center; font-size:20px; margin-bottom:10px;">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div class="eyebrow-badge" style="margin-bottom:6px;">PORTAL ADMINISTRATOR</div>
            <h1 style="font-size:22px; font-weight:800;">Login Admin <?= APP_NAME ?></h1>
            <p class="card-subtitle">Khusus Admin Operasional untuk mengelola pesanan &amp; keuangan</p>
        </div>

        <?php if (!empty($activeUser) && ($activeUser['role'] ?? '') === 'admin'): ?>
            <div class="alert alert-info" style="margin-bottom:16px; flex-direction:column; align-items:flex-start; gap:8px;">
                <div><i class="fa-solid fa-user-shield"></i> Sesi Admin aktif: <strong><?= htmlspecialchars($activeUser['nama']) ?></strong></div>
                <div style="display:flex; gap:8px; width:100%;">
                    <a href="<?= BASE_URL ?>/dashboard" class="btn btn-primary btn-sm" style="flex:1;">Masuk ke Dashboard</a>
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

        <form action="<?= BASE_URL ?>/auth/login/admin" method="POST" style="display:flex; flex-direction:column; gap:14px;">
            <div class="form-group">
                <label for="email">Email Admin</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="admin@srlaundry.com" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password admin" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; padding:11px; margin-top:4px;">
                <i class="fa-solid fa-lock"></i> Masuk ke Dashboard
            </button>
        </form>

        <div style="margin-top:18px; text-align:center;">
            <a href="<?= BASE_URL ?>/home" style="font-size:12.5px; color:var(--text-muted);"><i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda SR Laundry</a>
        </div>
    </div>
</div>
</body>
</html>
