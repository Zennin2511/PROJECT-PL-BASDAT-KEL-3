<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'SR Laundry') ?> — <?= APP_NAME ?></title>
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
        .public-links {
            display: flex;
            align-items: center;
            gap: 18px;
            font-weight: 600;
            font-size: 13.5px;
            color: var(--text-muted);
        }
        .public-links a:hover { color: var(--blue-primary); }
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
            grid-template-columns: 1.15fr 1fr;
            gap: 24px;
            align-items: start;
        }
        @media (max-width: 900px) {
            .public-grid { grid-template-columns: 1fr; }
            .public-links { display: none; }
        }
    </style>
</head>
<body>

<nav class="public-nav">
    <a href="<?= BASE_URL ?>/home" class="public-brand">
        <div class="brand-icon"><i class="fa-solid fa-soap"></i></div>
        <div>
            <div><?= APP_NAME ?></div>
            <div style="font-size:10px; font-weight:600; color:var(--text-muted); letter-spacing:0.08em;">LAYANAN ANTAR JEMPUT</div>
        </div>
    </a>
    <div class="public-links">
        <a href="#order-jemput">Order Antar Jemput</a>
        <a href="#lacak-pesanan">Lacak Cucian</a>
        <a href="#daftar-tarif">Daftar Tarif</a>
        <?php if (!empty($currentUser) && ($currentUser['role'] ?? '') === 'user'): ?>
            <a href="#riwayat-saya">Pesanan Saya</a>
        <?php endif; ?>
    </div>
    <div style="display:flex; align-items:center; gap:8px;">
        <?php if (empty($currentUser)): ?>
            <a href="<?= BASE_URL ?>/auth/register" class="btn btn-outline btn-sm">Daftar</a>
            <a href="<?= BASE_URL ?>/auth/login" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-right-to-bracket"></i> Masuk
            </a>
        <?php elseif (($currentUser['role'] ?? '') === 'admin'): ?>
            <a href="<?= BASE_URL ?>/dashboard" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-table-cells-large"></i> Dashboard Admin
            </a>
            <a href="<?= BASE_URL ?>/auth/logout" class="btn btn-outline btn-sm" title="Keluar">
                <i class="fa-solid fa-right-from-bracket"></i>
            </a>
        <?php else: ?>
            <span class="date-pill" style="padding:6px 12px;">
                <i class="fa-solid fa-user"></i> <?= htmlspecialchars($currentUser['nama']) ?>
            </span>
            <a href="<?= BASE_URL ?>/auth/logout" class="btn btn-outline btn-sm">
                <i class="fa-solid fa-right-from-bracket"></i> Keluar
            </a>
        <?php endif; ?>
    </div>
</nav>

