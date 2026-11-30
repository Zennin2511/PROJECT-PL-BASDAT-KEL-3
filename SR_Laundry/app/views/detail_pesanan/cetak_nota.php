<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota <?= htmlspecialchars($order['id_detail_pesanan']) ?> — <?= APP_NAME ?></title>
    <style>
        body { font-family: 'Courier New', monospace; background: #f4f7fe; padding: 24px; color: #111; }
        .nota-box { max-width: 380px; margin: 0 auto; background: #fff; padding: 22px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .center { text-align: center; }
        .line { border-top: 1px dashed #999; margin: 12px 0; }
        .row { display: flex; justify-content: space-between; margin-bottom: 6px; font-size: 13px; }
        .total { font-size: 16px; font-weight: bold; }
        .actions { text-align: center; margin-top: 18px; }
        .btn { padding: 8px 16px; border: none; border-radius: 6px; background: #0F47E3; color: #fff; cursor: pointer; font-family: sans-serif; font-weight: 600; }
        @media print {
            body { background: #fff; padding: 0; }
            .nota-box { box-shadow: none; max-width: 100%; }
            .actions { display: none; }
        }
    </style>
</head>
<body>
<div class="nota-box">
    <div class="center">
        <h2 style="margin:0;"><?= APP_NAME ?></h2>
        <small><?= OUTLET_ADDRESS ?></small>
    </div>
    <div class="line"></div>
    <div class="row"><span>No. Nota</span><strong><?= htmlspecialchars($order['id_detail_pesanan']) ?></strong></div>
    <div class="row"><span>Tanggal</span><span><?= htmlspecialchars($order['tanggal_pesanan']) ?></span></div>
    <div class="row"><span>Pelanggan</span><span><?= htmlspecialchars($order['nama_pengguna']) ?></span></div>
    <div class="row"><span>No. HP</span><span><?= htmlspecialchars($order['no_hp_pengguna']) ?></span></div>
    <div class="row"><span>Jenis Order</span><span><?= htmlspecialchars($order['jenis_order']) ?></span></div>
    <div class="line"></div>
    <div class="row">
        <span><?= htmlspecialchars($order['nama_layanan']) ?> (<?= number_format((float)$order['berat_cucian'], 1) ?> Kg)</span>
        <span>Rp <?= number_format((float)$order['harga_layanan'] * (float)$order['berat_cucian'], 0, ',', '.') ?></span>
    </div>
    <div class="row">
        <span><?= htmlspecialchars($order['nama_barang']) ?></span>
        <span>Rp <?= number_format((float)$order['harga_satuan'], 0, ',', '.') ?></span>
    </div>
    <div class="line"></div>
    <div class="row total">
        <span>TOTAL</span>
        <span>Rp <?= number_format((float)$order['harga_total'], 0, ',', '.') ?></span>
    </div>
    <div class="row">
        <span>Status</span>
        <span><?= htmlspecialchars($order['status_pesanan']) ?></span>
    </div>
    <div class="row">
        <span>Pembayaran</span>
        <span><?= !empty($order['id_rekap']) ? 'LUNAS (' . htmlspecialchars($order['metode_pembayaran']) . ')' : 'BELUM LUNAS' ?></span>
    </div>
    <div class="line"></div>
    <div class="center"><small>Terima kasih telah menggunakan jasa <?= APP_NAME ?></small></div>
    <div class="actions">
        <button class="btn" onclick="window.print()">Cetak Nota</button>
    </div>
</div>
</body>
</html>
