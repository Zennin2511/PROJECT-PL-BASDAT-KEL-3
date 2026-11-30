<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?> — <?= APP_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=<?= @filemtime(__DIR__ . '/../../../public/assets/css/style.css') ?: '2' ?>">
</head>
<body>
<div class="app-shell">
    <?php require __DIR__ . '/sidebar.php'; ?>
    <div class="main-wrapper">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="btn-icon mobile-menu-btn" id="sidebarToggle" aria-label="Buka menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <form action="<?= BASE_URL ?>/pesanan" method="GET" class="global-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="q" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" placeholder="Cari nomor nota, nama customer, atau layanan...">
                </form>
            </div>
            <div class="topbar-right">
                <div class="date-pill">
                    <i class="fa-regular fa-calendar"></i>
                    <span>Hari Ini: <?= date('d M Y') ?></span>
                </div>
                <a href="<?= BASE_URL ?>/pesanan/create" class="btn btn-primary btn-pill">
                    <i class="fa-solid fa-plus"></i> Pesanan Baru
                </a>
                <div class="admin-profile">
                    <div class="avatar-circle">AD</div>
                    <div class="admin-meta">
                        <span class="admin-name"><?= htmlspecialchars($_SESSION['user']['nama'] ?? 'Admin Operasional') ?></span>
                        <span class="admin-role">Super Admin</span>
                    </div>
                </div>
                <a href="<?= BASE_URL ?>/auth/logout" class="btn-icon" title="Keluar (Logout)">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </a>
            </div>
        </header>

        <main class="page-content">
            <?php if (!empty($dbError)): ?>
                <div class="alert alert-warning">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <div>
                        <strong>Database belum terhubung:</strong> <?= htmlspecialchars($dbError) ?>.
                        Pastikan MySQL Laragon aktif dan file <code>database/sr_laundry.sql</code> sudah di-import.
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($flash)): ?>
                <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : htmlspecialchars($flash['type']) ?>">
                    <i class="fa-solid <?= $flash['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-info' ?>"></i>
                    <div><?= htmlspecialchars($flash['message']) ?></div>
                </div>
            <?php endif; ?>