<div class="public-container">
    <?php if (!empty($dbError)): ?>
        <div class="alert alert-warning">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <div>Database belum terhubung: <?= htmlspecialchars($dbError) ?></div>
        </div>
    <?php endif; ?>

    <?php if (!empty($flash)): ?>
        <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : htmlspecialchars($flash['type']) ?>">
            <i class="fa-solid <?= $flash['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-info' ?>"></i>
            <div><?= htmlspecialchars($flash['message']) ?></div>
        </div>
    <?php endif; ?>

    <!-- Hero Banner -->
    <section class="hero-banner">
        <div>
            <span class="eyebrow-badge"><i class="fa-solid fa-motorcycle"></i> ANTAR JEMPUT BALIKPAPAN UTARA</span>
            <h1 class="banner-title" style="font-size:28px;">Cucian Bersih &amp; Wangi Tanpa Keluar Rumah</h1>
            <p class="banner-subtitle" style="max-width:640px;">
                Ajukan penjemputan cucian secara online, pantau progres cucian Anda dengan ID Nota, dan terima Nota Elektrik resmi langsung ke WhatsApp Anda.
            </p>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="#order-jemput" class="btn" style="background:#fff; color:var(--blue-primary);">
                <i class="fa-solid fa-motorcycle"></i> Pesan Jemput Sekarang
            </a>
            <a href="#lacak-pesanan" class="btn" style="background:rgba(255,255,255,0.18); color:#fff;">
                <i class="fa-solid fa-magnifying-glass"></i> Lacak Nota
            </a>
        </div>
    </section>

    <!-- Main 2-Column: Order Form + Lacak Status -->
    <section class="public-grid">
        <!-- Left: Form Order Antar Jemput -->
        <div class="card" id="order-jemput">
            <div class="card-header">
                <div>
                    <h2 class="card-title" style="font-size:18px;">Form Order Antar Jemput</h2>
                    <p class="card-subtitle">Isi data diri dan alamat penjemputan Anda</p>
                </div>
                <span class="badge badge-process"><i class="fa-solid fa-motorcycle"></i> Antar Jemput</span>
            </div>

            <form action="<?= BASE_URL ?>/home" method="POST" class="form-grid">
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" class="form-control" value="<?= htmlspecialchars($currentUser['nama'] ?? '') ?>" placeholder="Contoh: Budi Santoso" required>
                </div>

                <div class="form-group">
                    <label for="no_hp">No. WhatsApp / HP</label>
                    <input type="text" id="no_hp" name="no_hp" class="form-control" value="<?= htmlspecialchars($currentUser['no_hp'] ?? '') ?>" placeholder="0812xxxxxxxx" required>
                </div>

                <div class="form-group full">
                    <label for="email">Email (Opsional)</label>
                    <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($currentUser['email'] ?? '') ?>" placeholder="email@contoh.com">
                </div>

                <div class="form-group full">
                    <label for="alamat">Alamat Penjemputan Lengkap</label>
                    <textarea id="alamat" name="alamat" rows="2" class="form-control" placeholder="Nama jalan, nomor rumah, patokan..." required><?= htmlspecialchars($currentUser['alamat'] ?? '') ?></textarea>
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
                    <div class="alert alert-info" style="padding:10px 14px; font-size:12.5px;">
                        <i class="fa-solid fa-circle-info"></i>
                        <div>Berat cucian &amp; total biaya akan dihitung setelah cucian diterima &amp; ditimbang. Nota Elektrik akan dikirim ke WhatsApp Anda.</div>
                    </div>
                </div>

                <div class="form-group full">
                    <button type="submit" class="btn btn-primary" style="width:100%; padding:12px;">
                        <i class="fa-solid fa-paper-plane"></i> Kirim Permintaan Penjemputan
                    </button>
                </div>
            </form>
        </div>

        <!-- Right: Lacak Status Pesanan -->
        <div class="card" id="lacak-pesanan">
            <div class="card-header">
                <div>
                    <h2 class="card-title" style="font-size:18px;">Lacak Status Cucian</h2>
                    <p class="card-subtitle">Masukkan ID Nota (contoh: <code>NOTA-2026001</code>)</p>
                </div>
            </div>

            <form action="<?= BASE_URL ?>/home#lacak-pesanan" method="GET" style="display:flex; gap:8px; margin-bottom:16px;">
                <input type="text" name="nota" class="form-control" value="<?= htmlspecialchars($notaQuery) ?>" placeholder="Masukkan ID Nota (NOTA-...)" required>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Cek</button>
            </form>

            <?php if ($trackNotFound): ?>
                <div class="alert alert-danger">
                    <i class="fa-solid fa-circle-xmark"></i>
                    <div>ID Nota <strong><?= htmlspecialchars($notaQuery) ?></strong> tidak ditemukan. Periksa kembali nomor nota Anda.</div>
                </div>
            <?php elseif ($trackedOrder): ?>
                <?php
                $statuses = DetailPesananModel::STATUS_LIST;
                $currentIdx = array_search($trackedOrder['status_pesanan'], $statuses, true);
                ?>
                <div class="cost-box" style="margin-top:0;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                        <strong style="font-size:16px; color:var(--blue-primary);"><?= htmlspecialchars($trackedOrder['id_detail_pesanan']) ?></strong>
                        <span class="badge badge-process"><?= htmlspecialchars($trackedOrder['jenis_order']) ?></span>
                    </div>
                    <div class="cost-row"><span>Pelanggan</span><strong><?= htmlspecialchars($trackedOrder['nama_pengguna']) ?></strong></div>
                    <div class="cost-row"><span>Tanggal Order</span><span><?= htmlspecialchars($trackedOrder['tanggal_pesanan']) ?></span></div>
                    <div class="cost-row"><span>Layanan</span><span><?= htmlspecialchars($trackedOrder['nama_layanan']) ?> (<?= htmlspecialchars($trackedOrder['nama_barang']) ?>)</span></div>
                    <div class="cost-row"><span>Berat Cucian</span><span><?= (float)$trackedOrder['berat_cucian'] > 0 ? number_format((float)$trackedOrder['berat_cucian'], 1) . ' Kg' : 'Menunggu ditimbang' ?></span></div>
                    <div class="cost-total">
                        <span>Total Biaya</span>
                        <span><?= (float)$trackedOrder['harga_total'] > 0 ? 'Rp ' . number_format((float)$trackedOrder['harga_total'], 0, ',', '.') : 'Menunggu ditimbang' ?></span>
                    </div>
                </div>

                <div class="kpi-label" style="margin-bottom:6px;">Progres Cucian Anda</div>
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
                                    <?= $idx === $currentIdx ? 'Status saat ini' : ($done ? 'Selesai' : 'Menunggu') ?>
                                </small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <a href="<?= BASE_URL ?>/home/nota/<?= urlencode($trackedOrder['id_detail_pesanan']) ?>" class="btn btn-primary" style="width:100%;">
                    <i class="fa-solid fa-file-invoice"></i> Buka Nota Elektrik
                </a>
            <?php else: ?>
                <div class="empty-state" style="padding:28px 12px;">
                    <i class="fa-solid fa-receipt"></i>
                    <p>Masukkan ID Nota dari WhatsApp atau struk Anda untuk melihat status proses cucian secara real-time.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php if (!empty($currentUser) && ($currentUser['role'] ?? '') === 'user'): ?>
        <section class="card" id="riwayat-saya">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Riwayat Pesanan Saya</h3>
                    <p class="card-subtitle">Pesanan yang terhubung dengan akun <?= htmlspecialchars($currentUser['email'] ?? $currentUser['nama']) ?></p>
                </div>
            </div>
            <?php if (empty($myOrders)): ?>
                <div class="empty-state" style="padding:20px;">
                    <p>Anda belum memiliki riwayat pesanan.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No. Nota</th>
                                <th>Tanggal</th>
                                <th>Layanan &amp; Barang</th>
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
                                    <td><?= htmlspecialchars($mo['nama_layanan'] . ' • ' . $mo['nama_barang']) ?></td>
                                    <td class="fw-bold"><?= (float)$mo['harga_total'] > 0 ? 'Rp ' . number_format((float)$mo['harga_total'], 0, ',', '.') : 'Menunggu Timbang' ?></td>
                                    <td><span class="badge badge-process"><?= htmlspecialchars($mo['status_pesanan']) ?></span></td>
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
    <?php endif; ?>

    <!-- Daftar Tarif Layanan & Barang -->
    <section class="grid-2" id="daftar-tarif">
        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Daftar Tarif Layanan</h3>
                    <p class="card-subtitle">Tarif dasar per kilogram</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Layanan</th>
                            <th>Harga / Kg</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($layananList as $l): ?>
                            <tr>
                                <td class="fw-bold"><?= htmlspecialchars($l['nama_layanan']) ?></td>
                                <td class="fw-bold" style="color:var(--blue-primary);">Rp <?= number_format((float)$l['harga_layanan'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Kategori Barang</h3>
                    <p class="card-subtitle">Tambahan tarif untuk item khusus</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th>Harga Satuan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($barangList as $b): ?>
                            <tr>
                                <td class="fw-bold"><?= htmlspecialchars($b['nama_barang']) ?></td>
                                <td class="fw-bold" style="color:var(--blue-primary);">
                                    <?= (float)$b['harga_satuan'] > 0 ? 'Rp ' . number_format((float)$b['harga_satuan'], 0, ',', '.') : 'Sesuai Kiloan' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

    <!-- Daftar Tarif Layanan & Barang -->
    <script src="<?= BASE_URL ?>/assets/js/script.js?v=<?= @filemtime(__DIR__ . '/../../../public/assets/js/script.js') ?: '2' ?>"></script>
</body>
</html>
