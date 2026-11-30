<?php
/**
 * Model untuk tabel `rekap_pendapatan`
 */
class RekapPendapatanModel
{
    private Database $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getAll(array $filters = []): array
    {
        if (!$this->db->isConnected()) {
            return [];
        }

        $sql = "SELECT rp.*,
                       dp.nama_pengguna, dp.no_hp_pengguna, dp.berat_cucian, dp.jenis_order, dp.status_pesanan,
                       kl.nama_layanan, kb.nama_barang
                FROM rekap_pendapatan rp
                INNER JOIN detail_pesanan dp ON dp.id_detail_pesanan = rp.id_detail_pesanan
                INNER JOIN kategori_layanan kl ON kl.id_layanan = dp.id_layanan
                INNER JOIN kategori_barang kb ON kb.id_barang = dp.id_barang
                WHERE 1=1";

        $params = [];
        if (!empty($filters['metode'])) {
            $sql .= " AND rp.metode_pembayaran = :metode";
            $params[':metode'] = $filters['metode'];
        }
        if (!empty($filters['periode'])) {
            if ($filters['periode'] === 'today') {
                $sql .= " AND rp.tanggal_rekap = CURDATE()";
            } elseif ($filters['periode'] === '7days') {
                $sql .= " AND rp.tanggal_rekap >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
            } elseif ($filters['periode'] === 'month') {
                $sql .= " AND YEAR(rp.tanggal_rekap) = YEAR(CURDATE()) AND MONTH(rp.tanggal_rekap) = MONTH(CURDATE())";
            }
        }

        $sql .= " ORDER BY rp.tanggal_rekap DESC, rp.id_rekap DESC";

        $this->db->query($sql);
        foreach ($params as $key => $val) {
            $this->db->bind($key, $val);
        }
        return $this->db->resultSet();
    }

    public function getSummary(): array
    {
        $summary = [
            'total_pendapatan' => 0.0,
            'total_cash' => 0.0,
            'total_qris' => 0.0,
            'count_transaksi' => 0,
            'count_cash' => 0,
            'count_qris' => 0,
            'rata_rata' => 0.0,
        ];

        if (!$this->db->isConnected()) {
            return $summary;
        }

        $rows = $this->getAll();
        foreach ($rows as $row) {
            $nominal = (float)$row['nominal_pendapatan'];
            $summary['total_pendapatan'] += $nominal;
            $summary['count_transaksi']++;
            if ($row['metode_pembayaran'] === 'CASH') {
                $summary['total_cash'] += $nominal;
                $summary['count_cash']++;
            } else {
                $summary['total_qris'] += $nominal;
                $summary['count_qris']++;
            }
        }

        if ($summary['count_transaksi'] > 0) {
            $summary['rata_rata'] = $summary['total_pendapatan'] / $summary['count_transaksi'];
        }

        return $summary;
    }

    public function getDailyTrend(): array
    {
        if (!$this->db->isConnected()) {
            return [];
        }
        $this->db->query("SELECT tanggal_rekap, SUM(nominal_pendapatan) AS total
                          FROM rekap_pendapatan
                          GROUP BY tanggal_rekap
                          ORDER BY tanggal_rekap ASC
                          LIMIT 14");
        return $this->db->resultSet();
    }

    public function generateId(): string
    {
        if (!$this->db->isConnected()) {
            return 'RKP-001';
        }
        $this->db->query("SELECT id_rekap FROM rekap_pendapatan ORDER BY id_rekap DESC LIMIT 1");
        $last = $this->db->single();
        if (!$last) {
            return 'RKP-001';
        }
        $num = (int) preg_replace('/\D/', '', $last['id_rekap']);
        return 'RKP-' . str_pad((string)($num + 1), 3, '0', STR_PAD_LEFT);
    }

    public function create(array $data): bool
    {
        $this->db->query("INSERT INTO rekap_pendapatan
            (id_rekap, id_detail_pesanan, tanggal_rekap, metode_pembayaran, nominal_pendapatan, keterangan)
            VALUES
            (:id_rekap, :id_detail_pesanan, :tanggal_rekap, :metode_pembayaran, :nominal_pendapatan, :keterangan)");
        $this->db->bind(':id_rekap', $data['id_rekap']);
        $this->db->bind(':id_detail_pesanan', $data['id_detail_pesanan']);
        $this->db->bind(':tanggal_rekap', $data['tanggal_rekap']);
        $this->db->bind(':metode_pembayaran', $data['metode_pembayaran']);
        $this->db->bind(':nominal_pendapatan', $data['nominal_pendapatan']);
        $this->db->bind(':keterangan', $data['keterangan'] !== '' ? $data['keterangan'] : null);
        return $this->db->execute();
    }

    public function delete(string $id): bool
    {
        $this->db->query("DELETE FROM rekap_pendapatan WHERE id_rekap = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
