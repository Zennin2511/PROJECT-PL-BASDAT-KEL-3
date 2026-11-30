<?php
/**
 * Model untuk tabel `kategori_layanan`
 */
class KategoriLayananModel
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
        $this->db->query("SELECT kl.*, COUNT(dp.id_detail_pesanan) AS total_order
                          FROM kategori_layanan kl
                          LEFT JOIN detail_pesanan dp ON dp.id_layanan = kl.id_layanan
                          GROUP BY kl.id_layanan
                          ORDER BY kl.id_layanan ASC");
        return $this->db->resultSet();
    }

    public function getById(string $id): array|false
    {
        if (!$this->db->isConnected()) {
            return false;
        }
        $this->db->query("SELECT * FROM kategori_layanan WHERE id_layanan = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function generateId(): string
    {
        if (!$this->db->isConnected()) {
            return 'L01';
        }
        $this->db->query("SELECT id_layanan FROM kategori_layanan ORDER BY id_layanan DESC LIMIT 1");
        $last = $this->db->single();
        if (!$last) {
            return 'L01';
        }
        $num = (int) preg_replace('/\D/', '', $last['id_layanan']);
        return 'L' . str_pad((string)($num + 1), 2, '0', STR_PAD_LEFT);
    }

    public function create(array $data): bool
    {
        $this->db->query("INSERT INTO kategori_layanan (id_layanan, nama_layanan, harga_layanan)
                          VALUES (:id_layanan, :nama_layanan, :harga_layanan)");
        $this->db->bind(':id_layanan', $data['id_layanan']);
        $this->db->bind(':nama_layanan', $data['nama_layanan']);
        $this->db->bind(':harga_layanan', $data['harga_layanan']);
        return $this->db->execute();
    }

    public function update(string $id, array $data): bool
    {
        $this->db->query("UPDATE kategori_layanan
                          SET nama_layanan = :nama_layanan, harga_layanan = :harga_layanan
                          WHERE id_layanan = :id");
        $this->db->bind(':id', $id);
        $this->db->bind(':nama_layanan', $data['nama_layanan']);
        $this->db->bind(':harga_layanan', $data['harga_layanan']);
        return $this->db->execute();
    }

    public function delete(string $id): bool
    {
        $this->db->query("DELETE FROM kategori_layanan WHERE id_layanan = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
