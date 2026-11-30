<?php require __DIR__ . '/../layouts/header.php'; ?>

<?php
$totalPendapatan = (float)$summary['total_pendapatan'];
$totalCash = (float)$summary['total_cash'];
$totalQris = (float)$summary['total_qris'];
$denom = max(1, $totalCash + $totalQris);
$qrisPct = round(($totalQris / $denom) * 100);
$cashPct = 100 - $qrisPct;

// Prepare SVG polyline points for dailyTrend
$trendPoints = [];
$maxVal = 1;
foreach ($dailyTrend as $row) {
    $maxVal = max($maxVal, (float)$row['total']);
}
$countTrend = count($dailyTrend);
if ($countTrend > 0) {
    foreach ($dailyTrend as $i => $row) {
        $x = $countTrend === 1 ? 250 : round(30 + ($i * (440 / ($countTrend - 1))));
        $y = round(140 - (((float)$row['total'] / $maxVal) * 100));
        $trendPoints[] = ['x' => $x, 'y' => $y, 'label' => $row['tanggal_rekap'], 'val' => (float)$row['total']];
    }
}
?>

<!-- Header & Period Filter -->
<section class="card" style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:14px;">
    <div>
        <span class="eyebrow-badge">RINGKASAN FINANSIAL &bull; BUKU KAS KASIR</span>
        <h2 class="card-title" style="font-size:22px;">Rekap Pendapatan SR Laundry</h2>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
        <a href="<?= BASE_URL ?>/rekap" class="pill-tab <?= $periode === '' ? 'active' : '' ?>">Semua</a>
        <a href="<?= BASE_URL ?>/rekap?periode=today" class="pill-tab <?= $periode === 'today' ? 'active' : '' ?>">Hari Ini</a>
        <a href="<?= BASE_URL ?>/rekap?periode=7days" class="pill-tab <?= $periode === '7days' ? 'active' : '' ?>">7 Hari Terakhir</a>
        <a href="<?= BASE_URL ?>/rekap?periode=month" class="pill-tab <?= $periode === 'month' ? 'active' : '' ?>">Bulan Ini</a>
        <a href="<?= BASE_URL ?>/rekap/create" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Catat Pembayaran</a>
    </div>
</section>

<!-- 5 KPI Cards -->
<section class="kpi-grid-5">
    <div class="kpi-card highlight">
        <span class="kpi-label">Total Pemasukan</span>
        <div class="kpi-value" style="font-size:22px;">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></div>
        <div class="kpi-foot"><?= (int)$summary['count_transaksi'] ?> transaksi lunas</div>
    </div>
    <div class="kpi-card">
        <span class="kpi-label">Pembayaran QRIS</span>
        <div class="kpi-value" style="font-size:22px;">Rp <?= number_format($totalQris, 0, ',', '.') ?></div>
        <div class="kpi-foot"><?= (int)$summary['count_qris'] ?> transaksi (<?= $qrisPct ?>%)</div>
    </div>
    <div class="kpi-card">
        <span class="kpi-label">Pembayaran CASH</span>
        <div class="kpi-value" style="font-size:22px;">Rp <?= number_format($totalCash, 0, ',', '.') ?></div>
        <div class="kpi-foot"><?= (int)$summary['count_cash'] ?> transaksi (<?= $cashPct ?>%)</div>
    </div>
    <div class="kpi-card">
        <span class="kpi-label">Rata-rata Order (AOV)</span>
        <div class="kpi-value" style="font-size:22px;">Rp <?= number_format((float)$summary['rata_rata'], 0, ',', '.') ?></div>
        <div class="kpi-foot">Per transaksi masuk</div>
    </div>
    <div class="kpi-card">
        <span class="kpi-label">Piutang / Belum Lunas</span>
        <div class="kpi-value" style="font-size:22px; color:var(--danger);">Rp <?= number_format((float)$orderSummary['piutang'], 0, ',', '.') ?></div>
        <div class="kpi-foot"><?= (int)$orderSummary['belum_lunas'] ?> nota belum rekap</div>
    </div>
</section>

