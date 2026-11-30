<?php require __DIR__ . '/../layouts/header.php'; ?>

<?php
$statusBadge = function (string $status): string {
    return match ($status) {
        'Menunggu Penjemputan' => '<span class="badge badge-waiting">Menunggu Penjemputan</span>',
        'Ditimbang & Diproses' => '<span class="badge badge-process">Ditimbang & Diproses</span>',
        'Siap Diantar' => '<span class="badge badge-ready">Siap Diantar</span>',
        'Selesai' => '<span class="badge badge-done">Selesai</span>',
        default => '<span class="badge">' . htmlspecialchars($status) . '</span>',
    };
};

$totalAll = max(1, (int)$statusSummary['total']);
$diproses = (int)$statusSummary['Menunggu Penjemputan'] + (int)$statusSummary['Ditimbang & Diproses'];
$totalCash = (float)$rekapSummary['total_cash'];
$totalQris = (float)$rekapSummary['total_qris'];
$totalRev = max(1, $totalCash + $totalQris);
$qrisPct = round(($totalQris / $totalRev) * 100);
$cashPct = 100 - $qrisPct;

// Build conic-gradient string for Distribusi Layanan
$gradientParts = [];
$acc = 0;
foreach ($layananDist as $item) {
    $next = $acc + $item['percent'];
    $gradientParts[] = "{$item['color']} {$acc}% {$next}%";
    $acc = $next;
}
if ($acc < 100) {
    $gradientParts[] = "#E2E8F0 {$acc}% 100%";
}
$conicGradient = implode(', ', $gradientParts);
?>

<!-- Welcome Banner -->
<section class="welcome-banner">
    <div>
        <span class="eyebrow-badge">
            <i class="fa-solid fa-circle-dot"></i> OPERASIONAL AKTIF &bull; <?= OUTLET_ADDRESS ?>
        </span>
        <h2 class="banner-title">Welcome, Admin!</h2>
        <p class="banner-subtitle">Pantau sirkulasi cucian, status penjemputan hingga selesai, dan rekap kas kasir secara real-time.</p>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="<?= BASE_URL ?>/rekap" class="btn btn-outline">
            <i class="fa-solid fa-receipt"></i> Rekap Kas
        </a>
        <a href="<?= BASE_URL ?>/pesanan/create" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Input Pesanan
        </a>
    </div>
</section>

<!-- 4 KPI Cards -->
<section class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Total Pesanan</span>
            <div class="kpi-icon"><i class="fa-solid fa-basket-shopping"></i></div>
        </div>
        <div class="kpi-value"><?= (int)$statusSummary['total'] ?> <small style="font-size:14px;font-weight:600;color:var(--text-muted)">Order</small></div>
        <div class="kpi-foot"><?= number_format((float)$statusSummary['total_berat'], 1, ',', '.') ?> Kg total cucian</div>
    </div>

    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Sedang Diproses</span>
            <div class="kpi-icon"><i class="fa-solid fa-spinner"></i></div>
        </div>
        <div class="kpi-value"><?= $diproses ?> <small style="font-size:14px;font-weight:600;color:var(--text-muted)">Nota</small></div>
        <div class="kpi-foot"><?= (int)$statusSummary['Menunggu Penjemputan'] ?> jemput &bull; <?= (int)$statusSummary['Ditimbang & Diproses'] ?> proses</div>
    </div>

    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Siap Diantar / Selesai</span>
            <div class="kpi-icon"><i class="fa-solid fa-truck-fast"></i></div>
        </div>
        <div class="kpi-value"><?= (int)$statusSummary['Siap Diantar'] ?> <small style="font-size:14px;font-weight:600;color:var(--text-muted)">Siap</small></div>
        <div class="kpi-foot"><?= (int)$statusSummary['Selesai'] ?> pesanan telah selesai</div>
    </div>

    <div class="kpi-card highlight">
        <div class="kpi-top">
            <span class="kpi-label">Penerimaan Kas Kasir</span>
            <div class="kpi-icon"><i class="fa-solid fa-wallet"></i></div>
        </div>
        <div class="kpi-value">Rp <?= number_format((float)$rekapSummary['total_pendapatan'], 0, ',', '.') ?></div>
        <div class="kpi-foot"><?= (int)$rekapSummary['count_transaksi'] ?> transaksi masuk rekap</div>
    </div>
