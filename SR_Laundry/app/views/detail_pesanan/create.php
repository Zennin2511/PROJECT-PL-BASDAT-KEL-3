<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="card" style="max-width:860px;">
    <div class="card-header">
        <div>
            <h2 class="card-title">Tambah Pesanan Baru</h2>
            <p class="card-subtitle">Simpan data order baru ke tabel <code>detail_pesanan</code></p>
        </div>
        <a href="<?= BASE_URL ?>/pesanan" class="btn btn-outline btn-sm"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
    </div>

    <form action="<?= BASE_URL ?>/pesanan/create" method="POST" class="form-grid">
        <div class="form-group">
            <label for="id_detail_pesanan">ID Nota</label>
            <input type="text" id="id_detail_pesanan" name="id_detail_pesanan" class="form-control" value="<?= htmlspecialchars($notaId) ?>" required>
        </div>

        <div class="form-group">
            <label for="tanggal_pesanan">Tanggal Pesanan</label>
            <input type="date" id="tanggal_pesanan" name="tanggal_pesanan" class="form-control" value="<?= date('Y-m-d') ?>" required>
        </div>

        <div class="form-group full">
            <label for="id_pengguna">Pilih Pelanggan Terdaftar (Opsional)</label>
            <select id="id_pengguna" name="id_pengguna" class="form-control">
                <option value="">-- Pelanggan Baru / Non-Member --</option>
                <?php foreach ($penggunaList as $p): ?>
                    <option value="<?= htmlspecialchars($p['id_pengguna']) ?>"
                            data-nama="<?= htmlspecialchars($p['nama']) ?>"
                            data-hp="<?= htmlspecialchars($p['no_hp']) ?>"
                            data-alamat="<?= htmlspecialchars($p['alamat'] ?? '') ?>">
                        <?= htmlspecialchars($p['id_pengguna'] . ' - ' . $p['nama'] . ' (' . $p['no_hp'] . ')') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="nama_pengguna">Nama Pelanggan</label>
            <input type="text" id="nama_pengguna" name="nama_pengguna" class="form-control" placeholder="Contoh: Ami" required>
        </div>

        <div class="form-group">
            <label for="no_hp_pengguna">No. HP / WhatsApp</label>
            <input type="text" id="no_hp_pengguna" name="no_hp_pengguna" class="form-control" placeholder="0812xxxxxxxx" required>
        </div>

        <div class="form-group full">
            <label for="alamat_pengguna">Alamat Penjemputan / Pengantaran</label>
            <textarea id="alamat_pengguna" name="alamat_pengguna" rows="2" class="form-control" placeholder="Alamat lengkap pelanggan..." required></textarea>
        </div>

        <div class="form-group">
            <label>Kategori Layanan (bisa lebih dari satu)</label>
            <div class="multi-dropdown" data-placeholder="-- Pilih Layanan --">
                <button type="button" class="multi-dropdown-toggle">
                    <span class="multi-dropdown-text">-- Pilih Layanan --</span>
                    <i class="fa-solid fa-chevron-down" style="font-size:11px; color:var(--text-muted);"></i>
                </button>
                <div class="multi-dropdown-menu">
                    <?php foreach ($layananList as $l): ?>
                        <label class="multi-option">
                            <input type="checkbox" name="id_layanan[]" value="<?= htmlspecialchars($l['id_layanan']) ?>"
                                   data-label="<?= htmlspecialchars($l['nama_layanan']) ?>"
                                   data-harga="<?= (float)$l['harga_layanan'] ?>">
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
                            <input type="checkbox" name="id_barang[]" value="<?= htmlspecialchars($b['id_barang']) ?>"
                                   data-label="<?= htmlspecialchars($b['nama_barang']) ?>"
                                   data-harga="<?= (float)$b['harga_satuan'] ?>">
                            <span><?= htmlspecialchars($b['nama_barang']) ?> (Rp <?= number_format((float)$b['harga_satuan'], 0, ',', '.') ?>)</span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="jenis_order">Jenis Order</label>
            <select id="jenis_order" name="jenis_order" class="form-control">
                <?php foreach ($jenisOrderList as $jo): ?>
                    <option value="<?= htmlspecialchars($jo) ?>"><?= htmlspecialchars($jo) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="status_pesanan">Status Awal</label>
            <select id="status_pesanan" name="status_pesanan" class="form-control">
                <?php foreach ($statusList as $st): ?>
                    <option value="<?= htmlspecialchars($st) ?>"><?= htmlspecialchars($st) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="berat_cucian">Berat Cucian (Kg)</label>
            <input type="number" step="0.01" min="0" id="berat_cucian" name="berat_cucian" class="form-control" value="0.00">
        </div>

        <div class="form-group">
            <label for="harga_total">Harga Total (Rp) <small class="text-muted" id="harga_total_preview"></small></label>
            <input type="number" step="0.01" min="0" id="harga_total" name="harga_total" class="form-control" value="0.00">
        </div>

        <div class="form-group full" style="display:flex; justify-content:flex-end; gap:10px; margin-top:6px;">
            <a href="<?= BASE_URL ?>/pesanan" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Pesanan</button>
        </div>
    </form>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
