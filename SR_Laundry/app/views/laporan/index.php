<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="card">
    <div class="card-header">
        <div>
            <h2 class="card-title" style="font-size:20px;">Laporan Ringkas Operasional &amp; Keuangan</h2>
            <p class="card-subtitle">Ringkasan data pesanan dan pemasukan SR Laundry siap cetak</p>
        </div>
        <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-print"></i> Cetak Laporan
        </button>
    </div>

    <div class="kpi-grid" style="margin-bottom:20px;">
        <div class="kpi-card">
            <span class="kpi-label">Total Order</span>
            <div class="kpi-value"><?= (int)$orderSummary['total'] ?></div>
            <div class="kpi-foot"><?= (int)$orderSummary['Selesai'] ?> selesai</div>
        </div>
        <div class="kpi-card">
            <span class="kpi-label">Total Berat</span>
            <div class="kpi-value"><?= number_format((float)$orderSummary['total_berat'], 1, ',', '.') ?> Kg</div>
            <div class="kpi-foot">Seluruh pesanan</div>
        </div>
        <div class="kpi-card">
            <span class="kpi-label">Total Pemasukan</span>
            <div class="kpi-value" style="font-size:20px;">Rp <?= number_format((float)$rekapSummary['total_pendapatan'], 0, ',', '.') ?></div>
            <div class="kpi-foot">CASH + QRIS</div>
        </div>
        <div class="kpi-card">
            <span class="kpi-label">Belum Lunas</span>
            <div class="kpi-value" style="font-size:20px; color:var(--danger);">Rp <?= number_format((float)$orderSummary['piutang'], 0, ',', '.') ?></div>
            <div class="kpi-foot"><?= (int)$orderSummary['belum_lunas'] ?> nota</div>
        </div>
    </div>

    <h3 class="card-title" style="margin-bottom:10px;">Rekap per Kategori Layanan</h3>
    <div class="table-responsive" style="margin-bottom:20px;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Layanan</th>
                    <th>Tarif Dasar</th>
                    <th>Jumlah Order</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($layananList as $l): ?>
                    <tr>
                        <td class="fw-bold"><?= htmlspecialchars($l['id_layanan']) ?></td>
                        <td><?= htmlspecialchars($l['nama_layanan']) ?></td>
                        <td>Rp <?= number_format((float)$l['harga_layanan'], 0, ',', '.') ?></td>
                        <td class="fw-bold"><?= (int)$l['total_order'] ?> order</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <h3 class="card-title" style="margin-bottom:10px;">Daftar Seluruh Pesanan</h3>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No. Nota</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Layanan &amp; Barang</th>
                    <th>Berat</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td class="fw-bold"><?= htmlspecialchars($o['id_detail_pesanan']) ?></td>
                        <td><?= htmlspecialchars($o['tanggal_pesanan']) ?></td>
                        <td><?= htmlspecialchars($o['nama_pengguna']) ?></td>
                        <td><?= htmlspecialchars($o['nama_layanan'] . ' / ' . $o['nama_barang']) ?></td>
                        <td><?= number_format((float)$o['berat_cucian'], 1) ?> Kg</td>
                        <td class="fw-bold">Rp <?= number_format((float)$o['harga_total'], 0, ',', '.') ?></td>
                        <td><?= htmlspecialchars($o['status_pesanan']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
