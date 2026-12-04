DROP DATABASE IF EXISTS sr_laundry;
CREATE DATABASE sr_laundry;
USE sr_laundry;

-- 1. Tabel Pengguna
CREATE TABLE pengguna (
    id_pengguna VARCHAR(10) PRIMARY KEY,
    nama VARCHAR(50) NOT NULL,
    no_hp VARCHAR(15) NOT NULL,
    email VARCHAR(50) NULL UNIQUE,
    password VARCHAR(255) NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    alamat TEXT NULL
);

-- 2. Tabel Kategori Layanan
CREATE TABLE kategori_layanan (
    id_layanan VARCHAR(10) PRIMARY KEY,
    nama_layanan VARCHAR(30) NOT NULL,
    harga_layanan DECIMAL(10, 2) NOT NULL
);

-- 3. Tabel Kategori Barang
CREATE TABLE kategori_barang (
    id_barang VARCHAR(10) PRIMARY KEY,
    nama_barang VARCHAR(30) NOT NULL,
    harga_satuan DECIMAL(10, 2) NOT NULL
);

-- 4. Tabel Pesanan
--CREATE TABLE pesanan (
    --id_pesanan VARCHAR(20) PRIMARY KEY,
    --id_pengguna VARCHAR, 
    --nama_pengguna VARCHAR(50) --tambahkan tabel pesanan agar pengguna bisa lebih dari 1 layanan
)

-- 5. Tabel Detail Pesanan (Pusat Data Nota, Order Antar-Jemput, Timbangan, & Harga Total)
CREATE TABLE detail_pesanan (
    id_detail_pesanan VARCHAR(20) PRIMARY KEY, -- Berfungsi sebagai ID Nota
    id_pengguna VARCHAR(10) NOT NULL,
    id_layanan VARCHAR(10) NOT NULL,
    id_barang VARCHAR(10) NOT NULL,
    tanggal_pesanan DATE NOT NULL,
    nama_pengguna VARCHAR(50) NOT NULL,
    no_hp_pengguna VARCHAR(15) NOT NULL,
    alamat_pengguna TEXT NOT NULL,
    jenis_order ENUM('Antar Jemput', 'Datang Langsung') NOT NULL DEFAULT 'Antar Jemput',
    berat_cucian DECIMAL(5, 2) NOT NULL DEFAULT 0.00,
    harga_total DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    status_pesanan ENUM('Menunggu Penjemputan', 'Ditimbang & Diproses', 'Siap Diantar', 'Selesai') NOT NULL DEFAULT 'Menunggu Penjemputan',
    FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna)
        ON UPDATE CASCADE ON DELETE SET NULL,
    FOREIGN KEY (id_layanan) REFERENCES kategori_layanan(id_layanan)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    FOREIGN KEY (id_barang) REFERENCES kategori_barang(id_barang)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

-- 6. Tabel Rekap Pendapatan (Mengambil referensi data transaksi dari detail_pesanan)
CREATE TABLE rekap_pendapatan (
    id_rekap VARCHAR(15) PRIMARY KEY,
    id_detail_pesanan VARCHAR(20) NOT NULL UNIQUE,
    tanggal_rekap DATE NOT NULL,
    metode_pembayaran ENUM('CASH', 'QRIS') NOT NULL DEFAULT 'CASH',
    nominal_pendapatan DECIMAL(10, 2) NOT NULL, -- Diambil dari harga_total detail_pesanan
    keterangan VARCHAR(100) NULL,
    FOREIGN KEY (id_detail_pesanan) REFERENCES detail_pesanan(id_detail_pesanan)
        ON UPDATE CASCADE ON DELETE CASCADE
);

-- Data Awal Kategori Layanan & Barang
INSERT INTO kategori_layanan VALUES
('L01', 'Cuci Lipat', 5000.00),
('L02', 'Cuci Setrika', 7000.00),
('L03', 'Express', 10000.00);

INSERT INTO kategori_barang VALUES
('B01', 'Pakaian Kiloan', 0.00),
('B02', 'Selimut', 10000.00),
('B03', 'Bed Cover', 20000.00);

-- Data Awal Pengguna (Admin & User)
-- Password default Admin (admin@srlaundry.com): admin123
-- Password default User (ami@gmail.com): user123
INSERT INTO pengguna (id_pengguna, nama, no_hp, email, password, role, alamat) VALUES
('ADM01', 'Admin Operasional', '081200000001', 'admin@srlaundry.com', '$2y$10$rIhK5jKhpiCBOvhcEjfrjOVG9IkqkMiuTWcQJ2vF4nSF1Ev/RooR6', 'admin', 'Jl. Sei Wain Km. 15, Karang Joang'),
('P001', 'Ami', '081234567890', 'ami@gmail.com', '$2y$10$iwqrjSmb/.qRWbjlXsOcxu9czJ03XpZSDQJYe/kOBq1HYuOMM.qqi', 'user', 'Jl. Sei Wain No. 12, Karang Joang');

-- Data Awal Detail Pesanan & Rekap Pendapatan
INSERT INTO detail_pesanan VALUES
('NOTA-2026001', 'P001', 'L02', 'B01', '2026-11-26', 'Ami', '081234567890', 'Jl. Sei Wain No. 12, Karang Joang', 'Antar Jemput', 4.00, 28000.00, 'Selesai'),
('NOTA-2026002', NULL, 'L01', 'B02', '2026-11-26', 'Gesya', '082345678901', 'Perum Griya Asri Blok B4', 'Antar Jemput', 0.00, 0.00, 'Menunggu Penjemputan');

INSERT INTO rekap_pendapatan VALUES
('RKP-001', 'NOTA-2026001', '2026-11-26', 'QRIS', 28000.00, 'Pelunasan Cucian Kiloan 4 Kg - Ami');

SELECT nama_layanan, harga_layanan
FROM kategori_layanan
ORDER BY harga_layanan DESC;

SELECT no_hp_pengguna, nama_pengguna
FROM detail_pesanan;

SELECT id_detail_pesanan, tanggal_rekap, metode_pembayaran
FROM rekap_pendapatan;

SELECT id_detail_pesanan, nama_pengguna, status_pesanan 
FROM detail_pesanan;

SELECT 
    rp.id_rekap,
    rp.tanggal_rekap,
    dp.nama_pengguna,
    kl.nama_layanan,
    rp.metode_pembayaran,
    rp.nominal_pendapatan
FROM rekap_pendapatan rp
INNER JOIN detail_pesanan dp ON rp.id_detail_pesanan = dp.id_detail_pesanan
INNER JOIN kategori_layanan kl ON dp.id_layanan = kl.id_layanan;

SELECT
    id_detail_pesanan,
    id_pengguna,
    nama_pengguna
FROM detail_pesanan
WHERE nama_pengguna = 'Ami';

SELECT dp.id_detail_pesanan, dp.nama_pengguna, p.email
FROM detail_pesanan dp          -- Tabel Kiri (Semua pesanan wajib tampil)
LEFT JOIN pengguna p            -- Tabel Kanan (Email boleh NULL kalau non-member)
ON dp.id_pengguna = p.id_pengguna;

SELECT dp.id_detail_pesanan, kl.nama_layanan
FROM detail_pesanan dp          -- Tabel Kiri (Baru ada L01 & L02)
RIGHT JOIN kategori_layanan kl  -- Tabel Kanan (Semua layanan L01, L02, L03 wajib tampil)
ON dp.id_layanan = kl.id_layanan;