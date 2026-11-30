<?php require __DIR__ . '/../layouts/header.php'; ?>

<!-- Blue Hero Banner -->
<section class="hero-banner">
    <div>
        <span class="eyebrow-badge"><i class="fa-solid fa-users"></i> CRM &amp; DATA PELANGGAN</span>
        <h2 class="banner-title">Database Pelanggan &amp; Riwayat Transaksi</h2>
        <p class="banner-subtitle">Kelola profil pelanggan terpadu dan pantau akumulasi berat cucian serta riwayat nota dari tabel <code>pengguna</code>.</p>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="<?= BASE_URL ?>/pelanggan/create" class="btn" style="background:#fff; color:var(--blue-primary);">
            <i class="fa-solid fa-user-plus"></i> + Tambah Pelanggan Baru
        </a>
    </div>
</section>

<!-- 4 KPI Cards -->
<section class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Pelanggan Terdaftar</span>
            <div class="kpi-icon"><i class="fa-solid fa-address-book"></i></div>
        </div>
        <div class="kpi-value"><?= (int)$stats['total_pelanggan'] ?></div>
        <div class="kpi-foot">Total data di tabel pengguna</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Total Transaksi Member</span>
            <div class="kpi-icon"><i class="fa-solid fa-receipt"></i></div>
        </div>
        <div class="kpi-value"><?= (int)$stats['total_transaksi'] ?></div>
        <div class="kpi-foot">Nota terhubung ke pelanggan</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Akumulasi Berat</span>
            <div class="kpi-icon"><i class="fa-solid fa-weight-hanging"></i></div>
        </div>
        <div class="kpi-value"><?= number_format((float)$stats['total_berat'], 1, ',', '.') ?> <small style="font-size:14px;">Kg</small></div>
        <div class="kpi-foot">Total berat cucian member</div>
    </div>
    <div class="kpi-card">
        <div class="kpi-top">
            <span class="kpi-label">Total Belanja Member</span>
            <div class="kpi-icon"><i class="fa-solid fa-coins"></i></div>
        </div>
        <div class="kpi-value">Rp <?= number_format((float)$stats['total_belanja'], 0, ',', '.') ?></div>
        <div class="kpi-foot">Akumulasi nilai order</div>
    </div>
</section>

<!-- Table + Quick Inspector -->
<section class="grid-inspector">
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">Daftar Pelanggan</h3>
                <p class="card-subtitle">Klik baris pelanggan untuk melihat riwayat transaksi</p>
            </div>
            <form action="<?= BASE_URL ?>/pelanggan" method="GET" style="display:flex; gap:8px;">
                <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" class="form-control" placeholder="Cari nama, HP, ID...">
                <button type="submit" class="btn btn-outline"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
        </div>

        <?php if (empty($penggunaList)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-users-slash"></i>
                <p>Belum ada data pelanggan di tabel <code>pengguna</code>.</p>
                <a href="<?= BASE_URL ?>/pelanggan/create" class="btn btn-primary btn-sm" style="margin-top:10px;">Tambah Pelanggan Pertama</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Pelanggan</th>
                            <th>Kontak &amp; Alamat</th>
                            <th>Akumulasi Cucian</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($penggunaList as $p): ?>
                            <?php
                            $isSelected = ($selectedCustomer && $selectedCustomer['id_pengguna'] === $p['id_pengguna']);
                            $parts = preg_split('/\s+/', trim($p['nama']));
                            $initials = strtoupper(substr($parts[0] ?? 'P', 0, 1) . substr($parts[1] ?? '', 0, 1));
                            ?>
                            <tr class="selectable-row <?= $isSelected ? 'selected-row' : '' ?>"
                                onclick="window.location='<?= BASE_URL ?>/pelanggan?id=<?= urlencode($p['id_pengguna']) ?>'">
                                <td>
                                    <div style="display:flex; align-items:center; gap:10px;">
                                        <div class="avatar-circle" style="<?= $isSelected ? 'background:rgba(255,255,255,0.2);color:#fff;' : '' ?>">
                                            <?= htmlspecialchars($initials) ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold"><?= htmlspecialchars($p['nama']) ?></div>
                                            <small class="text-muted"><?= htmlspecialchars($p['id_pengguna']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div><?= htmlspecialchars($p['no_hp']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($p['email'] ?? '-') ?> &bull; <?= htmlspecialchars($p['alamat'] ?? '-') ?></small>
                                </td>
                                <td>
                                    <div class="fw-bold"><?= (int)$p['total_transaksi'] ?> Transaksi</div>
                                    <small class="text-muted"><?= number_format((float)$p['total_berat'], 1) ?> Kg &bull; Rp <?= number_format((float)$p['total_belanja'], 0, ',', '.') ?></small>
                                </td>
                                <td onclick="event.stopPropagation();" style="white-space:nowrap;">
                                    <a href="<?= BASE_URL ?>/pelanggan/edit/<?= urlencode($p['id_pengguna']) ?>" class="btn-icon" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                    <a href="<?= BASE_URL ?>/pelanggan/delete/<?= urlencode($p['id_pengguna']) ?>"
                                       onclick="return confirm('Hapus pelanggan <?= htmlspecialchars($p['nama']) ?>?')"
                                       class="btn-icon" title="Hapus"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Quick Inspector -->
    <aside class="card inspector-card">
        <div class="card-header">
            <div>
                <h3 class="card-title"><i class="fa-solid fa-bolt" style="color:var(--blue-primary)"></i> Quick Inspector</h3>
                <p class="card-subtitle">Riwayat pesanan pelanggan terpilih</p>
            </div>
        </div>

        <?php if (!$selectedCustomer): ?>
            <div class="empty-state">
                <i class="fa-regular fa-user"></i>
                <p>Pilih pelanggan untuk melihat riwayat transaksi.</p>
            </div>
        <?php else: ?>
            <div class="cost-box" style="margin-top:0;">
                <div class="fw-bold" style="font-size:16px;"><?= htmlspecialchars($selectedCustomer['nama']) ?></div>
                <small class="text-muted"><?= htmlspecialchars($selectedCustomer['id_pengguna']) ?> &bull; <?= htmlspecialchars($selectedCustomer['no_hp']) ?></small>
                <div style="margin-top:6px; font-size:12.5px;"><?= htmlspecialchars($selectedCustomer['alamat'] ?? 'Alamat belum diisi') ?></div>
            </div>

            <div class="kpi-label" style="margin:12px 0 8px;">Riwayat Transaksi (<?= count($customerOrders) ?>)</div>
            <?php if (empty($customerOrders)): ?>
                <p class="card-subtitle">Pelanggan ini belum memiliki pesanan terhubung.</p>
            <?php else: ?>
                <div class="timeline">
                    <?php foreach ($customerOrders as $co): ?>
                        <a href="<?= BASE_URL ?>/pesanan?id=<?= urlencode($co['id_detail_pesanan']) ?>" class="legend-item" style="display:block;">
                            <div style="display:flex; justify-content:space-between;">
                                <strong><?= htmlspecialchars($co['id_detail_pesanan']) ?></strong>
                                <strong>Rp <?= number_format((float)$co['harga_total'], 0, ',', '.') ?></strong>
                            </div>
                            <small class="text-muted">
                                <?= htmlspecialchars($co['tanggal_pesanan']) ?> &bull; <?= htmlspecialchars($co['nama_layanan']) ?> &bull; <?= htmlspecialchars($co['status_pesanan']) ?>
                            </small>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </aside>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
