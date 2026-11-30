<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="card" style="max-width:720px;">
    <div class="card-header">
        <div>
            <h2 class="card-title">Catat Pembayaran / Rekap Pendapatan</h2>
            <p class="card-subtitle">Hubungkan nota dari <code>detail_pesanan</code> ke tabel <code>rekap_pendapatan</code></p>
        </div>
        <a href="<?= BASE_URL ?>/rekap" class="btn btn-outline btn-sm"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
    </div>

    <?php if (empty($unpaidOrders)): ?>
        <div class="empty-state">
            <i class="fa-solid fa-circle-check"></i>
            <p>Semua nota pesanan sudah tercatat lunas di rekap pendapatan.</p>
        </div>
    <?php else: ?>
        <form action="<?= BASE_URL ?>/rekap/create" method="POST" class="form-grid">
            <div class="form-group">
                <label for="id_rekap">ID Rekap</label>
                <input type="text" id="id_rekap" name="id_rekap" class="form-control" value="<?= htmlspecialchars($newId) ?>" required>
            </div>

            <div class="form-group">
                <label for="tanggal_rekap">Tanggal Rekap</label>
                <input type="date" id="tanggal_rekap" name="tanggal_rekap" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="form-group full">
                <label for="rekap_id_detail_pesanan">Pilih Nota Pesanan (Belum Lunas)</label>
                <select id="rekap_id_detail_pesanan" name="id_detail_pesanan" class="form-control" required>
                    <option value="">-- Pilih Nota --</option>
                    <?php
                    $selectedTotal = '0';
                    foreach ($unpaidOrders as $uo):
                        $isSel = ($preselectedNota === $uo['id_detail_pesanan']);
                        if ($isSel) {
                            $selectedTotal = $uo['harga_total'];
                        }
                    ?>
                        <option value="<?= htmlspecialchars($uo['id_detail_pesanan']) ?>"
                                data-total="<?= htmlspecialchars($uo['harga_total']) ?>"
                                <?= $isSel ? 'selected' : '' ?>>
                            <?= htmlspecialchars($uo['id_detail_pesanan'] . ' - ' . $uo['nama_pengguna'] . ' (' . $uo['nama_layanan'] . ' - Rp ' . number_format((float)$uo['harga_total'], 0, ',', '.') . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="metode_pembayaran">Metode Pembayaran</label>
                <select id="metode_pembayaran" name="metode_pembayaran" class="form-control" required>
                    <?php foreach (($metodeList ?? ['CASH', 'QRIS']) as $m): ?>
                        <option value="<?= htmlspecialchars($m) ?>"><?= htmlspecialchars($m) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="nominal_pendapatan">Nominal Pendapatan (Rp)</label>
                <input type="number" step="0.01" min="0" id="nominal_pendapatan" name="nominal_pendapatan" class="form-control" value="<?= htmlspecialchars($selectedTotal) ?>" required>
            </div>

            <div class="form-group full">
                <label for="keterangan">Keterangan (Opsional)</label>
                <input type="text" id="keterangan" name="keterangan" class="form-control" placeholder="Contoh: Pelunasan Cucian Kiloan">
            </div>

            <div class="form-group full" style="display:flex; justify-content:flex-end; gap:10px;">
                <a href="<?= BASE_URL ?>/rekap" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Rekap</button>
            </div>
        </form>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
