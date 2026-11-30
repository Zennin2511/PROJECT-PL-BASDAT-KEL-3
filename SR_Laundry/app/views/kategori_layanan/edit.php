<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="card" style="max-width:620px;">
    <div class="card-header">
        <div>
            <h2 class="card-title">Edit Kategori Layanan <?= htmlspecialchars($layanan['id_layanan']) ?></h2>
            <p class="card-subtitle">Perbarui nama atau tarif layanan</p>
        </div>
        <a href="<?= BASE_URL ?>/layanan" class="btn btn-outline btn-sm"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
    </div>
    <form action="<?= BASE_URL ?>/layanan/edit/<?= urlencode($layanan['id_layanan']) ?>" method="POST" class="form-grid">
        <div class="form-group">
            <label>ID Layanan</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($layanan['id_layanan']) ?>" disabled>
        </div>
        <div class="form-group">
            <label for="harga_layanan">Harga Layanan (Rp)</label>
            <input type="number" step="0.01" min="0" id="harga_layanan" name="harga_layanan" class="form-control" value="<?= htmlspecialchars($layanan['harga_layanan']) ?>" required>
        </div>
        <div class="form-group full">
            <label for="nama_layanan">Nama Layanan</label>
            <input type="text" id="nama_layanan" name="nama_layanan" class="form-control" value="<?= htmlspecialchars($layanan['nama_layanan']) ?>" required>
        </div>
        <div class="form-group full" style="display:flex; justify-content:flex-end; gap:10px;">
            <a href="<?= BASE_URL ?>/layanan" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan</button>
        </div>
    </form>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
