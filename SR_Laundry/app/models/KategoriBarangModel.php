<?php
/**
 * Model untuk tabel `kategori_barang`
 */
class KategoriBarangModel
{
    private Database $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getAll(): array
    {
        if (!$this->db->isConnected()) {
            return [];
        }
        $this->db->query("SELECT kb.*, COUNT(dp.id_detail_pesanan) AS total_order
                          FROM kategori_barang kb
                          LEFT JOIN detail_pesanan dp ON dp.id_barang = kb.id_barang
                          GROUP BY kb.id_barang
                          ORDER BY kb.id_barang ASC");
        return $this->db->resultSet();
    }

    public function getById(string $id): array|false
    {
        if (!$this->db->isConnected()) {
            return false;
        }
        $this->db->query("SELECT * FROM kategori_barang WHERE id_barang = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function generateId(): string
    {
        if (!$this->db->isConnected()) {
            return 'B01';
        }
        $this->db->query("SELECT id_barang FROM kategori_barang ORDER BY id_barang DESC LIMIT 1");
        $last = $this->db->single();
        if (!$last) {
            return 'B01';
        }
        $num = (int) preg_replace('/\D/', '', $last['id_barang']);
        return 'B' . str_pad((string)($num + 1), 2, '0', STR_PAD_LEFT);
    }

    public function create(array $data): bool
    {
        $this->db->query("INSERT INTO kategori_barang (id_barang, nama_barang, harga_satuan)
                          VALUES (:id_barang, :nama_barang, :harga_satuan)");
        $this->db->bind(':id_barang', $data['id_barang']);
        $this->db->bind(':nama_barang', $data['nama_barang']);
        $this->db->bind(':harga_satuan', $data['harga_satuan']);
        return $this->db->execute();
    }

    public function update(string $id, array $data): bool
    {
        $this->db->query("UPDATE kategori_barang
                          SET nama_barang = :nama_barang, harga_satuan = :harga_satuan
                          WHERE id_barang = :id");
        $this->db->bind(':id', $id);
        $this->db->bind(':nama_barang', $data['nama_barang']);
        $this->db->bind(':harga_satuan', $data['harga_satuan']);
        return $this->db->execute();
    }

    public function delete(string $id): bool
    {
        $this->db->query("DELETE FROM kategori_barang WHERE id_barang = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
