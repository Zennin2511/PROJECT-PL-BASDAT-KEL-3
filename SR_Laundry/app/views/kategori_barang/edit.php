<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="card" style="max-width:620px;">
    <div class="card-header">
        <div>
            <h2 class="card-title">Edit Kategori Barang <?= htmlspecialchars($barang['id_barang']) ?></h2>
            <p class="card-subtitle">Perbarui nama atau harga satuan barang</p>
        </div>
        <a href="<?= BASE_URL ?>/layanan" class="btn btn-outline btn-sm"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
    </div>
    <form action="<?= BASE_URL ?>/barang/edit/<?= urlencode($barang['id_barang']) ?>" method="POST" class="form-grid">
        <div class="form-group">
            <label>ID Barang</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($barang['id_barang']) ?>" disabled>
        </div>
        <div class="form-group">
            <label for="harga_satuan">Harga Satuan (Rp)</label>
            <input type="number" step="0.01" min="0" id="harga_satuan" name="harga_satuan" class="form-control" value="<?= htmlspecialchars($barang['harga_satuan']) ?>" required>
        </div>
        <div class="form-group full">
            <label for="nama_barang">Nama Barang</label>
            <input type="text" id="nama_barang" name="nama_barang" class="form-control" value="<?= htmlspecialchars($barang['nama_barang']) ?>" required>
        </div>
        <div class="form-group full" style="display:flex; justify-content:flex-end; gap:10px;">
            <a href="<?= BASE_URL ?>/layanan" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan</button>
        </div>
    </form>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
