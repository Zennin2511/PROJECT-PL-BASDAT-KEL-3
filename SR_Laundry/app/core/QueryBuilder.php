<?php
/**
 * Helper QueryBuilder ringan untuk operasi CRUD dasar
 */
class QueryBuilder
{
    private Database $db;

    public function __construct(?Database $db = null)
    {
        $this->db = $db ?? new Database();
    }

    public function getDb(): Database
    {
        return $this->db;
    }

    public function formatRupiah(float|int|string $amount): string
    {
        return 'Rp ' . number_format((float)$amount, 0, ',', '.');
    }
}
