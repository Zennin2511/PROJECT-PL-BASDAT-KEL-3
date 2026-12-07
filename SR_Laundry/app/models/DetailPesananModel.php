<?php
/**
 * Model untuk tabel `pesanan` (Header Nota) & `detail_pesanan` (Rincian Layanan, Barang, Jenis Order, Berat, Subtotal, Status)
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

        $sql = "SELECT p.*,
                       p.id_pesanan AS id_detail_pesanan,
                       COALESCE(SUM(dp.subtotal_harga), 0) AS harga_total,
                       COALESCE(SUM(dp.subtotal_harga), 0) AS total_harga,
                       COALESCE(SUM(dp.berat_cucian), 0) AS berat_cucian,
                       COALESCE(MAX(dp.jenis_order), 'Antar Jemput') AS jenis_order,
                       COALESCE(MAX(dp.status_pesanan), 'Menunggu Penjemputan') AS status_pesanan,
                       GROUP_CONCAT(DISTINCT kl.nama_layanan ORDER BY dp.id_detail_pesanan SEPARATOR ', ') AS nama_layanan,
                       GROUP_CONCAT(DISTINCT kb.nama_barang ORDER BY dp.id_detail_pesanan SEPARATOR ', ') AS nama_barang,
                       COUNT(dp.id_detail_pesanan) AS jumlah_item,
                       rp.id_rekap, rp.metode_pembayaran, rp.nominal_pendapatan, rp.tanggal_rekap
                FROM pesanan p
                LEFT JOIN detail_pesanan dp ON dp.id_pesanan = p.id_pesanan
                LEFT JOIN kategori_layanan kl ON kl.id_layanan = dp.id_layanan
                LEFT JOIN kategori_barang kb ON kb.id_barang = dp.id_barang
                LEFT JOIN rekap_pendapatan rp ON rp.id_pesanan = p.id_pesanan
                WHERE 1=1";

        $params = [];

        if (!empty($filters['status'])) {
            $sql .= " AND EXISTS (SELECT 1 FROM detail_pesanan dp_st WHERE dp_st.id_pesanan = p.id_pesanan AND dp_st.status_pesanan = :status)";
            $params[':status'] = $filters['status'];
        }
        if (!empty($filters['id_layanan'])) {
            $sql .= " AND EXISTS (SELECT 1 FROM detail_pesanan dp_ly WHERE dp_ly.id_pesanan = p.id_pesanan AND dp_ly.id_layanan = :id_layanan)";
            $params[':id_layanan'] = $filters['id_layanan'];
        }
        if (!empty($filters['jenis_order'])) {
            $sql .= " AND EXISTS (SELECT 1 FROM detail_pesanan dp_jo WHERE dp_jo.id_pesanan = p.id_pesanan AND dp_jo.jenis_order = :jenis_order)";
            $params[':jenis_order'] = $filters['jenis_order'];
        }
        if (!empty($filters['search'])) {
            $sql .= " AND (p.id_pesanan LIKE :search OR p.nama_pengguna LIKE :search OR p.no_hp_pengguna LIKE :search OR kl.nama_layanan LIKE :search OR kb.nama_barang LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        $sql .= " GROUP BY p.id_pesanan, rp.id_rekap
                  ORDER BY p.tanggal_pesanan DESC, p.id_pesanan DESC";

        $this->db->query($sql);
        foreach ($params as $key => $val) {
            $this->db->bind($key, $val);
        }
        return $this->db->resultSet();
    }

    public function getItemsByPesanan(string $idPesanan): array
    {
        if (!$this->db->isConnected()) {
            return [];
        }
        $this->db->query("SELECT dp.*, kl.nama_layanan, kl.harga_layanan, kb.nama_barang, kb.harga_satuan
                          FROM detail_pesanan dp
                          INNER JOIN kategori_layanan kl ON kl.id_layanan = dp.id_layanan
                          INNER JOIN kategori_barang kb ON kb.id_barang = dp.id_barang
                          WHERE dp.id_pesanan = :id_pesanan
                          ORDER BY dp.id_detail_pesanan ASC");
        $this->db->bind(':id_pesanan', $idPesanan);
        return $this->db->resultSet();
    }

    public function getById(string $id): array|false
    {
        if (!$this->db->isConnected()) {
            return false;
        }
        $this->db->query("SELECT p.*,
                                 p.id_pesanan AS id_detail_pesanan,
                                 COALESCE(SUM(dp.subtotal_harga), 0) AS harga_total,
                                 COALESCE(SUM(dp.subtotal_harga), 0) AS total_harga,
                                 COALESCE(SUM(dp.berat_cucian), 0) AS berat_cucian,
                                 COALESCE(MAX(dp.jenis_order), 'Antar Jemput') AS jenis_order,
                                 COALESCE(MAX(dp.status_pesanan), 'Menunggu Penjemputan') AS status_pesanan,
                                 GROUP_CONCAT(DISTINCT kl.nama_layanan ORDER BY dp.id_detail_pesanan SEPARATOR ', ') AS nama_layanan,
                                 GROUP_CONCAT(DISTINCT kb.nama_barang ORDER BY dp.id_detail_pesanan SEPARATOR ', ') AS nama_barang,
                                 rp.id_rekap, rp.metode_pembayaran, rp.nominal_pendapatan, rp.tanggal_rekap, rp.keterangan AS keterangan_rekap
                          FROM pesanan p
                          LEFT JOIN detail_pesanan dp ON dp.id_pesanan = p.id_pesanan
                          LEFT JOIN kategori_layanan kl ON kl.id_layanan = dp.id_layanan
                          LEFT JOIN kategori_barang kb ON kb.id_barang = dp.id_barang
                          LEFT JOIN rekap_pendapatan rp ON rp.id_pesanan = p.id_pesanan
                          WHERE p.id_pesanan = :id
                          GROUP BY p.id_pesanan, rp.id_rekap");
        $this->db->bind(':id', $id);
        $header = $this->db->single();
        if (!$header) {
            return false;
        }
        $header['items'] = $this->getItemsByPesanan($id);
        return $header;
    }

    public function getByPengguna(string $idPengguna, string $noHp = ''): array
    {
        if (!$this->db->isConnected()) {
            return [];
        }
        $this->db->query("SELECT p.*,
                                 p.id_pesanan AS id_detail_pesanan,
                                 COALESCE(SUM(dp.subtotal_harga), 0) AS harga_total,
                                 COALESCE(SUM(dp.berat_cucian), 0) AS berat_cucian,
                                 COALESCE(MAX(dp.jenis_order), 'Antar Jemput') AS jenis_order,
                                 COALESCE(MAX(dp.status_pesanan), 'Menunggu Penjemputan') AS status_pesanan,
                                 GROUP_CONCAT(DISTINCT kl.nama_layanan ORDER BY dp.id_detail_pesanan SEPARATOR ', ') AS nama_layanan,
                                 GROUP_CONCAT(DISTINCT kb.nama_barang ORDER BY dp.id_detail_pesanan SEPARATOR ', ') AS nama_barang,
                                 rp.metode_pembayaran
                          FROM pesanan p
                          LEFT JOIN detail_pesanan dp ON dp.id_pesanan = p.id_pesanan
                          LEFT JOIN kategori_layanan kl ON kl.id_layanan = dp.id_layanan
                          LEFT JOIN kategori_barang kb ON kb.id_barang = dp.id_barang
                          LEFT JOIN rekap_pendapatan rp ON rp.id_pesanan = p.id_pesanan
                          WHERE p.id_pengguna = :id_pengguna OR (:no_hp != '' AND p.no_hp_pengguna = :no_hp_match)
                          GROUP BY p.id_pesanan, rp.id_rekap
                          ORDER BY p.tanggal_pesanan DESC, p.id_pesanan DESC");
        $this->db->bind(':id_pengguna', $idPengguna);
        $this->db->bind(':no_hp', $noHp);
        $this->db->bind(':no_hp_match', $noHp);
        return $this->db->resultSet();
    }

    public function getUnpaidOrders(): array
    {
        if (!$this->db->isConnected()) {
            return [];
        }
        $this->db->query("SELECT p.*,
                                 p.id_pesanan AS id_detail_pesanan,
                                 COALESCE(SUM(dp.subtotal_harga), 0) AS harga_total,
                                 GROUP_CONCAT(DISTINCT kl.nama_layanan ORDER BY dp.id_detail_pesanan SEPARATOR ', ') AS nama_layanan,
                                 GROUP_CONCAT(DISTINCT kb.nama_barang ORDER BY dp.id_detail_pesanan SEPARATOR ', ') AS nama_barang
                          FROM pesanan p
                          LEFT JOIN detail_pesanan dp ON dp.id_pesanan = p.id_pesanan
                          LEFT JOIN kategori_layanan kl ON kl.id_layanan = dp.id_layanan
                          LEFT JOIN kategori_barang kb ON kb.id_barang = dp.id_barang
                          LEFT JOIN rekap_pendapatan rp ON rp.id_pesanan = p.id_pesanan
                          WHERE rp.id_rekap IS NULL
                          GROUP BY p.id_pesanan
                          ORDER BY p.tanggal_pesanan DESC, p.id_pesanan DESC");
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
        $this->db->query("SELECT id_pesanan FROM pesanan
                          WHERE id_pesanan LIKE :prefix
                          ORDER BY id_pesanan DESC LIMIT 1");
        $this->db->bind(':prefix', "NOTA-{$year}%");
        $last = $this->db->single();
        if (!$last) {
            return "NOTA-{$year}001";
        }
        $seq = (int) substr($last['id_pesanan'], -3);
        return "NOTA-{$year}" . str_pad((string)($seq + 1), 3, '0', STR_PAD_LEFT);
    }

    /**
     * Membuat 1 header `pesanan` dan N baris `detail_pesanan`
     */
    public function createWithItems(array $header, array $items): bool
    {
        $this->db->query("INSERT INTO pesanan
            (id_pesanan, id_pengguna, tanggal_pesanan, nama_pengguna, no_hp_pengguna, alamat_pengguna)
            VALUES
            (:id_pesanan, :id_pengguna, :tanggal_pesanan, :nama_pengguna, :no_hp_pengguna, :alamat_pengguna)");

        $this->db->bind(':id_pesanan', $header['id_pesanan']);
        $this->db->bind(':id_pengguna', !empty($header['id_pengguna']) ? $header['id_pengguna'] : null);
        $this->db->bind(':tanggal_pesanan', $header['tanggal_pesanan']);
        $this->db->bind(':nama_pengguna', $header['nama_pengguna']);
        $this->db->bind(':no_hp_pengguna', $header['no_hp_pengguna']);
        $this->db->bind(':alamat_pengguna', $header['alamat_pengguna']);
        $ok = $this->db->execute();

        if (!$ok) {
            return false;
        }

        foreach ($items as $item) {
            $this->db->query("INSERT INTO detail_pesanan
                (id_pesanan, id_layanan, id_barang, jenis_order, berat_cucian, subtotal_harga, status_pesanan)
                VALUES
                (:id_pesanan, :id_layanan, :id_barang, :jenis_order, :berat_cucian, :subtotal_harga, :status_pesanan)");
            $this->db->bind(':id_pesanan', $header['id_pesanan']);
            $this->db->bind(':id_layanan', $item['id_layanan']);
            $this->db->bind(':id_barang', $item['id_barang']);
            $this->db->bind(':jenis_order', $item['jenis_order'] ?? 'Antar Jemput');
            $this->db->bind(':berat_cucian', $item['berat_cucian'] ?? 0);
            $this->db->bind(':subtotal_harga', $item['subtotal_harga'] ?? 0);
            $this->db->bind(':status_pesanan', $item['status_pesanan'] ?? 'Menunggu Penjemputan');
            $this->db->execute();
        }

        return true;
    }

    public function updateWithItems(string $idPesanan, array $header, array $items): bool
    {
        $this->db->query("UPDATE pesanan SET
            id_pengguna = :id_pengguna,
            tanggal_pesanan = :tanggal_pesanan,
            nama_pengguna = :nama_pengguna,
            no_hp_pengguna = :no_hp_pengguna,
            alamat_pengguna = :alamat_pengguna
            WHERE id_pesanan = :id_pesanan");

        $this->db->bind(':id_pesanan', $idPesanan);
        $this->db->bind(':id_pengguna', !empty($header['id_pengguna']) ? $header['id_pengguna'] : null);
        $this->db->bind(':tanggal_pesanan', $header['tanggal_pesanan']);
        $this->db->bind(':nama_pengguna', $header['nama_pengguna']);
        $this->db->bind(':no_hp_pengguna', $header['no_hp_pengguna']);
        $this->db->bind(':alamat_pengguna', $header['alamat_pengguna']);
        $ok = $this->db->execute();

        if (!$ok) {
            return false;
        }

        $this->db->query("DELETE FROM detail_pesanan WHERE id_pesanan = :id_pesanan");
        $this->db->bind(':id_pesanan', $idPesanan);
        $this->db->execute();

        foreach ($items as $item) {
            $this->db->query("INSERT INTO detail_pesanan
                (id_pesanan, id_layanan, id_barang, jenis_order, berat_cucian, subtotal_harga, status_pesanan)
                VALUES
                (:id_pesanan, :id_layanan, :id_barang, :jenis_order, :berat_cucian, :subtotal_harga, :status_pesanan)");
            $this->db->bind(':id_pesanan', $idPesanan);
            $this->db->bind(':id_layanan', $item['id_layanan']);
            $this->db->bind(':id_barang', $item['id_barang']);
            $this->db->bind(':jenis_order', $item['jenis_order'] ?? 'Antar Jemput');
            $this->db->bind(':berat_cucian', $item['berat_cucian'] ?? 0);
            $this->db->bind(':subtotal_harga', $item['subtotal_harga'] ?? 0);
            $this->db->bind(':status_pesanan', $item['status_pesanan'] ?? 'Menunggu Penjemputan');
            $this->db->execute();
        }

        return true;
    }

    public function updateStatus(string $id, string $status): bool
    {
        $this->db->query("UPDATE detail_pesanan SET status_pesanan = :status WHERE id_pesanan = :id");
        $this->db->bind(':status', $status);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function delete(string $id): bool
    {
        $this->db->query("DELETE FROM pesanan WHERE id_pesanan = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