</section>

<!-- Pelacak Siklus Cucian (sesuai ENUM status_pesanan) -->
<section class="card">
    <div class="card-header" style="margin-bottom:4px;">
        <div>
            <h3 class="card-title">Pelacak Siklus Cucian</h3>
            <p class="card-subtitle">Distribusi pesanan berdasarkan tahapan status pada database <code>detail_pesanan</code></p>
        </div>
        <a href="<?= BASE_URL ?>/pesanan" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    <div class="cycle-grid">
        <?php
        $steps = [
            ['num' => '01', 'key' => 'Menunggu Penjemputan', 'icon' => 'fa-motorcycle'],
            ['num' => '02', 'key' => 'Ditimbang & Diproses', 'icon' => 'fa-scale-balanced'],
            ['num' => '03', 'key' => 'Siap Diantar', 'icon' => 'fa-box-open'],
            ['num' => '04', 'key' => 'Selesai', 'icon' => 'fa-circle-check'],
        ];
        foreach ($steps as $idx => $step):
            $cnt = (int)$statusSummary[$step['key']];
            $pct = round(($cnt / $totalAll) * 100);
            $isActive = ($idx === 1 && $cnt > 0) || ($idx === 0 && $cnt > 0 && $statusSummary['Ditimbang & Diproses'] === 0);
        ?>
            <a href="<?= BASE_URL ?>/pesanan?status=<?= urlencode($step['key']) ?>" class="cycle-step <?= $isActive ? 'active' : '' ?>">
                <div class="cycle-step-head">
                    <span><?= $step['num'] ?>. TAHAP</span>
                    <span class="cycle-count"><?= $cnt ?></span>
                </div>
                <div class="cycle-name"><i class="fa-solid <?= $step['icon'] ?>"></i> <?= htmlspecialchars($step['key']) ?></div>
                <div class="progress-track">
                    <div class="progress-fill" style="width: <?= max(8, $pct) ?>%;"></div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- Filter Kategori Layanan -->
<section style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
    <div class="filter-pills">
        <a href="<?= BASE_URL ?>/dashboard" class="pill-tab <?= $selectedLayanan === '' ? 'active' : '' ?>">
            Semua Layanan (<?= $allOrdersCount ?>)
        </a>
        <?php foreach ($layananList as $lay): ?>
            <a href="<?= BASE_URL ?>/dashboard?layanan=<?= urlencode($lay['id_layanan']) ?>"
               class="pill-tab <?= $selectedLayanan === $lay['id_layanan'] ? 'active' : '' ?>">
                <?= htmlspecialchars($lay['nama_layanan']) ?> (<?= (int)$lay['total_order'] ?>)
            </a>
        <?php endforeach; ?>
    </div>
    <span class="card-subtitle">Menampilkan <?= count($orders) ?> data antrean</span>
</section>