<!-- Trend Chart + Donut Metode Bayar -->
<section class="grid-dashboard">
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">Trend Pendapatan Harian</h3>
                <p class="card-subtitle">Realisasi pemasukan berdasarkan <code>tanggal_rekap</code></p>
            </div>
        </div>
        <?php if (empty($trendPoints)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-chart-line"></i>
                <p>Belum ada data rekap untuk ditampilkan pada grafik.</p>
            </div>
        <?php else: ?>
            <svg viewBox="0 0 500 180" style="width:100%; height:190px;">
                <line x1="25" y1="140" x2="475" y2="140" stroke="#E2E8F0" stroke-width="1" />
                <line x1="25" y1="90" x2="475" y2="90" stroke="#E2E8F0" stroke-dasharray="4 4" stroke-width="1" />
                <line x1="25" y1="40" x2="475" y2="40" stroke="#E2E8F0" stroke-dasharray="4 4" stroke-width="1" />
                <?php if (count($trendPoints) > 1): ?>
                    <polyline fill="none" stroke="#0F47E3" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                              points="<?= implode(' ', array_map(fn($p) => "{$p['x']},{$p['y']}", $trendPoints)) ?>" />
                <?php endif; ?>
                <?php foreach ($trendPoints as $pt): ?>
                    <circle cx="<?= $pt['x'] ?>" cy="<?= $pt['y'] ?>" r="5" fill="#0F47E3" stroke="#fff" stroke-width="2" />
                    <text x="<?= $pt['x'] ?>" y="165" text-anchor="middle" font-size="10" fill="#66758F"><?= htmlspecialchars(substr($pt['label'], 5)) ?></text>
                    <text x="<?= $pt['x'] ?>" y="<?= max(14, $pt['y'] - 10) ?>" text-anchor="middle" font-size="10" font-weight="700" fill="#15223B">
                        Rp <?= number_format($pt['val'], 0, ',', '.') ?>
                    </text>
                <?php endforeach; ?>
            </svg>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">Proporsi Metode Bayar</h3>
                <p class="card-subtitle">QRIS vs CASH</p>
            </div>
        </div>
        <div class="donut-wrap">
            <div class="donut-ring" style="background: conic-gradient(#0F47E3 0% <?= $qrisPct ?>%, #34D399 <?= $qrisPct ?>% 100%);">
                <div class="donut-hole">
                    <strong style="font-size:18px;"><?= $qrisPct ?>%</strong>
                    <small class="text-muted" style="font-size:10px;">QRIS</small>
                </div>
            </div>
            <div class="legend-grid">
                <div class="legend-item">
                    <span class="text-muted">QRIS</span>
                    <div class="fw-bold"><?= $qrisPct ?>% (Rp <?= number_format($totalQris, 0, ',', '.') ?>)</div>
                </div>
                <div class="legend-item">
                    <span class="text-muted">CASH</span>
                    <div class="fw-bold"><?= $cashPct ?>% (Rp <?= number_format($totalCash, 0, ',', '.') ?>)</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Rincian Transaksi Masuk -->
<section class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">Rincian Transaksi Masuk (<code>rekap_pendapatan</code>)</h3>
            <p class="card-subtitle">Log pembayaran yang terhubung ke <code>detail_pesanan</code></p>
        </div>
        <div class="filter-pills">
            <a href="<?= BASE_URL ?>/rekap<?= $periode ? '?periode=' . urlencode($periode) : '' ?>" class="pill-tab <?= $metode === '' ? 'active' : '' ?>">Semua Metode</a>
            <a href="<?= BASE_URL ?>/rekap?metode=QRIS<?= $periode ? '&periode=' . urlencode($periode) : '' ?>" class="pill-tab <?= $metode === 'QRIS' ? 'active' : '' ?>">QRIS</a>
            <a href="<?= BASE_URL ?>/rekap?metode=CASH<?= $periode ? '&periode=' . urlencode($periode) : '' ?>" class="pill-tab <?= $metode === 'CASH' ? 'active' : '' ?>">CASH</a>
        </div>
    </div>

    <?php if (empty($rekapList)): ?>
        <div class="empty-state">
            <i class="fa-solid fa-receipt"></i>
            <p>Belum ada data rekap pendapatan.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID Rekap &amp; Nota</th>
                        <th>Tanggal</th>
                        <th>Pelanggan &amp; Layanan</th>
                        <th>Metode</th>
                        <th>Keterangan</th>
                        <th>Nominal Masuk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rekapList as $r): ?>
                        <tr>
                            <td>
                                <div class="fw-bold" style="color:var(--blue-primary);"><?= htmlspecialchars($r['id_rekap']) ?></div>
                                <small class="text-muted"><?= htmlspecialchars($r['id_detail_pesanan']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($r['tanggal_rekap']) ?></td>
                            <td>
                                <div class="fw-bold"><?= htmlspecialchars($r['nama_pengguna']) ?></div>
                                <small class="text-muted"><?= htmlspecialchars($r['nama_layanan']) ?> &bull; <?= htmlspecialchars($r['nama_barang']) ?></small>
                            </td>
                            <td>
                                <span class="badge <?= $r['metode_pembayaran'] === 'QRIS' ? 'badge-process' : 'badge-done' ?>">
                                    <?= htmlspecialchars($r['metode_pembayaran']) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($r['keterangan'] ?? '-') ?></td>
                            <td class="fw-bold">Rp <?= number_format((float)$r['nominal_pendapatan'], 0, ',', '.') ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>/rekap/delete/<?= urlencode($r['id_rekap']) ?>"
                                   onclick="return confirm('Hapus catatan rekap <?= htmlspecialchars($r['id_rekap']) ?>?')"
                                   class="btn-icon" title="Hapus"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
