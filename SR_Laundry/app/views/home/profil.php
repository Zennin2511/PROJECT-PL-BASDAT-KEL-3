<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Profil Pelanggan') ?> — <?= APP_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=<?= @filemtime(__DIR__ . '/../../../public/assets/css/style.css') ?: '2' ?>">
    <style>
        .public-nav {
            background: #fff;
            border-bottom: 1px solid var(--border-light);
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 30;
        }
        .public-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            font-size: 18px;
            color: var(--blue-primary);
        }
        .public-brand .brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--blue-primary);
            color: #fff;
            display: grid;
            place-items: center;
        }
        .public-container {
            max-width: 1180px;
            margin: 0 auto;
            padding: 28px 20px 56px;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        .public-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.95fr;
            gap: 24px;
            align-items: start;
        }
        @media (max-width: 900px) {
            .public-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<nav class="public-nav">
    <a href="<?= BASE_URL ?>/home" class="public-brand">
        <div class="brand-icon"><i class="fa-solid fa-soap"></i></div>
        <div>
            <div><?= APP_NAME ?></div>
            <div style="font-size:10px; font-weight:600; color:var(--text-muted); letter-spacing:0.08em;">PORTAL PELANGGAN</div>
        </div>
    </a>
    <div style="display:flex; align-items:center; gap:10px;">
        <a href="<?= BASE_URL ?>/home" class="btn btn-outline btn-sm"><i class="fa-solid fa-house"></i> Beranda</a>
        <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
            <a href="<?= BASE_URL ?>/dashboard" class="btn btn-primary btn-sm">Dashboard Admin</a>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>/auth/logout" class="btn btn-danger-soft btn-sm">
            <i class="fa-solid fa-right-from-bracket"></i> Keluar
        </a>
    </div>
</nav>

<div class="public-container">
    <?php if (!empty($flash)): ?>
        <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : htmlspecialchars($flash['type']) ?>">
            <i class="fa-solid <?= $flash['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-info' ?>"></i>
            <div><?= htmlspecialchars($flash['message']) ?></div>
        </div>
    <?php endif; ?>

    <!-- Profil Pengguna & Statistik -->
    <section class="hero-banner">
        <div style="display:flex; align-items:center; gap:16px;">
            <div class="avatar-circle" style="width:56px; height:56px; font-size:20px; background:rgba(255,255,255,0.2); color:#fff;">
                <?= strtoupper(substr($currentUser['nama'] ?? 'U', 0, 2)) ?>
            </div>
            <div>
                <span class="eyebrow-badge">PROFIL PELANGGAN &bull; <?= htmlspecialchars($currentUser['id_pengguna'] ?? '-') ?></span>
                <h1 class="banner-title" style="font-size:24px;">Halo, <?= htmlspecialchars($currentUser['nama'] ?? '') ?>!</h1>
                <p class="banner-subtitle">
                    <i class="fa-solid fa-envelope"></i> <?= htmlspecialchars($currentUser['email'] ?? '-') ?> &bull;
                    <i class="fa-solid fa-phone"></i> <?= htmlspecialchars($currentUser['no_hp'] ?? '-') ?> &bull;
                    <i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($currentUser['alamat'] ?? '-') ?>
                </p>
            </div>
        </div>
        <div style="display:flex; gap:14px; flex-wrap:wrap;">
            <div style="background:rgba(255,255,255,0.16); padding:10px 16px; border-radius:12px; text-align:center;">
                <div style="font-size:11px; opacity:0.85;">Total Order</div>
                <strong style="font-size:18px;"><?= (int)$stats['total_order'] ?></strong>
            </div>
            <div style="background:rgba(255,255,255,0.16); padding:10px 16px; border-radius:12px; text-align:center;">
                <div style="font-size:11px; opacity:0.85;">Total Berat</div>
                <strong style="font-size:18px;"><?= number_format((float)$stats['total_berat'], 1, ',', '.') ?> Kg</strong>
            </div>
            <div style="background:rgba(255,255,255,0.16); padding:10px 16px; border-radius:12px; text-align:center;">
                <div style="font-size:11px; opacity:0.85;">Total Transaksi</div>
                <strong style="font-size:18px;">Rp <?= number_format((float)$stats['total_belanja'], 0, ',', '.') ?></strong>
            </div>
        </div>
    </section>

    <!-- Order Antar Jemput + Lacak Status -->
    <section class="public-grid">
        <div class="card" id="order-jemput">
            <div class="card-header">
                <div>
                    <h2 class="card-title" style="font-size:18px;">Form Order Antar Jemput</h2>
                    <p class="card-subtitle">Ajukan penjemputan cucian baru ke alamat Anda</p>
                </div>
                <span class="badge badge-process"><i class="fa-solid fa-motorcycle"></i> Antar Jemput</span>
            </div>

            <form action="<?= BASE_URL ?>/home/profil" method="POST" class="form-grid">
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" class="form-control" value="<?= htmlspecialchars($currentUser['nama'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="no_hp">No. WhatsApp / HP</label>
                    <input type="text" id="no_hp" name="no_hp" class="form-control" value="<?= htmlspecialchars($currentUser['no_hp'] ?? '') ?>" required>
                </div>
                <div class="form-group full">
                    <label for="alamat">Alamat Penjemputan</label>
                    <textarea id="alamat" name="alamat" rows="2" class="form-control" required><?= htmlspecialchars($currentUser['alamat'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label>Pilih Layanan (bisa lebih dari satu)</label>
                    <div class="multi-dropdown" data-placeholder="-- Pilih Layanan --">
                        <button type="button" class="multi-dropdown-toggle">
                            <span class="multi-dropdown-text">-- Pilih Layanan --</span>
                            <i class="fa-solid fa-chevron-down" style="font-size:11px; color:var(--text-muted);"></i>
                        </button>
                        <div class="multi-dropdown-menu">
                            <?php foreach ($layananList as $l): ?>
                                <label class="multi-option">
                                    <input type="checkbox" name="id_layanan[]" value="<?= htmlspecialchars($l['id_layanan']) ?>" data-label="<?= htmlspecialchars($l['nama_layanan']) ?>">
                                    <span><?= htmlspecialchars($l['nama_layanan']) ?> (Rp <?= number_format((float)$l['harga_layanan'], 0, ',', '.') ?>/Kg)</span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Kategori Barang (bisa lebih dari satu)</label>
                    <div class="multi-dropdown" data-placeholder="-- Pilih Barang --">
                        <button type="button" class="multi-dropdown-toggle">
                            <span class="multi-dropdown-text">-- Pilih Barang --</span>
                            <i class="fa-solid fa-chevron-down" style="font-size:11px; color:var(--text-muted);"></i>
                        </button>
                        <div class="multi-dropdown-menu">
                            <?php foreach ($barangList as $b): ?>
                                <label class="multi-option">
                                    <input type="checkbox" name="id_barang[]" value="<?= htmlspecialchars($b['id_barang']) ?>" data-label="<?= htmlspecialchars($b['nama_barang']) ?>">
                                    <span>
                                        <?= htmlspecialchars($b['nama_barang']) ?>
                                        <?= (float)$b['harga_satuan'] > 0 ? '(+Rp ' . number_format((float)$b['harga_satuan'], 0, ',', '.') . ')' : '' ?>
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="form-group full">
                    <button type="submit" class="btn btn-primary" style="width:100%; padding:12px;">
                        <i class="fa-solid fa-paper-plane"></i> Kirim Permintaan Penjemputan
                    </button>
                </div>
            </form>
        </div>

        <div class="card" id="lacak-pesanan">
            <div class="card-header">
                <div>
                    <h2 class="card-title" style="font-size:18px;">Lacak Status Cucian</h2>
                    <p class="card-subtitle">Masukkan ID Nota dari WhatsApp Anda</p>
                </div>
            </div>
            <form action="<?= BASE_URL ?>/home/profil#lacak-pesanan" method="GET" style="display:flex; gap:8px; margin-bottom:16px;">
                <input type="text" name="nota" class="form-control" value="<?= htmlspecialchars($notaQuery) ?>" placeholder="Contoh: NOTA-2026001" required>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Cek</button>
            </form>

            <?php if ($trackNotFound): ?>
                <div class="alert alert-danger">
                    <i class="fa-solid fa-circle-xmark"></i>
                    <div>ID Nota <strong><?= htmlspecialchars($notaQuery) ?></strong> tidak ditemukan.</div>
                </div>
            <?php elseif ($trackedOrder): ?>
                <?php
                $statuses = DetailPesananModel::STATUS_LIST;
                $currentIdx = array_search($trackedOrder['status_pesanan'], $statuses, true);
                ?>
                <div class="cost-box" style="margin-top:0;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:6px;">
                        <strong style="color:var(--blue-primary);"><?= htmlspecialchars($trackedOrder['id_detail_pesanan']) ?></strong>
                        <span class="badge badge-process"><?= htmlspecialchars($trackedOrder['status_pesanan']) ?></span>
                    </div>
                    <div class="cost-row"><span>Layanan</span><span><?= htmlspecialchars($trackedOrder['nama_layanan']) ?></span></div>
                    <div class="cost-row"><span>Barang</span><span><?= htmlspecialchars($trackedOrder['nama_barang']) ?></span></div>
                    <div class="cost-total">
                        <span>Total</span>
                        <span><?= (float)$trackedOrder['harga_total'] > 0 ? 'Rp ' . number_format((float)$trackedOrder['harga_total'], 0, ',', '.') : 'Menunggu Timbang' ?></span>
                    </div>
                </div>
                <a href="<?= BASE_URL ?>/home/nota/<?= urlencode($trackedOrder['id_detail_pesanan']) ?>" class="btn btn-primary" style="width:100%;">
                    <i class="fa-solid fa-file-invoice"></i> Buka Nota Elektrik
                </a>
            <?php else: ?>
                <div class="empty-state" style="padding:24px 10px;">
                    <i class="fa-solid fa-receipt"></i>
                    <p>Cek progres cucian Anda secara real-time dengan memasukkan nomor nota.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Riwayat Pencucian Saya -->
    <section class="card" id="riwayat-saya">
        <div class="card-header">
            <div>
                <h3 class="card-title">Riwayat Pencucian Saya</h3>
                <p class="card-subtitle">Seluruh riwayat pesanan cucian atas nama <?= htmlspecialchars($currentUser['nama'] ?? '') ?></p>
            </div>
        </div>
        <?php if (empty($myOrders)): ?>
            <div class="empty-state" style="padding:24px;">
                <i class="fa-solid fa-basket-shopping"></i>
                <p>Anda belum memiliki riwayat pencucian. Silakan ajukan penjemputan di form di atas.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No. Nota</th>
                            <th>Tanggal</th>
                            <th>Layanan &amp; Barang</th>
                            <th>Jenis Order</th>
                            <th>Berat</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Nota Elektrik</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($myOrders as $mo): ?>
                            <tr>
                                <td class="fw-bold" style="color:var(--blue-primary);"><?= htmlspecialchars($mo['id_detail_pesanan']) ?></td>
                                <td><?= htmlspecialchars($mo['tanggal_pesanan']) ?></td>
                                <td><?= htmlspecialchars(($mo['nama_layanan'] ?: '-') . ' • ' . ($mo['nama_barang'] ?: '-')) ?></td>
                                <td><?= htmlspecialchars($mo['jenis_order']) ?></td>
                                <td><?= (float)$mo['berat_cucian'] > 0 ? number_format((float)$mo['berat_cucian'], 1) . ' Kg' : '-' ?></td>
                                <td class="fw-bold"><?= (float)$mo['harga_total'] > 0 ? 'Rp ' . number_format((float)$mo['harga_total'], 0, ',', '.') : 'Menunggu Timbang' ?></td>
                                <td>
                                    <span class="badge <?= $mo['status_pesanan'] === 'Selesai' ? 'badge-done' : 'badge-process' ?>">
                                        <?= htmlspecialchars($mo['status_pesanan']) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= BASE_URL ?>/home/nota/<?= urlencode($mo['id_detail_pesanan']) ?>" class="btn btn-outline btn-sm">
                                        <i class="fa-solid fa-file-invoice"></i> Buka Nota
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>

<script src="<?= BASE_URL ?>/assets/js/script.js?v=<?= @filemtime(__DIR__ . '/../../../public/assets/js/script.js') ?: '2' ?>"></script>
</body>
</html>
