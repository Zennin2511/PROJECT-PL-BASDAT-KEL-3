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
        html { scroll-behavior: smooth; }
        .public-nav {
            background: rgba(255,255,255,0.96);
            backdrop-filter: blur(8px);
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
            gap: 22px;
            font-weight: 600;
            font-size: 13.5px;
            color: var(--text-muted);
        }
        .public-links a:hover { color: var(--blue-primary); }
        .landing-wrap {
            max-width: 1180px;
            margin: 0 auto;
            padding: 28px 20px 64px;
            display: flex;
            flex-direction: column;
            gap: 40px;
        }
        .hero-wash {
            background: linear-gradient(135deg, #0932A8 0%, #0F47E3 55%, #2563EB 100%);
            color: #fff;
            border-radius: 24px;
            padding: 46px 40px;
            display: grid;
            grid-template-columns: 1.3fr 0.9fr;
            gap: 28px;
            align-items: center;
            box-shadow: 0 20px 44px rgba(15, 71, 227, 0.22);
        }
        .hero-highlight-box {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 18px;
            padding: 22px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .hero-highlight-item {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13.5px;
        }
        .hero-highlight-item i {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: rgba(255,255,255,0.18);
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }
        .section-head {
            text-align: center;
            max-width: 620px;
            margin: 0 auto 20px;
        }
        .section-head h2 { font-size: 24px; font-weight: 800; margin-bottom: 6px; }
        .section-head p { color: var(--text-muted); font-size: 14px; }
        @media (max-width: 900px) {
            .hero-wash { grid-template-columns: 1fr; padding: 32px 24px; }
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
            <div style="font-size:10px; font-weight:600; color:var(--text-muted); letter-spacing:0.08em;">BALIKPAPAN LAUNDRY</div>
        </div>
    </a>

    <div class="public-links">
        <a href="#beranda">Beranda</a>
        <a href="#keunggulan">Keunggulan</a>
        <a href="#layanan-tarif">Layanan &amp; Tarif</a>
        <a href="#cara-kerja">Cara Kerja</a>
        <a href="#kontak">Kontak</a>
    </div>

    <div style="display:flex; align-items:center; gap:8px;">
        <?php if (empty($currentUser)): ?>
            <a href="<?= BASE_URL ?>/auth/login" class="btn btn-outline btn-sm">Masuk</a>
            <a href="<?= BASE_URL ?>/home/profil" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-motorcycle"></i> Pesan Antar Jemput
            </a>
        <?php elseif (($currentUser['role'] ?? '') === 'admin'): ?>
            <a href="<?= BASE_URL ?>/dashboard" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-table-cells-large"></i> Dashboard Admin
            </a>
        <?php else: ?>
            <a href="<?= BASE_URL ?>/home/profil" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-user"></i> Profil &amp; Pesan (<?= htmlspecialchars($currentUser['nama']) ?>)
            </a>
        <?php endif; ?>
    </div>
</nav>

<main class="landing-wrap" id="beranda">
    <?php if (!empty($flash)): ?>
        <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : htmlspecialchars($flash['type']) ?>">
            <i class="fa-solid <?= $flash['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-info' ?>"></i>
            <div><?= htmlspecialchars($flash['message']) ?></div>
        </div>
    <?php endif; ?>

    <!-- Hero Section -->
    <section class="hero-wash">
        <div>
            <span class="eyebrow-badge" style="background:rgba(255,255,255,0.18); color:#fff;">
                <i class="fa-solid fa-sparkles"></i> LAUNDRY TERPERCAYA BALIKPAPAN UTARA
            </span>
            <h1 style="font-size:34px; font-weight:800; line-height:1.2; margin-bottom:12px;">
                Cucian Bersih, Wangi &amp; Antar Jemput Cepat Tanpa Ribet
            </h1>
            <p style="font-size:15px; opacity:0.9; margin-bottom:24px; max-width:540px;">
                Solusi laundry harian, selimut, hingga bed cover untuk area Karang Joang &amp; Balikpapan. Ajukan penjemputan dari rumah dan pantau progres cucian Anda lewat akun pelanggan.
            </p>
            <div style="display:flex; gap:12px; flex-wrap:wrap;">
                <a href="<?= BASE_URL ?>/home/profil" class="btn" style="background:#fff; color:var(--blue-primary); padding:12px 20px;">
                    <i class="fa-solid fa-motorcycle"></i> Pesan Antar Jemput
                </a>
                <a href="#layanan-tarif" class="btn" style="background:rgba(255,255,255,0.18); color:#fff; padding:12px 20px;">
                    <i class="fa-solid fa-tags"></i> Lihat Daftar Harga
                </a>
            </div>
        </div>

        <div class="hero-highlight-box">
            <div class="hero-highlight-item">
                <i class="fa-solid fa-motorcycle"></i>
                <div>
                    <strong>Layanan Antar Jemput</strong>
                    <div style="font-size:12px; opacity:0.85;">Kurir menjemput &amp; mengantar langsung ke alamat Anda</div>
                </div>
            </div>
            <div class="hero-highlight-item">
                <i class="fa-solid fa-scale-balanced"></i>
                <div>
                    <strong>Timbangan Transparan</strong>
                    <div style="font-size:12px; opacity:0.85;">Dihitung akurat setelah cucian diterima di outlet</div>
                </div>
            </div>
            <div class="hero-highlight-item">
                <i class="fa-brands fa-whatsapp"></i>
                <div>
                    <strong>Nota Elektrik via WhatsApp</strong>
                    <div style="font-size:12px; opacity:0.85;">Nota resmi &amp; link pelacakan dikirim ke WhatsApp Anda</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Keunggulan -->
    <section id="keunggulan">
        <div class="section-head">
            <h2>Mengapa Memilih <?= APP_NAME ?>?</h2>
            <p>Kami menjaga kualitas kebersihan dan ketepatan waktu di setiap proses pencucian.</p>
        </div>
        <div class="kpi-grid">
            <div class="kpi-card">
                <div class="kpi-icon"><i class="fa-solid fa-soap"></i></div>
                <div class="fw-bold" style="font-size:15px;">Bersih &amp; Higienis</div>
                <p class="card-subtitle">Pakaian dicuci terpisah per pelanggan dengan deterjen berkualitas.</p>
            </div>
            <div class="kpi-card">
                <div class="kpi-icon"><i class="fa-solid fa-wind"></i></div>
                <div class="fw-bold" style="font-size:15px;">Wangi Tahan Lama</div>
                <p class="card-subtitle">Parfum grade laundry premium yang lembut dan segar seharian.</p>
            </div>
            <div class="kpi-card">
                <div class="kpi-icon"><i class="fa-solid fa-bolt"></i></div>
                <div class="fw-bold" style="font-size:15px;">Tersedia Paket Express</div>
                <p class="card-subtitle">Butuh cepat? Pilih layanan Express sesuai kebutuhan Anda.</p>
            </div>
            <div class="kpi-card">
                <div class="kpi-icon"><i class="fa-solid fa-file-invoice"></i></div>
                <div class="fw-bold" style="font-size:15px;">Riwayat &amp; Nota Digital</div>
                <p class="card-subtitle">Pantau seluruh riwayat pencucian langsung dari profil akun Anda.</p>
            </div>
        </div>
    </section>

    <!-- Layanan & Daftar Harga -->
    <section id="layanan-tarif">
        <div class="section-head">
            <h2>Layanan &amp; Daftar Tarif</h2>
            <p>Pilih kombinasi layanan dan kategori barang sesuai kebutuhan cucian Anda.</p>
        </div>
        <div class="grid-2">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3 class="card-title">Kategori Layanan</h3>
                        <p class="card-subtitle">Tarif dasar per kilogram</p>
                    </div>
                    <i class="fa-solid fa-layer-group" style="color:var(--blue-primary); font-size:18px;"></i>
                </div>
                <table class="data-table">
                    <thead>
                        <tr><th>Nama Layanan</th><th>Harga / Kg</th></tr>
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

            <div class="card">
                <div class="card-header">
                    <div>
                        <h3 class="card-title">Kategori Barang</h3>
                        <p class="card-subtitle">Pakaian kiloan maupun item satuan</p>
                    </div>
                    <i class="fa-solid fa-basket-shopping" style="color:var(--blue-primary); font-size:18px;"></i>
                </div>
                <table class="data-table">
                    <thead>
                        <tr><th>Nama Barang</th><th>Harga Satuan</th></tr>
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

    <!-- Cara Kerja -->
    <section id="cara-kerja" class="card">
        <div class="section-head" style="margin-bottom:16px;">
            <h2>Cara Pesan Antar Jemput</h2>
            <p>Cukup 4 langkah mudah untuk menikmati layanan antar jemput SR Laundry.</p>
        </div>
        <div class="cycle-grid">
            <div class="cycle-step active">
                <div class="cycle-step-head"><span>LANGKAH 01</span><span class="cycle-count">Login</span></div>
                <div class="cycle-name">Masuk / Daftar Akun</div>
                <p style="font-size:12px; opacity:0.9;">Login terlebih dahulu agar alamat &amp; riwayat pencucian Anda tercatat rapi.</p>
            </div>
            <div class="cycle-step">
                <div class="cycle-step-head"><span>LANGKAH 02</span><span class="cycle-count">Order</span></div>
                <div class="cycle-name">Ajukan Penjemputan</div>
                <p class="card-subtitle">Pilih layanan &amp; kategori barang melalui form antar jemput di profil Anda.</p>
            </div>
            <div class="cycle-step">
                <div class="cycle-step-head"><span>LANGKAH 03</span><span class="cycle-count">Nota WA</span></div>
                <div class="cycle-name">Ditimbang &amp; Diproses</div>
                <p class="card-subtitle">Setelah cucian diterima, Admin mengirim Nota Elektrik ke WhatsApp Anda.</p>
            </div>
            <div class="cycle-step">
                <div class="cycle-step-head"><span>LANGKAH 04</span><span class="cycle-count">Selesai</span></div>
                <div class="cycle-name">Diantar Kembali</div>
                <p class="card-subtitle">Cucian bersih, rapi, dan wangi diantar langsung ke rumah Anda.</p>
            </div>
        </div>
        <div style="text-align:center; margin-top:22px;">
            <a href="<?= BASE_URL ?>/home/profil" class="btn btn-primary" style="padding:12px 26px;">
                <i class="fa-solid fa-motorcycle"></i> Mulai Pesan Antar Jemput
            </a>
        </div>
    </section>

    <!-- Footer / Kontak -->
    <footer id="kontak" class="card" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
        <div>
            <div class="fw-bold" style="font-size:16px; color:var(--blue-primary);"><?= OUTLET_NAME ?></div>
            <div class="card-subtitle"><?= OUTLET_ADDRESS ?> &bull; Buka Setiap Hari 07.00 – 21.00 WITA</div>
        </div>
        <div style="display:flex; gap:10px;">
            <a href="<?= BASE_URL ?>/auth/login" class="btn btn-outline btn-sm">Login Pelanggan</a>
            <a href="<?= BASE_URL ?>/auth/register" class="btn btn-primary btn-sm">Daftar Akun</a>
        </div>
    </footer>
</main>

</body>
</html>
