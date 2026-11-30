<?php
/**
 * Model untuk tabel `detail_pesanan`
 */
class DetailPesananModel
{
    private Database $db;

    public const STATUS_LIST = [
        'Menunggu Penjemputan',
        'Ditimbang & Diproses',
        'Siap Diantar',
        'Selesai',
    ];

    public const JENIS_ORDER_LIST = [
        'Antar Jemput',
        'Datang Langsung',
    ];

    public function __construct()
    {
        $this->db = new Database();
    }

    public function isConnected(): bool
    {
        return $this->db->isConnected();
    }

    public function getConnectionError(): ?string
    {
        return $this->db->getError();
    }

    public function getAll(array $filters = []): array
    {
        if (!$this->db->isConnected()) {
            return [];
        }

        $sql = "SELECT dp.*,
                       kl.nama_layanan, kl.harga_layanan,
                       kb.nama_barang, kb.harga_satuan,
                       rp.id_rekap, rp.metode_pembayaran, rp.nominal_pendapatan, rp.tanggal_rekap
                FROM detail_pesanan dp
                INNER JOIN kategori_layanan kl ON kl.id_layanan = dp.id_layanan
                INNER JOIN kategori_barang kb ON kb.id_barang = dp.id_barang
                LEFT JOIN rekap_pendapatan rp ON rp.id_detail_pesanan = dp.id_detail_pesanan
                WHERE 1=1";

        $params = [];

        if (!empty($filters['status'])) {
            $sql .= " AND dp.status_pesanan = :status";
            $params[':status'] = $filters['status'];
        }
        if (!empty($filters['id_layanan'])) {
            $sql .= " AND dp.id_layanan = :id_layanan";
            $params[':id_layanan'] = $filters['id_layanan'];
        }
        if (!empty($filters['jenis_order'])) {
            $sql .= " AND dp.jenis_order = :jenis_order";
            $params[':jenis_order'] = $filters['jenis_order'];
        }
        if (!empty($filters['search'])) {
            $sql .= " AND (dp.id_detail_pesanan LIKE :search OR dp.nama_pengguna LIKE :search OR dp.no_hp_pengguna LIKE :search OR kl.nama_layanan LIKE :search OR kb.nama_barang LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        $sql .= " ORDER BY dp.tanggal_pesanan DESC, dp.id_detail_pesanan DESC";

        $this->db->query($sql);
        foreach ($params as $key => $val) {
            $this->db->bind($key, $val);
        }
        return $this->db->resultSet();
    }

    public function getById(string $id): array|false
    {
        if (!$this->db->isConnected()) {
            return false;
        }
        $this->db->query("SELECT dp.*,
                                 kl.nama_layanan, kl.harga_layanan,
                                 kb.nama_barang, kb.harga_satuan,
                                 rp.id_rekap, rp.metode_pembayaran, rp.nominal_pendapatan, rp.tanggal_rekap, rp.keterangan AS keterangan_rekap
                          FROM detail_pesanan dp
                          INNER JOIN kategori_layanan kl ON kl.id_layanan = dp.id_layanan
                          INNER JOIN kategori_barang kb ON kb.id_barang = dp.id_barang
                          LEFT JOIN rekap_pendapatan rp ON rp.id_detail_pesanan = dp.id_detail_pesanan
                          WHERE dp.id_detail_pesanan = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getByPengguna(string $idPengguna): array
    {
        if (!$this->db->isConnected()) {
            return [];
        }
        $this->db->query("SELECT dp.*, kl.nama_layanan, kb.nama_barang, rp.metode_pembayaran
                          FROM detail_pesanan dp
                          INNER JOIN kategori_layanan kl ON kl.id_layanan = dp.id_layanan
                          INNER JOIN kategori_barang kb ON kb.id_barang = dp.id_barang
                          LEFT JOIN rekap_pendapatan rp ON rp.id_detail_pesanan = dp.id_detail_pesanan
                          WHERE dp.id_pengguna = :id_pengguna
                          ORDER BY dp.tanggal_pesanan DESC, dp.id_detail_pesanan DESC");
        $this->db->bind(':id_pengguna', $idPengguna);
        return $this->db->resultSet();
    }

    public function getUnpaidOrders(): array
    {
        if (!$this->db->isConnected()) {
            return [];
        }
        $this->db->query("SELECT dp.*, kl.nama_layanan, kb.nama_barang
                          FROM detail_pesanan dp
                          INNER JOIN kategori_layanan kl ON kl.id_layanan = dp.id_layanan
                          INNER JOIN kategori_barang kb ON kb.id_barang = dp.id_barang
                          LEFT JOIN rekap_pendapatan rp ON rp.id_detail_pesanan = dp.id_detail_pesanan
                          WHERE rp.id_rekap IS NULL
                          ORDER BY dp.tanggal_pesanan DESC, dp.id_detail_pesanan DESC");
        return $this->db->resultSet();
    }

    public function getStatusSummary(): array
    {
        $summary = [
            'total' => 0,
            'Menunggu Penjemputan' => 0,
            'Ditimbang & Diproses' => 0,
            'Siap Diantar' => 0,
            'Selesai' => 0,
            'total_berat' => 0.0,
            'antar_jemput' => 0,
            'datang_langsung' => 0,
            'belum_lunas' => 0,
            'piutang' => 0.0,
        ];

        if (!$this->db->isConnected()) {
            return $summary;
        }

        $orders = $this->getAll();
        foreach ($orders as $order) {
            $summary['total']++;
            $status = $order['status_pesanan'];
            if (isset($summary[$status])) {
                $summary[$status]++;
            }
            $summary['total_berat'] += (float)$order['berat_cucian'];
            if ($order['jenis_order'] === 'Antar Jemput') {
                $summary['antar_jemput']++;
            } else {
                $summary['datang_langsung']++;
            }
            if (empty($order['id_rekap'])) {
                $summary['belum_lunas']++;
                $summary['piutang'] += (float)$order['harga_total'];
            }
        }

        return $summary;
    }

    public function generateNotaId(): string
    {
        $year = date('Y');
        if (!$this->db->isConnected()) {
            return "NOTA-{$year}001";
        }
        $this->db->query("SELECT id_detail_pesanan FROM detail_pesanan
                          WHERE id_detail_pesanan LIKE :prefix
                          ORDER BY id_detail_pesanan DESC LIMIT 1");
        $this->db->bind(':prefix', "NOTA-{$year}%");
        $last = $this->db->single();
        if (!$last) {
            return "NOTA-{$year}001";
        }
        $seq = (int) substr($last['id_detail_pesanan'], -3);
        return "NOTA-{$year}" . str_pad((string)($seq + 1), 3, '0', STR_PAD_LEFT);
    }

    public function create(array $data): bool
    {
        $this->db->query("INSERT INTO detail_pesanan
            (id_detail_pesanan, id_pengguna, id_layanan, id_barang, tanggal_pesanan, nama_pengguna, no_hp_pengguna, alamat_pengguna, jenis_order, berat_cucian, harga_total, status_pesanan)
            VALUES
            (:id_detail_pesanan, :id_pengguna, :id_layanan, :id_barang, :tanggal_pesanan, :nama_pengguna, :no_hp_pengguna, :alamat_pengguna, :jenis_order, :berat_cucian, :harga_total, :status_pesanan)");

        $this->db->bind(':id_detail_pesanan', $data['id_detail_pesanan']);
        $this->db->bind(':id_pengguna', !empty($data['id_pengguna']) ? $data['id_pengguna'] : null);
        $this->db->bind(':id_layanan', $data['id_layanan']);
        $this->db->bind(':id_barang', $data['id_barang']);
        $this->db->bind(':tanggal_pesanan', $data['tanggal_pesanan']);
        $this->db->bind(':nama_pengguna', $data['nama_pengguna']);
        $this->db->bind(':no_hp_pengguna', $data['no_hp_pengguna']);
        $this->db->bind(':alamat_pengguna', $data['alamat_pengguna']);
        $this->db->bind(':jenis_order', $data['jenis_order']);
        $this->db->bind(':berat_cucian', $data['berat_cucian']);
        $this->db->bind(':harga_total', $data['harga_total']);
        $this->db->bind(':status_pesanan', $data['status_pesanan']);
        return $this->db->execute();
    }

    public function update(string $id, array $data): bool
    {
        $this->db->query("UPDATE detail_pesanan SET
            id_pengguna = :id_pengguna,
            id_layanan = :id_layanan,
            id_barang = :id_barang,
            tanggal_pesanan = :tanggal_pesanan,
            nama_pengguna = :nama_pengguna,
            no_hp_pengguna = :no_hp_pengguna,
            alamat_pengguna = :alamat_pengguna,
            jenis_order = :jenis_order,
            berat_cucian = :berat_cucian,
            harga_total = :harga_total,
            status_pesanan = :status_pesanan
            WHERE id_detail_pesanan = :id");

        $this->db->bind(':id', $id);
        $this->db->bind(':id_pengguna', !empty($data['id_pengguna']) ? $data['id_pengguna'] : null);
        $this->db->bind(':id_layanan', $data['id_layanan']);
        $this->db->bind(':id_barang', $data['id_barang']);
        $this->db->bind(':tanggal_pesanan', $data['tanggal_pesanan']);
        $this->db->bind(':nama_pengguna', $data['nama_pengguna']);
        $this->db->bind(':no_hp_pengguna', $data['no_hp_pengguna']);
        $this->db->bind(':alamat_pengguna', $data['alamat_pengguna']);
        $this->db->bind(':jenis_order', $data['jenis_order']);
        $this->db->bind(':berat_cucian', $data['berat_cucian']);
        $this->db->bind(':harga_total', $data['harga_total']);
        $this->db->bind(':status_pesanan', $data['status_pesanan']);
        return $this->db->execute();
    }

    public function updateStatus(string $id, string $status): bool
    {
        $this->db->query("UPDATE detail_pesanan SET status_pesanan = :status WHERE id_detail_pesanan = :id");
        $this->db->bind(':status', $status);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function delete(string $id): bool
    {
        $this->db->query("DELETE FROM detail_pesanan WHERE id_detail_pesanan = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
