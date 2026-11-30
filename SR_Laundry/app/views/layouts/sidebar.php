<?php
$activeMenu = $activeMenu ?? 'dashboard';
$menuItems = [
    ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'fa-solid fa-table-cells-large', 'url' => '/dashboard'],
    ['key' => 'pesanan', 'label' => 'Manajemen Pesanan', 'icon' => 'fa-solid fa-file-invoice', 'url' => '/pesanan'],
    ['key' => 'master', 'label' => 'Kategori & Layanan', 'icon' => 'fa-solid fa-layer-group', 'url' => '/layanan'],
    ['key' => 'rekap', 'label' => 'Rekap Keuangan', 'icon' => 'fa-solid fa-wallet', 'url' => '/rekap'],
    ['key' => 'pelanggan', 'label' => 'Data Pelanggan', 'icon' => 'fa-solid fa-users', 'url' => '/pelanggan'],
    ['key' => 'laporan', 'label' => 'Laporan', 'icon' => 'fa-solid fa-chart-pie', 'url' => '/laporan'],
    ['key' => 'publik', 'label' => 'Web Publik', 'icon' => 'fa-solid fa-globe', 'url' => '/home'],
];
?>
<aside class="sidebar" id="appSidebar">
    <div class="sidebar-brand">
        <div class="brand-logo">
            <i class="fa-solid fa-soap"></i>
        </div>
        <div class="brand-text">
            <h1><?= APP_NAME ?></h1>
            <span><?= APP_SUBTITLE ?></span>
        </div>
    </div>

    <div class="outlet-card">
        <span class="outlet-label">CABANG AKTIF</span>
        <div class="outlet-name">
            <i class="fa-solid fa-store"></i>
            <span><?= OUTLET_NAME ?></span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <?php foreach ($menuItems as $item): ?>
            <a href="<?= BASE_URL . $item['url'] ?>" class="nav-link <?= $activeMenu === $item['key'] ? 'active' : '' ?>">
                <i class="<?= $item['icon'] ?>"></i>
                <span><?= $item['label'] ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="sidebar-footer">
        <div class="status-card">
            <span class="status-dot <?= empty($dbError) ? 'online' : 'offline' ?>"></span>
            <div>
                <div class="status-title">SISTEM DATABASE</div>
                <div class="status-sub"><?= empty($dbError) ? 'MySQL Terhubung' : 'Perlu Import SQL' ?></div>
            </div>
        </div>
    </div>
</aside>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>
