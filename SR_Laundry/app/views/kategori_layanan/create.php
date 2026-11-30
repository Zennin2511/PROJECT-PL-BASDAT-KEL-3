<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="card" style="max-width:620px;">
    <div class="card-header">
        <div>
            <h2 class="card-title">Tambah Kategori Layanan</h2>
            <p class="card-subtitle">Tambahkan jenis layanan baru ke tabel <code>kategori_layanan</code></p>
        </div>
        <a href="<?= BASE_URL ?>/layanan" class="btn btn-outline btn-sm"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
    </div>
    <form action="<?= BASE_URL ?>/layanan/create" method="POST" class="form-grid">
        <div class="form-group">
            <label for="id_layanan">ID Layanan</label>
            <input type="text" id="id_layanan" name="id_layanan" class="form-control" value="<?= htmlspecialchars($newId) ?>" required>
        </div>
        <div class="form-group">
            <label for="harga_layanan">Harga Layanan (Rp)</label>
            <input type="number" step="0.01" min="0" id="harga_layanan" name="harga_layanan" class="form-control" placeholder="7000" required>
        </div>
        <div class="form-group full">
            <label for="nama_layanan">Nama Layanan</label>
            <input type="text" id="nama_layanan" name="nama_layanan" class="form-control" placeholder="Contoh: Cuci Setrika" required>
        </div>
        <div class="form-group full" style="display:flex; justify-content:flex-end; gap:10px;">
            <a href="<?= BASE_URL ?>/layanan" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Layanan</button>
        </div>
    </form>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
