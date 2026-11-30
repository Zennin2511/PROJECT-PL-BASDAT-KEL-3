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

$statuses = DetailPesananModel::STATUS_LIST;

$buildWaUrl = function (array $o): string {
    $digits = preg_replace('/\D/', '', $o['no_hp_pengguna'] ?? '');
    if (str_starts_with($digits, '0')) {
        $digits = '62' . substr($digits, 1);
    } elseif (!str_starts_with($digits, '62')) {
        $digits = '62' . $digits;
    }
    $notaUrl = BASE_URL . '/home/nota/' . urlencode($o['id_detail_pesanan']);
    $lacakUrl = BASE_URL . '/home?nota=' . urlencode($o['id_detail_pesanan']) . '#lacak-pesanan';
    $totalText = (float)$o['harga_total'] > 0
        ? 'Rp ' . number_format((float)$o['harga_total'], 0, ',', '.')
        : 'Menunggu ditimbang';
    $msg = "Halo *{$o['nama_pengguna']}*, berikut Nota Elektrik *SR Laundry* untuk pesanan Anda:\n\n"
         . "• No. Nota: *{$o['id_detail_pesanan']}*\n"
         . "• Jenis Order: {$o['jenis_order']}\n"
         . "• Layanan: {$o['nama_layanan']} ({$o['nama_barang']})\n"
         . "• Berat: " . number_format((float)$o['berat_cucian'], 1) . " Kg\n"
         . "• Total: *{$totalText}*\n"
         . "• Status: *{$o['status_pesanan']}*\n\n"
         . "Buka Nota Elektrik:\n{$notaUrl}\n\n"
         . "Lacak Status Cucian:\n{$lacakUrl}\n\n"
         . "Terima kasih telah menggunakan SR Laundry!";
    return 'https://wa.me/' . $digits . '?text=' . rawurlencode($msg);
};
?>

<!-- Header & Status Tabs -->
<section class="card">
    <div class="card-header" style="flex-wrap:wrap;">
        <div>
            <h2 class="card-title" style="font-size:19px;">Manajemen &amp; Siklus Pesanan</h2>
            <p class="card-subtitle">Monitoring antrean aktif, proses penimbangan, status pengiriman, dan detail nota</p>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <form action="<?= BASE_URL ?>/pesanan" method="GET" style="display:flex; gap:8px;">
                <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" class="form-control" placeholder="Cari nota, nama, HP..." style="min-width:220px;">
                <button type="submit" class="btn btn-outline"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
            <a href="<?= BASE_URL ?>/pesanan/create" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Pesanan Baru</a>
        </div>
    </div>

    <div class="filter-pills">
        <a href="<?= BASE_URL ?>/pesanan" class="pill-tab <?= $statusFilter === '' ? 'active' : '' ?>">
            Semua Pesanan (<?= (int)$statusSummary['total'] ?>)
        </a>
        <?php foreach ($statuses as $st): ?>
            <a href="<?= BASE_URL ?>/pesanan?status=<?= urlencode($st) ?>" class="pill-tab <?= $statusFilter === $st ? 'active' : '' ?>">
                <?= htmlspecialchars($st) ?> (<?= (int)$statusSummary[$st] ?>)
            </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- Category Filter Pills -->
<section class="filter-pills">
    <span class="card-subtitle" style="font-weight:700; margin-right:4px;">KATEGORI LAYANAN:</span>
    <a href="<?= BASE_URL ?>/pesanan<?= $statusFilter ? '?status=' . urlencode($statusFilter) : '' ?>"
       class="pill-tab <?= $layananFilter === '' ? 'active' : '' ?>">Semua</a>
    <?php foreach ($layananList as $lay): ?>
        <a href="<?= BASE_URL ?>/pesanan?layanan=<?= urlencode($lay['id_layanan']) ?><?= $statusFilter ? '&status=' . urlencode($statusFilter) : '' ?>"
           class="pill-tab <?= $layananFilter === $lay['id_layanan'] ? 'active' : '' ?>">
            <?= htmlspecialchars($lay['nama_layanan']) ?>
        </a>
    <?php endforeach; ?>
</section>

