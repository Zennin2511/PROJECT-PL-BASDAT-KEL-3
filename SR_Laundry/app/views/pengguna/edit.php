<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="card" style="max-width:720px;">
    <div class="card-header">
        <div>
            <h2 class="card-title">Edit Pelanggan <?= htmlspecialchars($pelanggan['id_pengguna']) ?></h2>
            <p class="card-subtitle">Perbarui informasi kontak pelanggan</p>
        </div>
        <a href="<?= BASE_URL ?>/pelanggan" class="btn btn-outline btn-sm"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
    </div>

    <form action="<?= BASE_URL ?>/pelanggan/edit/<?= urlencode($pelanggan['id_pengguna']) ?>" method="POST" class="form-grid">
        <div class="form-group">
            <label>ID Pengguna</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($pelanggan['id_pengguna']) ?>" disabled>
        </div>
        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" class="form-control" value="<?= htmlspecialchars($pelanggan['nama']) ?>" required>
        </div>
        <div class="form-group">
            <label for="no_hp">No. HP / WhatsApp</label>
            <input type="text" id="no_hp" name="no_hp" class="form-control" value="<?= htmlspecialchars($pelanggan['no_hp']) ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email (Opsional)</label>
            <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($pelanggan['email'] ?? '') ?>">
        </div>
        <div class="form-group full">
            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="2" class="form-control"><?= htmlspecialchars($pelanggan['alamat'] ?? '') ?></textarea>
        </div>
        <div class="form-group full" style="display:flex; justify-content:flex-end; gap:10px;">
            <a href="<?= BASE_URL ?>/pelanggan" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan</button>
        </div>
    </form>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
