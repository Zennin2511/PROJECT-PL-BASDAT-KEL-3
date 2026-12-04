<?php
/**
 * Model untuk tabel `pengguna`
 */
class PenggunaModel
{
    private Database $db;

    public function __construct()
    {
        $this->db = new Database();
        $this->ensureAuthColumns();
    }

    private function ensureAuthColumns(): void
    {
        if (!$this->db->isConnected()) {
            return;
        }
        try {
            $col = $this->db->query("SHOW COLUMNS FROM pengguna LIKE 'password'")->single();
            if (!$col) {
                $this->db->query("ALTER TABLE pengguna
                    ADD COLUMN password VARCHAR(255) NULL AFTER email,
                    ADD COLUMN role ENUM('admin', 'user') NOT NULL DEFAULT 'user' AFTER password")->execute();

                $adminHash = password_hash('admin123', PASSWORD_DEFAULT);
                $this->db->query("INSERT IGNORE INTO pengguna (id_pengguna, nama, no_hp, email, password, role, alamat)
                    VALUES ('ADM01', 'Admin Operasional', '081200000001', 'admin@srlaundry.com', :pwd, 'admin', 'Jl. Sei Wain Km. 15, Karang Joang')")
                    ->bind(':pwd', $adminHash)
                    ->execute();
            }
        } catch (Throwable $e) {
            // Abaikan jika tabel belum tersedia
        }
    }

    public function isConnected(): bool
    {
        return $this->db->isConnected();
    }

    public function getAll(string $search = ''): array
    {
        if (!$this->db->isConnected()) {
            return [];
        }

        $sql = "SELECT p.*,
                       COUNT(DISTINCT ps.id_pesanan) AS total_transaksi,
                       COALESCE(SUM(dp.berat_cucian), 0) AS total_berat,
                       COALESCE(SUM(dp.subtotal_harga), 0) AS total_belanja,
                       MAX(ps.tanggal_pesanan) AS terakhir_order
                FROM pengguna p
                LEFT JOIN pesanan ps ON ps.id_pengguna = p.id_pengguna
                LEFT JOIN detail_pesanan dp ON dp.id_pesanan = ps.id_pesanan
                WHERE p.role = 'user'";

        if ($search !== '') {
            $sql .= " AND (p.nama LIKE :q OR p.no_hp LIKE :q OR p.id_pengguna LIKE :q OR p.alamat LIKE :q)";
        }

        $sql .= " GROUP BY p.id_pengguna ORDER BY p.id_pengguna DESC";

        $this->db->query($sql);
        if ($search !== '') {
            $this->db->bind(':q', '%' . $search . '%');
        }
        return $this->db->resultSet();
    }

    public function getById(string $id): array|false
    {
        if (!$this->db->isConnected()) {
            return false;
        }
        $this->db->query("SELECT * FROM pengguna WHERE id_pengguna = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function findByPhone(string $noHp): array|false
    {
        if (!$this->db->isConnected()) {
            return false;
        }
        $this->db->query("SELECT * FROM pengguna WHERE no_hp = :no_hp LIMIT 1");
        $this->db->bind(':no_hp', $noHp);
        return $this->db->single();
    }

    public function findByEmail(string $email): array|false
    {
        if (!$this->db->isConnected()) {
            return false;
        }
        $this->db->query("SELECT * FROM pengguna WHERE email = :email LIMIT 1");
        $this->db->bind(':email', $email);
        return $this->db->single();
    }

    public function generateId(): string
    {
        if (!$this->db->isConnected()) {
            return 'P001';
        }
        $this->db->query("SELECT id_pengguna FROM pengguna WHERE id_pengguna LIKE 'P%' ORDER BY id_pengguna DESC LIMIT 1");
        $last = $this->db->single();
        if (!$last) {
            return 'P001';
        }
        $num = (int) preg_replace('/\D/', '', $last['id_pengguna']);
        return 'P' . str_pad((string)($num + 1), 3, '0', STR_PAD_LEFT);
    }

    public function create(array $data): bool
    {
        $this->db->query("INSERT INTO pengguna (id_pengguna, nama, no_hp, email, password, role, alamat)
                          VALUES (:id_pengguna, :nama, :no_hp, :email, :password, :role, :alamat)");
        $this->db->bind(':id_pengguna', $data['id_pengguna']);
        $this->db->bind(':nama', $data['nama']);
        $this->db->bind(':no_hp', $data['no_hp']);
        $this->db->bind(':email', ($data['email'] ?? '') !== '' ? $data['email'] : null);
        $this->db->bind(':password', !empty($data['password']) ? $data['password'] : null);
        $this->db->bind(':role', $data['role'] ?? 'user');
        $this->db->bind(':alamat', ($data['alamat'] ?? '') !== '' ? $data['alamat'] : null);
        return $this->db->execute();
    }

    public function update(string $id, array $data): bool
    {
        $this->db->query("UPDATE pengguna
                          SET nama = :nama, no_hp = :no_hp, email = :email, alamat = :alamat
                          WHERE id_pengguna = :id");
        $this->db->bind(':id', $id);
        $this->db->bind(':nama', $data['nama']);
        $this->db->bind(':no_hp', $data['no_hp']);
        $this->db->bind(':email', $data['email'] !== '' ? $data['email'] : null);
        $this->db->bind(':alamat', $data['alamat'] !== '' ? $data['alamat'] : null);
        return $this->db->execute();
    }

    public function delete(string $id): bool
    {
        $this->db->query("DELETE FROM pengguna WHERE id_pengguna = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