<!-- Split Grid: Table + Right Inspector -->
<section class="grid-inspector">
    <div style="display:flex; flex-direction:column; gap:20px;">
        <div class="card">
            <?php if (empty($orders)): ?>
                <div class="empty-state">
                    <i class="fa-solid fa-file-circle-question"></i>
                    <p>Tidak ada pesanan yang sesuai filter.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No. Nota &amp; Customer</th>
                                <th>Rincian Item &amp; Layanan</th>
                                <th>Pembayaran</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <?php $isSelected = ($selectedOrder && $selectedOrder['id_detail_pesanan'] === $order['id_detail_pesanan']); ?>
                                <tr class="selectable-row <?= $isSelected ? 'selected-row' : '' ?>"
                                    onclick="window.location='<?= BASE_URL ?>/pesanan?id=<?= urlencode($order['id_detail_pesanan']) ?><?= $statusFilter ? '&status=' . urlencode($statusFilter) : '' ?>'">
                                    <td>
                                        <div class="fw-bold"><?= htmlspecialchars($order['id_detail_pesanan']) ?></div>
                                        <div><?= htmlspecialchars($order['nama_pengguna']) ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($order['no_hp_pengguna']) ?></small>
                                    </td>
                                    <td>
                                        <div class="fw-bold"><?= htmlspecialchars($order['nama_layanan']) ?></div>
                                        <small class="text-muted">
                                            <?= htmlspecialchars($order['nama_barang']) ?> &bull;
                                            <?= number_format((float)$order['berat_cucian'], 1) ?> Kg &bull;
                                            <?= htmlspecialchars($order['jenis_order']) ?>
                                        </small>
                                    </td>
                                    <td>
                                        <div class="fw-bold">Rp <?= number_format((float)$order['harga_total'], 0, ',', '.') ?></div>
                                        <small class="text-muted">
                                            <?= !empty($order['id_rekap']) ? 'Lunas (' . htmlspecialchars($order['metode_pembayaran']) . ')' : 'Belum Lunas' ?>
                                        </small>
                                    </td>
                                    <td><?= $statusBadge($order['status_pesanan']) ?></td>
                                    <td onclick="event.stopPropagation();" style="white-space:nowrap;">
                                        <a href="<?= htmlspecialchars($buildWaUrl($order)) ?>" target="_blank" class="btn-icon" title="Kirim Nota Elektrik ke WhatsApp" style="color:#10B981; border-color:#A7F3D0;">
                                            <i class="fa-brands fa-whatsapp"></i>
                                        </a>
                                        <a href="<?= BASE_URL ?>/pesanan/cetak/<?= urlencode($order['id_detail_pesanan']) ?>" class="btn-icon" title="Cetak Nota" target="_blank">
                                            <i class="fa-solid fa-print"></i>
                                        </a>
                                        <a href="<?= BASE_URL ?>/pesanan/edit/<?= urlencode($order['id_detail_pesanan']) ?>" class="btn-icon" title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Bottom 3 Summary Cards -->
        <div class="kpi-grid" style="grid-template-columns: repeat(3, minmax(0, 1fr));">
            <div class="kpi-card">
                <span class="kpi-label">Total Berat Cucian</span>
                <div class="kpi-value"><?= number_format((float)$statusSummary['total_berat'], 1, ',', '.') ?> Kg</div>
                <div class="kpi-foot">Akumulasi seluruh pesanan</div>
            </div>
            <div class="kpi-card">
                <span class="kpi-label">Jenis Order</span>
                <div class="kpi-value"><?= (int)$statusSummary['antar_jemput'] ?> / <?= (int)$statusSummary['datang_langsung'] ?></div>
                <div class="kpi-foot">Antar Jemput vs Datang Langsung</div>
            </div>
            <div class="kpi-card">
                <span class="kpi-label">Pesanan Selesai</span>
                <div class="kpi-value"><?= (int)$statusSummary['Selesai'] ?> Nota</div>
                <div class="kpi-foot"><?= (int)$statusSummary['belum_lunas'] ?> nota belum masuk rekap</div>
            </div>
        </div>
    </div>

    <!-- Right Inspector Panel -->
    <aside class="card inspector-card">
        <?php if (!$selectedOrder): ?>
            <div class="empty-state">
                <i class="fa-regular fa-file-lines"></i>
                <p>Pilih salah satu pesanan untuk melihat detail nota.</p>
            </div>
        <?php else: ?>
            <?php
            $currentIdx = array_search($selectedOrder['status_pesanan'], $statuses, true);
            $layananSub = (float)$selectedOrder['harga_layanan'] * (float)$selectedOrder['berat_cucian'];
            $barangSub = (float)$selectedOrder['harga_satuan'];
            ?>
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                <?= $statusBadge($selectedOrder['status_pesanan']) ?>
                <small class="text-muted"><i class="fa-regular fa-calendar"></i> <?= htmlspecialchars($selectedOrder['tanggal_pesanan']) ?></small>
            </div>

            <h3 style="font-size:21px; font-weight:800; margin-bottom:2px;"><?= htmlspecialchars($selectedOrder['id_detail_pesanan']) ?></h3>
            <div style="font-weight:700; color:var(--blue-primary); margin-bottom:10px;">
                <?= htmlspecialchars($selectedOrder['nama_pengguna']) ?>
            </div>

            <div class="legend-item" style="margin-bottom:14px;">
                <div><i class="fa-solid fa-location-dot" style="color:var(--blue-primary)"></i> <?= htmlspecialchars($selectedOrder['alamat_pengguna']) ?></div>
                <small class="text-muted"><i class="fa-solid fa-phone"></i> <?= htmlspecialchars($selectedOrder['no_hp_pengguna']) ?> &bull; <?= htmlspecialchars($selectedOrder['jenis_order']) ?></small>
            </div>

            <div class="kpi-label" style="margin-bottom:6px;">Timeline Progres Pesanan</div>
            <div class="timeline">
                <?php foreach ($statuses as $idx => $st): ?>
                    <?php $done = ($currentIdx !== false && $idx <= $currentIdx); ?>
                    <div class="timeline-item <?= $done ? 'done' : '' ?>">
                        <div class="timeline-dot">
                            <i class="fa-solid <?= $done ? 'fa-check' : 'fa-circle' ?>" style="font-size:9px;"></i>
                        </div>
                        <div>
                            <div class="fw-bold"><?= htmlspecialchars($st) ?></div>
                            <small class="text-muted">
                                <?= $idx === $currentIdx ? 'Status saat ini' : ($done ? 'Tahap terlewati' : 'Menunggu giliran') ?>
                            </small>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="cost-box">
                <div class="kpi-label" style="margin-bottom:8px;">Rincian Kalkulasi Biaya</div>
                <div class="cost-row">
                    <span><?= htmlspecialchars($selectedOrder['nama_layanan']) ?> (<?= number_format((float)$selectedOrder['berat_cucian'], 1) ?> Kg &times; Rp <?= number_format((float)$selectedOrder['harga_layanan'], 0, ',', '.') ?>)</span>
                    <strong>Rp <?= number_format($layananSub, 0, ',', '.') ?></strong>
                </div>
                <div class="cost-row">
                    <span><?= htmlspecialchars($selectedOrder['nama_barang']) ?></span>
                    <strong>Rp <?= number_format($barangSub, 0, ',', '.') ?></strong>
                </div>
                <div class="cost-total">
                    <span>Total Akhir</span>
                    <span>Rp <?= number_format((float)$selectedOrder['harga_total'], 0, ',', '.') ?></span>
                </div>
                <small class="text-muted" style="display:block; margin-top:6px;">
                    <?= !empty($selectedOrder['id_rekap'])
                        ? 'Terverifikasi Lunas (' . htmlspecialchars($selectedOrder['metode_pembayaran']) . ' - ' . htmlspecialchars($selectedOrder['id_rekap']) . ')'
                        : 'Belum tercatat di Rekap Pendapatan' ?>
                </small>
            </div>

            <div style="display:flex; flex-direction:column; gap:8px;">
                <?php if ($currentIdx !== false && $currentIdx < count($statuses) - 1): ?>
                    <a href="<?= BASE_URL ?>/pesanan/advanceStatus/<?= urlencode($selectedOrder['id_detail_pesanan']) ?>" class="btn btn-primary">
                        <i class="fa-solid fa-forward-step"></i> Lanjutkan ke: <?= htmlspecialchars($statuses[$currentIdx + 1]) ?>
                    </a>
                <?php endif; ?>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                    <a href="<?= htmlspecialchars($buildWaUrl($selectedOrder)) ?>" target="_blank" class="btn" style="background:#10B981; color:#fff;">
                        <i class="fa-brands fa-whatsapp"></i> Kirim Nota WA
                    </a>
                    <a href="<?= BASE_URL ?>/home/nota/<?= urlencode($selectedOrder['id_detail_pesanan']) ?>" target="_blank" class="btn btn-outline">
                        <i class="fa-solid fa-file-invoice"></i> Nota Elektrik
                    </a>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                    <a href="<?= BASE_URL ?>/pesanan/cetak/<?= urlencode($selectedOrder['id_detail_pesanan']) ?>" target="_blank" class="btn btn-outline">
                        <i class="fa-solid fa-print"></i> Cetak Nota
                    </a>
                    <?php if (empty($selectedOrder['id_rekap'])): ?>
                        <a href="<?= BASE_URL ?>/rekap/create?nota=<?= urlencode($selectedOrder['id_detail_pesanan']) ?>" class="btn btn-outline">
                            <i class="fa-solid fa-cash-register"></i> Bayar / Rekap
                        </a>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>/pesanan/edit/<?= urlencode($selectedOrder['id_detail_pesanan']) ?>" class="btn btn-outline">
                            <i class="fa-solid fa-pen"></i> Edit Nota
                        </a>
                    <?php endif; ?>
                </div>

                <a href="<?= BASE_URL ?>/pesanan/delete/<?= urlencode($selectedOrder['id_detail_pesanan']) ?>"
                   onclick="return confirm('Hapus pesanan <?= htmlspecialchars($selectedOrder['id_detail_pesanan']) ?>?')"
                   class="btn btn-danger-soft btn-sm">
                    <i class="fa-solid fa-trash"></i> Hapus Pesanan
                </a>
            </div>
        <?php endif; ?>
    </aside>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
