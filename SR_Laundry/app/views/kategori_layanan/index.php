<?php require __DIR__ . '/../layouts/header.php'; ?>

<!-- Hero Banner sesuai referensi Data master.png -->
<section class="hero-banner">
    <div>
        <span class="eyebrow-badge">OPERASIONAL / DATA MASTER</span>
        <h2 class="banner-title">Kelola data laundry dalam satu tempat</h2>
        <p class="banner-subtitle">Pengaturan tarif kategori layanan (per Kg) dan kategori barang satuan sesuai database <code>sr_laundry</code>.</p>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="<?= BASE_URL ?>/pelanggan" class="btn" style="background:rgba(255,255,255,0.16); color:#fff;">
            <i class="fa-solid fa-users"></i> Data Pelanggan
        </a>
    </div>
</section>

<!-- Tabel Kategori Layanan -->
<section class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">Tabel Kategori Layanan</h3>
            <p class="card-subtitle">Daftar layanan laundry beserta tarif dasarnya (<code>kategori_layanan</code>)</p>
        </div>
        <a href="<?= BASE_URL ?>/layanan/create" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Tambah Layanan</a>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID Layanan</th>
                    <th>Nama Layanan</th>
                    <th>Harga Layanan</th>
                    <th>Total Order</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($layananList as $l): ?>
                    <tr>
                        <td class="fw-bold" style="color:var(--blue-primary);"><?= htmlspecialchars($l['id_layanan']) ?></td>
                        <td class="fw-bold"><?= htmlspecialchars($l['nama_layanan']) ?></td>
                        <td>Rp <?= number_format((float)$l['harga_layanan'], 0, ',', '.') ?> / Kg</td>
                        <td><?= (int)$l['total_order'] ?> pesanan</td>
                        <td style="white-space:nowrap;">
                            <a href="<?= BASE_URL ?>/layanan/edit/<?= urlencode($l['id_layanan']) ?>" class="btn-icon" title="Edit"><i class="fa-solid fa-pen"></i></a>
                            <a href="<?= BASE_URL ?>/layanan/delete/<?= urlencode($l['id_layanan']) ?>"
                               onclick="return confirm('Hapus layanan <?= htmlspecialchars($l['nama_layanan']) ?>?')"
                               class="btn-icon" title="Hapus"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- Tabel Kategori Barang -->
<section class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">Tabel Kategori Barang</h3>
            <p class="card-subtitle">Kategori barang cucian dan harga satuan tambahan (<code>kategori_barang</code>)</p>
        </div>
        <a href="<?= BASE_URL ?>/barang/create" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Tambah Barang</a>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID Barang</th>
                    <th>Nama Barang</th>
                    <th>Harga Satuan</th>
                    <th>Total Order</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($barangList as $b): ?>
                    <tr>
                        <td class="fw-bold" style="color:var(--blue-primary);"><?= htmlspecialchars($b['id_barang']) ?></td>
                        <td class="fw-bold"><?= htmlspecialchars($b['nama_barang']) ?></td>
                        <td>Rp <?= number_format((float)$b['harga_satuan'], 0, ',', '.') ?></td>
                        <td><?= (int)$b['total_order'] ?> pesanan</td>
                        <td style="white-space:nowrap;">
                            <a href="<?= BASE_URL ?>/barang/edit/<?= urlencode($b['id_barang']) ?>" class="btn-icon" title="Edit"><i class="fa-solid fa-pen"></i></a>
                            <a href="<?= BASE_URL ?>/barang/delete/<?= urlencode($b['id_barang']) ?>"
                               onclick="return confirm('Hapus barang <?= htmlspecialchars($b['nama_barang']) ?>?')"
                               class="btn-icon" title="Hapus"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
