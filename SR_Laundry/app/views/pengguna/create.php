<?php require __DIR__ . '/../layouts/header.php'; ?>

<section class="card" style="max-width:720px;">
    <div class="card-header">
        <div>
            <h2 class="card-title">Tambah Pelanggan Baru</h2>
            <p class="card-subtitle">Simpan data pelanggan ke tabel <code>pengguna</code></p>
        </div>
        <a href="<?= BASE_URL ?>/pelanggan" class="btn btn-outline btn-sm"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
    </div>

    <form action="<?= BASE_URL ?>/pelanggan/create" method="POST" class="form-grid">
        <div class="form-group">
            <label for="id_pengguna">ID Pengguna</label>
            <input type="text" id="id_pengguna" name="id_pengguna" class="form-control" value="<?= htmlspecialchars($newId) ?>" required>
        </div>
        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" class="form-control" placeholder="Nama pelanggan" required>
        </div>
        <div class="form-group">
            <label for="no_hp">No. HP / WhatsApp</label>
            <input type="text" id="no_hp" name="no_hp" class="form-control" placeholder="0812xxxxxxxx" required>
        </div>
        <div class="form-group">
            <label for="email">Email (Opsional)</label>
            <input type="email" id="email" name="email" class="form-control" placeholder="email@contoh.com">
        </div>
        <div class="form-group full">
            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="2" class="form-control" placeholder="Alamat lengkap..."></textarea>
        </div>
        <div class="form-group full" style="display:flex; justify-content:flex-end; gap:10px;">
            <a href="<?= BASE_URL ?>/pelanggan" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Pelanggan</button>
        </div>
    </form>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
