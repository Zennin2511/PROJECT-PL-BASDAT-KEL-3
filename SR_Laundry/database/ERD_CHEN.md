# ERD Notasi Chen — Database `sr_laundry`

Dokumen ini berisi pemodelan **Entity Relationship Diagram (ERD)** dengan **Notasi Chen** berdasarkan skema pada [sr_laundry.sql](file:///c:/laragon/www/PROJECT-PL-BASDAT-KEL-3/SR_Laundry/database/sr_laundry.sql).

**Keterangan Simbol Notasi Chen:**
- **Persegi Panjang (`[...]`)**: Entitas (*Entity*)
- **Belah Ketupat (`{...}`)**: Relasi (*Relationship*)
- **Elips / Oval (`([...])`)**: Atribut (*Attribute*)
- **Label `PK`**: *Primary Key* (atribut kunci utama)
- **Angka `1` / `N`**: Derajat Kardinalitas (*Cardinality*)

---

## 1. Diagram Utama (Entitas, Relasi & Kardinalitas)

```mermaid
flowchart LR
    E_PENGGUNA["pengguna"]
    E_LAYANAN["kategori_layanan"]
    E_BARANG["kategori_barang"]
    E_DETAIL["detail_pesanan"]
    E_REKAP["rekap_pendapatan"]

    R_MEMBUAT{"melakukan"}
    R_LAYANAN{"menggunakan"}
    R_BARANG{"memilih"}
    R_REKAP{"direkap menjadi"}

    E_PENGGUNA ---|1| R_MEMBUAT ---|N| E_DETAIL
    E_LAYANAN ---|1| R_LAYANAN ---|N| E_DETAIL
    E_BARANG ---|1| R_BARANG ---|N| E_DETAIL
    E_DETAIL ---|1| R_REKAP ---|1| E_REKAP

    classDef entity fill:#dbeafe,stroke:#1d4ed8,stroke-width:2px,color:#0f172a,font-weight:bold;
    classDef relation fill:#fef3c7,stroke:#d97706,stroke-width:2px,color:#0f172a,font-weight:bold;

    class E_PENGGUNA,E_LAYANAN,E_BARANG,E_DETAIL,E_REKAP entity;
    class R_MEMBUAT,R_LAYANAN,R_BARANG,R_REKAP relation;
```

---

## 2. Diagram Chen Lengkap (Beserta Seluruh Atribut)

```mermaid
flowchart TB
    %% ==================== ENTITAS ====================
    E_PENGGUNA["pengguna"]
    E_LAYANAN["kategori_layanan"]
    E_BARANG["kategori_barang"]
    E_DETAIL["detail_pesanan"]
    E_REKAP["rekap_pendapatan"]

    %% ==================== RELASI ====================
    R_MEMBUAT{"melakukan"}
    R_LAYANAN{"menggunakan"}
    R_BARANG{"memilih"}
    R_REKAP{"direkap menjadi"}

    %% ==================== ATRIBUT PENGGUNA ====================
    P_ID(["PK: id_pengguna"])
    P_NAMA(["nama"])
    P_HP(["no_hp"])
    P_EMAIL(["email"])
    P_PASS(["password"])
    P_ROLE(["role"])
    P_ALAMAT(["alamat"])

    P_ID --- E_PENGGUNA
    P_NAMA --- E_PENGGUNA
    P_HP --- E_PENGGUNA
    P_EMAIL --- E_PENGGUNA
    P_PASS --- E_PENGGUNA
    P_ROLE --- E_PENGGUNA
    P_ALAMAT --- E_PENGGUNA

    %% ==================== ATRIBUT KATEGORI LAYANAN ====================
    L_ID(["PK: id_layanan"])
    L_NAMA(["nama_layanan"])
    L_HARGA(["harga_layanan"])

    L_ID --- E_LAYANAN
    L_NAMA --- E_LAYANAN
    L_HARGA --- E_LAYANAN

    %% ==================== ATRIBUT KATEGORI BARANG ====================
    B_ID(["PK: id_barang"])
    B_NAMA(["nama_barang"])
    B_HARGA(["harga_satuan"])

    B_ID --- E_BARANG
    B_NAMA --- E_BARANG
    B_HARGA --- E_BARANG

    %% ==================== ATRIBUT DETAIL PESANAN ====================
    D_ID(["PK: id_detail_pesanan"])
    D_FK_PENGGUNA(["FK: id_pengguna"])
    D_FK_LAYANAN(["FK: id_layanan"])
    D_FK_BARANG(["FK: id_barang"])
    D_TGL(["tanggal_pesanan"])
    D_NAMA(["nama_pengguna"])
    D_HP(["no_hp_pengguna"])
    D_ALAMAT(["alamat_pengguna"])
    D_JENIS(["jenis_order"])
    D_BERAT(["berat_cucian"])
    D_TOTAL(["harga_total"])
    D_STATUS(["status_pesanan"])

    D_ID --- E_DETAIL
    D_FK_PENGGUNA --- E_DETAIL
    D_FK_LAYANAN --- E_DETAIL
    D_FK_BARANG --- E_DETAIL
    D_TGL --- E_DETAIL
    D_NAMA --- E_DETAIL
    D_HP --- E_DETAIL
    D_ALAMAT --- E_DETAIL
    D_JENIS --- E_DETAIL
    D_BERAT --- E_DETAIL
    D_TOTAL --- E_DETAIL
    D_STATUS --- E_DETAIL

    %% ==================== ATRIBUT REKAP PENDAPATAN ====================
    K_ID(["PK: id_rekap"])
    K_FK_DETAIL(["FK: id_detail_pesanan"])
    K_TGL(["tanggal_rekap"])
    K_METODE(["metode_pembayaran"])
    K_NOMINAL(["nominal_pendapatan"])
    K_KET(["keterangan"])

    K_ID --- E_REKAP
    K_FK_DETAIL --- E_REKAP
    K_TGL --- E_REKAP
    K_METODE --- E_REKAP
    K_NOMINAL --- E_REKAP
    K_KET --- E_REKAP

    %% ==================== KONEKSI RELASI & KARDINALITAS ====================
    E_PENGGUNA ---|1| R_MEMBUAT ---|N| E_DETAIL
    E_LAYANAN ---|1| R_LAYANAN ---|N| E_DETAIL
    E_BARANG ---|1| R_BARANG ---|N| E_DETAIL
    E_DETAIL ---|1| R_REKAP ---|1| E_REKAP

    %% ==================== STYLING ====================
    classDef entity fill:#dbeafe,stroke:#1d4ed8,stroke-width:2px,color:#0f172a,font-weight:bold;
    classDef relation fill:#fef3c7,stroke:#d97706,stroke-width:2px,color:#0f172a,font-weight:bold;
    classDef pk fill:#dcfce7,stroke:#15803d,stroke-width:2px,color:#14532d,font-weight:bold;
    classDef fk fill:#f3e8ff,stroke:#7e22ce,stroke-width:2px,stroke-dasharray: 5 3,color:#581c87,font-weight:bold;
    classDef attr fill:#f8fafc,stroke:#64748b,stroke-width:1px,color:#334155;

    class E_PENGGUNA,E_LAYANAN,E_BARANG,E_DETAIL,E_REKAP entity;
    class R_MEMBUAT,R_LAYANAN,R_BARANG,R_REKAP relation;
    class P_ID,L_ID,B_ID,D_ID,K_ID pk;
    class D_FK_PENGGUNA,D_FK_LAYANAN,D_FK_BARANG,K_FK_DETAIL fk;
    class P_NAMA,P_HP,P_EMAIL,P_PASS,P_ROLE,P_ALAMAT,L_NAMA,L_HARGA,B_NAMA,B_HARGA,D_TGL,D_NAMA,D_HP,D_ALAMAT,D_JENIS,D_BERAT,D_TOTAL,D_STATUS,K_TGL,K_METODE,K_NOMINAL,K_KET attr;
```

---

## 3. Penjelasan Kardinalitas & Relasi

| Relasi | Entitas 1 | Kardinalitas | Entitas 2 | Keterangan |
| :--- | :--- | :---: | :--- | :--- |
| **melakukan** | `pengguna` | `1 : N` | `detail_pesanan` | Satu pengguna dapat melakukan banyak pesanan (`id_pengguna` sebagai FK). |
| **menggunakan** | `kategori_layanan` | `1 : N` | `detail_pesanan` | Satu jenis layanan dapat digunakan pada banyak pesanan (`id_layanan` sebagai FK). |
| **memilih** | `kategori_barang` | `1 : N` | `detail_pesanan` | Satu jenis barang dapat dipilih pada banyak pesanan (`id_barang` sebagai FK). |
| **direkap menjadi** | `detail_pesanan` | `1 : 1` | `rekap_pendapatan` | Satu detail pesanan hanya memiliki maksimal satu catatan rekap pendapatan (`id_detail_pesanan` bersifat `UNIQUE` sebagai FK). |

## 4. Daftar Entitas & Atribut

| Entitas | Primary Key (PK) | Foreign Key (FK) | Atribut Lainnya |
| :--- | :--- | :--- | :--- |
| `pengguna` | `id_pengguna` | — | `nama`, `no_hp`, `email` (UNIQUE), `password`, `role`, `alamat` |
| `kategori_layanan` | `id_layanan` | — | `nama_layanan`, `harga_layanan` |
| `kategori_barang` | `id_barang` | — | `nama_barang`, `harga_satuan` |
| `detail_pesanan` | `id_detail_pesanan` | `id_pengguna`, `id_layanan`, `id_barang` | `tanggal_pesanan`, `nama_pengguna`, `no_hp_pengguna`, `alamat_pengguna`, `jenis_order`, `berat_cucian`, `harga_total`, `status_pesanan` |
| `rekap_pendapatan` | `id_rekap` | `id_detail_pesanan` (UNIQUE) | `tanggal_rekap`, `metode_pembayaran`, `nominal_pendapatan`, `keterangan` |
