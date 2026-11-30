<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Daftar') ?> — <?= APP_NAME ?></title>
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
            max-width: 480px;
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
        <div style="text-align:center; margin-bottom:20px;">
            <div style="width:48px; height:48px; border-radius:14px; background:var(--blue-primary); color:#fff; display:inline-grid; place-items:center; font-size:20px; margin-bottom:10px;">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <h1 style="font-size:22px; font-weight:800;">Daftar Akun Pelanggan</h1>
            <p class="card-subtitle">Buat akun untuk order Antar Jemput &amp; pantau riwayat cucian</p>
        </div>

        <?php if (!empty($flash)): ?>
            <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : htmlspecialchars($flash['type']) ?>" style="margin-bottom:16px;">
                <i class="fa-solid <?= $flash['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-info' ?>"></i>
                <div><?= htmlspecialchars($flash['message']) ?></div>
            </div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/auth/register" method="POST" class="form-grid">
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" class="form-control" placeholder="Nama Anda" required>
            </div>
            <div class="form-group">
                <label for="no_hp">No. WhatsApp / HP</label>
                <input type="text" id="no_hp" name="no_hp" class="form-control" placeholder="0812xxxxxxxx" required>
            </div>
            <div class="form-group full">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="nama@email.com" required>
            </div>
            <div class="form-group full">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Buat password" required>
            </div>
            <div class="form-group full">
                <label for="alamat">Alamat Lengkap</label>
                <textarea id="alamat" name="alamat" rows="2" class="form-control" placeholder="Alamat penjemputan/pengantaran..." required></textarea>
            </div>
            <div class="form-group full">
                <button type="submit" class="btn btn-primary" style="width:100%; padding:11px;">
                    <i class="fa-solid fa-user-check"></i> Daftar &amp; Masuk
                </button>
            </div>
        </form>

        <div style="margin-top:16px; text-align:center; font-size:13px; color:var(--text-muted);">
            Sudah punya akun? <a href="<?= BASE_URL ?>/auth/login" style="color:var(--blue-primary); font-weight:700;">Masuk di sini</a>
        </div>
    </div>
</div>
</body>
</html>