<!-- Main 2-Column Grid -->
<section class="grid-dashboard">
    <!-- Left: Antrean Pesanan Berjalan -->
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">Antrean Pesanan Berjalan</h3>
                <p class="card-subtitle">Klik nota untuk melihat atau mengelola detail pesanan</p>
            </div>
            <a href="<?= BASE_URL ?>/pesanan" class="btn btn-outline btn-sm">Kelola Pesanan</a>
        </div>

        <?php if (empty($orders)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-inbox"></i>
                <p>Belum ada data pesanan untuk filter ini.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nota & Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Layanan & Barang</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <?php $isSelected = ($selectedNota === $order['id_detail_pesanan']); ?>
                            <tr class="selectable-row <?= $isSelected ? 'selected-row' : '' ?>"
                                onclick="window.location='<?= BASE_URL ?>/pesanan?id=<?= urlencode($order['id_detail_pesanan']) ?>'">
                                <td>
                                    <div class="fw-bold"><?= htmlspecialchars($order['id_detail_pesanan']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($order['tanggal_pesanan']) ?></small>
                                </td>
                                <td>
                                    <div class="fw-bold"><?= htmlspecialchars($order['nama_pengguna']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($order['no_hp_pengguna']) ?></small>
                                </td>
                                <td>
                                    <div class="fw-bold"><?= htmlspecialchars($order['nama_layanan']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($order['nama_barang']) ?> &bull; <?= number_format((float)$order['berat_cucian'], 1) ?> Kg</small>
                                </td>
                                <td>
                                    <div class="fw-bold">Rp <?= number_format((float)$order['harga_total'], 0, ',', '.') ?></div>
                                    <small class="text-muted"><?= !empty($order['metode_pembayaran']) ? htmlspecialchars($order['metode_pembayaran']) . ' • Lunas' : 'Belum Lunas' ?></small>
                                </td>
                                <td><?= $statusBadge($order['status_pesanan']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Right Column: Metode Pembayaran + Distribusi Jenis Layanan -->
    <div style="display:flex; flex-direction:column; gap:20px;">
        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Metode Pembayaran</h3>
                    <p class="card-subtitle">Rekap kasir (CASH & QRIS)</p>
                </div>
                <a href="<?= BASE_URL ?>/rekap" class="btn-icon" title="Lihat Rekap"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
            </div>
            <div style="display:flex; flex-direction:column; gap:12px;">
                <div class="legend-item" style="display:flex; justify-content:space-between; align-items:center;">
                    <div>
                        <div class="fw-bold"><i class="fa-solid fa-qrcode" style="color:var(--blue-primary)"></i> QRIS</div>
                        <small class="text-muted"><?= (int)$rekapSummary['count_qris'] ?> transaksi</small>
                    </div>
                    <div class="fw-bold">Rp <?= number_format($totalQris, 0, ',', '.') ?> (<?= $qrisPct ?>%)</div>
                </div>
                <div class="legend-item" style="display:flex; justify-content:space-between; align-items:center;">
                    <div>
                        <div class="fw-bold"><i class="fa-solid fa-money-bill-wave" style="color:var(--success)"></i> CASH</div>
                        <small class="text-muted"><?= (int)$rekapSummary['count_cash'] ?> transaksi</small>
                    </div>
                    <div class="fw-bold">Rp <?= number_format($totalCash, 0, ',', '.') ?> (<?= $cashPct ?>%)</div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Distribusi Jenis Layanan</h3>
                    <p class="card-subtitle">Porsi order per kategori layanan</p>
                </div>
            </div>
            <div class="donut-wrap">
                <div class="donut-ring" style="background: conic-gradient(<?= $conicGradient ?: '#E2E8F0 0% 100%' ?>);">
                    <div class="donut-hole">
                        <strong style="font-size:20px;"><?= $allOrdersCount ?></strong>
                        <small class="text-muted" style="font-size:10px;">TOTAL ORDER</small>
                    </div>
                </div>
                <div class="legend-grid">
                    <?php foreach ($layananDist as $item): ?>
                        <div class="legend-item">
                            <div style="display:flex; align-items:center; gap:6px;">
                                <span style="width:8px; height:8px; border-radius:50%; background:<?= $item['color'] ?>;"></span>
                                <span class="text-muted"><?= htmlspecialchars($item['nama_layanan']) ?></span>
                            </div>
                            <div class="fw-bold" style="margin-top:2px;"><?= $item['percent'] ?>% (<?= $item['count'] ?>)</div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
