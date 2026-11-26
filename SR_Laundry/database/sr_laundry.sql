DROP DATABASE IF EXISTS sr_laundry;
CREATE DATABASE sr_laundry;
USE sr_laundry;

-- 1. Tabel Pengguna
CREATE TABLE pengguna (
    id_pengguna VARCHAR(10) PRIMARY KEY,
    nama VARCHAR(50) NOT NULL,
    no_hp VARCHAR(15) NOT NULL,
    email VARCHAR(50) NULL,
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

-- 4. Tabel Pesanan (Header Nota & Data Antar-Jemput)
CREATE TABLE pesanan (
    id_pesanan VARCHAR(20) PRIMARY KEY, -- Digunakan sebagai ID Nota oleh pelanggan
    id_pengguna VARCHAR(10) NULL,
    tanggal_pesanan DATE NOT NULL,
    nama_pengguna VARCHAR(50) NOT NULL,
    no_hp_pengguna VARCHAR(15) NOT NULL,
    alamat_pengguna TEXT NOT NULL,
    jenis_layanan_order ENUM('Antar Jemput', 'Datang Langsung') NOT NULL DEFAULT 'Antar Jemput',
    harga_total DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    status_pesanan ENUM('Menunggu Penjemputan', 'Ditimbang & Diproses', 'Siap Diantar', 'Selesai') NOT NULL DEFAULT 'Menunggu Penjemputan',
    FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna)
        ON UPDATE CASCADE ON DELETE SET NULL
);

-- 5. Tabel Detail Pesanan (Rincian Layanan, Kategori Barang, Berat, & Subtotal)
CREATE TABLE detail_pesanan (
    id_detail_pesanan VARCHAR(20) PRIMARY KEY,
    id_pesanan VARCHAR(20) NOT NULL,
    id_layanan VARCHAR(10) NOT NULL,
    id_barang VARCHAR(10) NOT NULL,
    berat_cucian DECIMAL(5, 2) NOT NULL DEFAULT 0.00,
    subtotal DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan)
        ON UPDATE CASCADE ON DELETE CASCADE,
    FOREIGN KEY (id_layanan) REFERENCES kategori_layanan(id_layanan)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    FOREIGN KEY (id_barang) REFERENCES kategori_barang(id_barang)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

-- Data Awal Master
INSERT INTO pengguna VALUES
('U01', 'Ami', '081234567890', 'ami@email.com', 'Jl. Sei Wain No. 12, Karang Joang'),
('U02', 'Gesya', '082345678901', 'gesya@email.com', 'Perum Griya Asri Blok B4');

INSERT INTO kategori_layanan VALUES
('L01', 'Cuci Lipat', 5000.00),
('L02', 'Cuci Setrika', 7000.00),
('L03', 'Express', 10000.00);

INSERT INTO kategori_barang VALUES
('B01', 'Pakaian Kiloan', 0.00),
('B02', 'Selimut', 10000.00),
('B03', 'Bed Cover', 20000.00);

-- Data Awal Transaksi (Header Pesanan + Rincian Detail Pesanan)
INSERT INTO pesanan VALUES
('NOTA-2026001', 'U01', '2026-11-26', 'Ami', '081234567890', 'Jl. Sei Wain No. 12, Karang Joang', 'Antar Jemput', 28000.00, 'Siap Diantar'),
('NOTA-2026002', 'U02', '2026-11-26', 'Gesya', '082345678901', 'Perum Griya Asri Blok B4', 'Antar Jemput', 0.00, 'Menunggu Penjemputan');

INSERT INTO detail_pesanan VALUES
('DTL-001', 'NOTA-2026001', 'L02', 'B01', 4.00, 28000.00),
('DTL-002', 'NOTA-2026002', 'L01', 'B02', 0.00, 0.00);