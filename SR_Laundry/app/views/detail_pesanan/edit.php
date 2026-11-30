<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="card" style="max-width:860px;">
    <div class="card-header">
        <div>
            <h2 class="card-title">Edit Pesanan <?= htmlspecialchars($order['id_detail_pesanan']) ?></h2>
            <p class="card-subtitle">Perbarui timbangan, status cucian, atau data pelanggan</p>
        </div>
        <a href="<?= BASE_URL ?>/pesanan?id=<?= urlencode($order['id_detail_pesanan']) ?>" class="btn btn-outline btn-sm">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="<?= BASE_URL ?>/pesanan/edit/<?= urlencode($order['id_detail_pesanan']) ?>" method="POST" class="form-grid">
        <div class="form-group">
            <label>ID Nota</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($order['id_detail_pesanan']) ?>" disabled>
        </div>

        <div class="form-group">
            <label for="tanggal_pesanan">Tanggal Pesanan</label>
            <input type="date" id="tanggal_pesanan" name="tanggal_pesanan" class="form-control" value="<?= htmlspecialchars($order['tanggal_pesanan']) ?>" required>
        </div>

        <div class="form-group full">
            <label for="id_pengguna">Pelanggan Terdaftar (Opsional)</label>
            <select id="id_pengguna" name="id_pengguna" class="form-control">
                <option value="">-- Non-Member --</option>
                <?php foreach ($penggunaList as $p): ?>
                    <option value="<?= htmlspecialchars($p['id_pengguna']) ?>"
                            <?= $order['id_pengguna'] === $p['id_pengguna'] ? 'selected' : '' ?>
                            data-nama="<?= htmlspecialchars($p['nama']) ?>"
                            data-hp="<?= htmlspecialchars($p['no_hp']) ?>"
                            data-alamat="<?= htmlspecialchars($p['alamat'] ?? '') ?>">
                        <?= htmlspecialchars($p['id_pengguna'] . ' - ' . $p['nama']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="nama_pengguna">Nama Pelanggan</label>
            <input type="text" id="nama_pengguna" name="nama_pengguna" class="form-control" value="<?= htmlspecialchars($order['nama_pengguna']) ?>" required>
        </div>

        <div class="form-group">
            <label for="no_hp_pengguna">No. HP / WhatsApp</label>
            <input type="text" id="no_hp_pengguna" name="no_hp_pengguna" class="form-control" value="<?= htmlspecialchars($order['no_hp_pengguna']) ?>" required>
        </div>

        <div class="form-group full">
            <label for="alamat_pengguna">Alamat</label>
            <textarea id="alamat_pengguna" name="alamat_pengguna" rows="2" class="form-control" required><?= htmlspecialchars($order['alamat_pengguna']) ?></textarea>
        </div>

        <div class="form-group">
            <label for="id_layanan">Kategori Layanan</label>
            <select id="id_layanan" name="id_layanan" class="form-control" required>
                <?php foreach ($layananList as $l): ?>
                    <option value="<?= htmlspecialchars($l['id_layanan']) ?>"
                            data-harga="<?= (float)$l['harga_layanan'] ?>"
                            <?= $order['id_layanan'] === $l['id_layanan'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($l['nama_layanan']) ?> (Rp <?= number_format((float)$l['harga_layanan'], 0, ',', '.') ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="id_barang">Kategori Barang</label>
            <select id="id_barang" name="id_barang" class="form-control" required>
                <?php foreach ($barangList as $b): ?>
                    <option value="<?= htmlspecialchars($b['id_barang']) ?>"
                            data-harga="<?= (float)$b['harga_satuan'] ?>"
                            <?= $order['id_barang'] === $b['id_barang'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($b['nama_barang']) ?> (Rp <?= number_format((float)$b['harga_satuan'], 0, ',', '.') ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="jenis_order">Jenis Order</label>
            <select id="jenis_order" name="jenis_order" class="form-control">
                <?php foreach ($jenisOrderList as $jo): ?>
                    <option value="<?= htmlspecialchars($jo) ?>" <?= $order['jenis_order'] === $jo ? 'selected' : '' ?>>
                        <?= htmlspecialchars($jo) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="status_pesanan">Status Pesanan</label>
            <select id="status_pesanan" name="status_pesanan" class="form-control">
                <?php foreach ($statusList as $st): ?>
                    <option value="<?= htmlspecialchars($st) ?>" <?= $order['status_pesanan'] === $st ? 'selected' : '' ?>>
                        <?= htmlspecialchars($st) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="berat_cucian">Berat Cucian (Kg)</label>
            <input type="number" step="0.01" min="0" id="berat_cucian" name="berat_cucian" class="form-control" value="<?= htmlspecialchars($order['berat_cucian']) ?>">
        </div>

        <div class="form-group">
            <label for="harga_total">Harga Total (Rp) <small class="text-muted" id="harga_total_preview"></small></label>
            <input type="number" step="0.01" min="0" id="harga_total" name="harga_total" class="form-control" value="<?= htmlspecialchars($order['harga_total']) ?>">
        </div>

        <div class="form-group full" style="display:flex; justify-content:flex-end; gap:10px; margin-top:6px;">
            <a href="<?= BASE_URL ?>/pesanan?id=<?= urlencode($order['id_detail_pesanan']) ?>" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan</button>
        </div>
    </form>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
