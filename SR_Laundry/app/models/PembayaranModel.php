<?php
/**
 * Model helper kalkulasi & metode pembayaran (CASH / QRIS sesuai sr_laundry.sql)
 */
class PembayaranModel
{
    public const METODE = ['CASH', 'QRIS'];

    public function hitungTotal(float $hargaLayanan, float $beratCucian, float $hargaBarang): float
    {
        return max(0.0, ($hargaLayanan * $beratCucian) + $hargaBarang);
    }
}
