<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Nota Elektrik') ?> — <?= APP_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        .ereceipt-wrap {
            max-width: 480px;
            margin: 32px auto;
            padding: 0 16px 40px;
        }
        .ereceipt-header {
            background: linear-gradient(135deg, var(--blue-primary), var(--blue-dark));
            color: #fff;
            border-radius: 18px 18px 0 0;
            padding: 24px;
            text-align: center;
        }
        .ereceipt-body {
            background: #fff;
            border-radius: 0 0 18px 18px;
            padding: 24px;
            box-shadow: var(--shadow-card);
            border: 1px solid var(--border-light);
            border-top: none;
        }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff; }
            .ereceipt-wrap { margin: 0; max-width: 100%; }
            .ereceipt-body { box-shadow: none; }
        }
    </style>
</head>
<body>
<div class="ereceipt-wrap">
    <?php if (!$order): ?>
        <div class="card empty-state">
            <i class="fa-solid fa-file-circle-xmark"></i>
            <h3>Nota Tidak Ditemukan</h3>
            <p style="margin:8px 0 16px;">ID Nota <strong><?= htmlspecialchars($notaId) ?></strong> tidak tersedia di sistem.</p>
            <a href="<?= BASE_URL ?>/home" class="btn btn-primary btn-sm">Kembali ke Beranda</a>
        </div>
    <?php else: ?>
        <?php
        $statuses = DetailPesananModel::STATUS_LIST;
        $currentIdx = array_search($order['status_pesanan'], $statuses, true);
        $layananSub = (float)$order['harga_layanan'] * (float)$order['berat_cucian'];
        $barangSub = (float)$order['harga_satuan'];
        ?>
        <div class="ereceipt-header">
            <div style="font-size:11px; letter-spacing:0.12em; opacity:0.85; font-weight:700; margin-bottom:4px;">NOTA ELEKTRIK RESMI</div>
            <h1 style="font-size:22px; font-weight:800; margin-bottom:4px;"><?= APP_NAME ?></h1>
            <div style="font-size:12px; opacity:0.85;"><?= OUTLET_ADDRESS ?></div>
            <div style="margin-top:14px; display:inline-block; background:rgba(255,255,255,0.18); padding:6px 14px; border-radius:999px; font-weight:700; font-size:14px;">
                <?= htmlspecialchars($order['id_detail_pesanan']) ?>
            </div>
        </div>

        <div class="ereceipt-body">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
                <span class="badge badge-process"><?= htmlspecialchars($order['jenis_order']) ?></span>
                <span class="badge <?= $order['status_pesanan'] === 'Selesai' ? 'badge-done' : 'badge-waiting' ?>">
                    <?= htmlspecialchars($order['status_pesanan']) ?>
                </span>
            </div>

            <div class="cost-box" style="margin-top:0;">
                <div class="cost-row"><span>Tanggal Pesanan</span><strong><?= htmlspecialchars($order['tanggal_pesanan']) ?></strong></div>
                <div class="cost-row"><span>Pelanggan</span><strong><?= htmlspecialchars($order['nama_pengguna']) ?></strong></div>
                <div class="cost-row"><span>No. WhatsApp</span><span><?= htmlspecialchars($order['no_hp_pengguna']) ?></span></div>
                <div class="cost-row" style="margin-bottom:0;"><span>Alamat</span><span style="text-align:right; max-width:60%;"><?= htmlspecialchars($order['alamat_pengguna']) ?></span></div>
            </div>

            <div class="kpi-label" style="margin:14px 0 8px;">Rincian Cucian &amp; Biaya</div>
            <div class="cost-box" style="margin-top:0;">
                <div class="cost-row">
                    <span><?= htmlspecialchars($order['nama_layanan']) ?> (<?= number_format((float)$order['berat_cucian'], 1) ?> Kg &times; Rp <?= number_format((float)$order['harga_layanan'], 0, ',', '.') ?>)</span>
                    <strong>Rp <?= number_format($layananSub, 0, ',', '.') ?></strong>
                </div>
                <div class="cost-row">
                    <span><?= htmlspecialchars($order['nama_barang']) ?></span>
                    <strong>Rp <?= number_format($barangSub, 0, ',', '.') ?></strong>
                </div>
                <div class="cost-total">
                    <span>Total Tagihan</span>
                    <span><?= (float)$order['harga_total'] > 0 ? 'Rp ' . number_format((float)$order['harga_total'], 0, ',', '.') : 'Menunggu Timbang' ?></span>
                </div>
                <div style="margin-top:8px; font-size:12px;">
                    Status Pembayaran:
                    <?php if (!empty($order['id_rekap'])): ?>
                        <strong style="color:var(--success);">LUNAS (<?= htmlspecialchars($order['metode_pembayaran']) ?>)</strong>
                    <?php else: ?>
                        <strong style="color:var(--warning);">Belum Lunas</strong>
                    <?php endif; ?>
                </div>
            </div>

            <div class="kpi-label" style="margin:14px 0 8px;">Status Pengerjaan</div>
            <div class="timeline">
                <?php foreach ($statuses as $idx => $st): ?>
                    <?php $done = ($currentIdx !== false && $idx <= $currentIdx); ?>
                    <div class="timeline-item <?= $done ? 'done' : '' ?>">
                        <div class="timeline-dot">
                            <i class="fa-solid <?= $done ? 'fa-check' : 'fa-circle' ?>" style="font-size:9px;"></i>
                        </div>
                        <div class="fw-bold"><?= htmlspecialchars($st) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="no-print" style="display:flex; gap:10px; margin-top:18px;">
                <button type="button" onclick="window.print()" class="btn btn-primary" style="flex:1;">
                    <i class="fa-solid fa-print"></i> Cetak / PDF
                </button>
                <a href="<?= BASE_URL ?>/home?nota=<?= urlencode($order['id_detail_pesanan']) ?>#lacak-pesanan" class="btn btn-outline" style="flex:1;">
                    <i class="fa-solid fa-arrow-left"></i> Web Publik
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
