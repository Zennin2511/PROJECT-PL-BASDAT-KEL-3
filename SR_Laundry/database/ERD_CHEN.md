# ERD Notasi Chen — Database `sr_laundry`

Dokumen ini berisi pemodelan **Entity Relationship Diagram (ERD)** dengan **Notasi Chen** berdasarkan skema DDL terbaru pada [sr_laundry.sql](file:///c:/laragon/www/PROJECT-PL-BASDAT-KEL-3/SR_Laundry/database/sr_laundry.sql) (6 entitas dan 5 relasi).

**Keterangan Simbol Notasi Chen:**
- **Persegi Panjang (`[...]`)**: Entitas (*Entity*)
- **Belah Ketupat (`{...}`)**: Relasi (*Relationship*)
- **Elips / Oval (`([...])`)**: Atribut (*Attribute*)
- **Label `PK`**: *Primary Key* (atribut kunci utama)
- **Label `FK`**: *Foreign Key* (atribut kunci tamu)
- **Angka `1` / `N`**: Derajat Kardinalitas (*Cardinality*)

---

## 1. Diagram Utama (Entitas, Relasi & Kardinalitas)

```mermaid
flowchart LR
    E_PENGGUNA["pengguna"]
    E_PESANAN["pesanan"]
    E_DETAIL["detail_pesanan"]
    E_LAYANAN["kategori_layanan"]
    E_BARANG["kategori_barang"]
    E_REKAP["rekap_pendapatan"]

    R_MELAKUKAN{"melakukan"}
    R_MEMILIKI{"memiliki"}
    R_MENGGUNAKAN{"menggunakan"}
    R_MEMILIH{"memilih"}
    R_REKAP{"direkap menjadi"}

    E_PENGGUNA ---|1| R_MELAKUKAN ---|N| E_PESANAN
    E_PESANAN ---|1| R_MEMILIKI ---|N| E_DETAIL
    E_LAYANAN ---|1| R_MENGGUNAKAN ---|N| E_DETAIL
    E_BARANG ---|1| R_MEMILIH ---|N| E_DETAIL
    E_PESANAN ---|1| R_REKAP ---|1| E_REKAP

    classDef entity fill:#dbeafe,stroke:#1d4ed8,stroke-width:2px,color:#0f172a,font-weight:bold;
    classDef relation fill:#fef3c7,stroke:#d97706,stroke-width:2px,color:#0f172a,font-weight:bold;

    class E_PENGGUNA,E_PESANAN,E_DETAIL,E_LAYANAN,E_BARANG,E_REKAP entity;
    class R_MELAKUKAN,R_MEMILIKI,R_MENGGUNAKAN,R_MEMILIH,R_REKAP relation;
```

---

## 2. Diagram Chen Lengkap (Beserta Seluruh Atribut, PK & FK)

```mermaid
flowchart TB
    %% ==================== ENTITAS ====================
    E_PENGGUNA["pengguna"]
    E_PESANAN["pesanan"]
    E_DETAIL["detail_pesanan"]
    E_LAYANAN["kategori_layanan"]
    E_BARANG["kategori_barang"]
    E_REKAP["rekap_pendapatan"]

    %% ==================== RELASI ====================
    R_MELAKUKAN{"melakukan"}
    R_MEMILIKI{"memiliki"}
    R_MENGGUNAKAN{"menggunakan"}
    R_MEMILIH{"memilih"}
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

    %% ==================== ATRIBUT PESANAN ====================
    O_ID(["PK: id_pesanan"])
    O_FK_PENGGUNA(["FK: id_pengguna"])
    O_TGL(["tanggal_pesanan"])
    O_NAMA(["nama_pengguna"])
    O_HP(["no_hp_pengguna"])
    O_ALAMAT(["alamat_pengguna"])

    O_ID --- E_PESANAN
    O_FK_PENGGUNA --- E_PESANAN
    O_TGL --- E_PESANAN
    O_NAMA --- E_PESANAN
    O_HP --- E_PESANAN
    O_ALAMAT --- E_PESANAN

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
    D_FK_PESANAN(["FK: id_pesanan"])
    D_FK_LAYANAN(["FK: id_layanan"])
    D_FK_BARANG(["FK: id_barang"])
    D_JENIS(["jenis_order"])
    D_BERAT(["berat_cucian"])
    D_SUBTOTAL(["subtotal_harga"])
    D_STATUS(["status_pesanan"])

    D_ID --- E_DETAIL
    D_FK_PESANAN --- E_DETAIL
    D_FK_LAYANAN --- E_DETAIL
    D_FK_BARANG --- E_DETAIL
    D_JENIS --- E_DETAIL
    D_BERAT --- E_DETAIL
    D_SUBTOTAL --- E_DETAIL
    D_STATUS --- E_DETAIL

    %% ==================== ATRIBUT REKAP PENDAPATAN ====================
    K_ID(["PK: id_rekap"])
    K_FK_PESANAN(["FK: id_pesanan"])
    K_TGL(["tanggal_rekap"])
    K_METODE(["metode_pembayaran"])
    K_NOMINAL(["nominal_pendapatan"])
    K_KET(["keterangan"])

    K_ID --- E_REKAP
    K_FK_PESANAN --- E_REKAP
    K_TGL --- E_REKAP
    K_METODE --- E_REKAP
    K_NOMINAL --- E_REKAP
    K_KET --- E_REKAP

    %% ==================== KONEKSI RELASI & KARDINALITAS ====================
    E_PENGGUNA ---|1| R_MELAKUKAN ---|N| E_PESANAN
    E_PESANAN ---|1| R_MEMILIKI ---|N| E_DETAIL
    E_LAYANAN ---|1| R_MENGGUNAKAN ---|N| E_DETAIL
    E_BARANG ---|1| R_MEMILIH ---|N| E_DETAIL
    E_PESANAN ---|1| R_REKAP ---|1| E_REKAP

    %% ==================== STYLING ====================
    classDef entity fill:#dbeafe,stroke:#1d4ed8,stroke-width:2px,color:#0f172a,font-weight:bold;
    classDef relation fill:#fef3c7,stroke:#d97706,stroke-width:2px,color:#0f172a,font-weight:bold;
    classDef pk fill:#dcfce7,stroke:#15803d,stroke-width:2px,color:#14532d,font-weight:bold;
    classDef fk fill:#f3e8ff,stroke:#7e22ce,stroke-width:2px,stroke-dasharray: 5 3,color:#581c87,font-weight:bold;
    classDef attr fill:#f8fafc,stroke:#64748b,stroke-width:1px,color:#334155;

    class E_PENGGUNA,E_PESANAN,E_DETAIL,E_LAYANAN,E_BARANG,E_REKAP entity;
    class R_MELAKUKAN,R_MEMILIKI,R_MENGGUNAKAN,R_MEMILIH,R_REKAP relation;
    class P_ID,O_ID,L_ID,B_ID,D_ID,K_ID pk;
    class O_FK_PENGGUNA,D_FK_PESANAN,D_FK_LAYANAN,D_FK_BARANG,K_FK_PESANAN fk;
    class P_NAMA,P_HP,P_EMAIL,P_PASS,P_ROLE,P_ALAMAT,O_TGL,O_NAMA,O_HP,O_ALAMAT,L_NAMA,L_HARGA,B_NAMA,B_HARGA,D_JENIS,D_BERAT,D_SUBTOTAL,D_STATUS,K_TGL,K_METODE,K_NOMINAL,K_KET attr;
```

---

## 3. Penjelasan Kardinalitas & Relasi

| Relasi | Entitas 1 | Kardinalitas | Entitas 2 | Keterangan |
| :--- | :--- | :---: | :--- | :--- |
| **melakukan** | `pengguna` | `1 : N` | `pesanan` | Satu pengguna dapat membuat banyak pesanan/nota (`pesanan.id_pengguna` sebagai FK, boleh `NULL` untuk order tanpa akun). |
| **memiliki** | `pesanan` | `1 : N` | `detail_pesanan` | Satu pesanan/nota dapat memiliki banyak item layanan & barang (`detail_pesanan.id_pesanan` sebagai FK). |
| **menggunakan** | `kategori_layanan` | `1 : N` | `detail_pesanan` | Satu jenis layanan dapat digunakan pada banyak detail pesanan (`detail_pesanan.id_layanan` sebagai FK). |
| **memilih** | `kategori_barang` | `1 : N` | `detail_pesanan` | Satu jenis barang dapat dipilih pada banyak detail pesanan (`detail_pesanan.id_barang` sebagai FK). |
| **direkap menjadi** | `pesanan` | `1 : 1` | `rekap_pendapatan` | Satu pesanan/nota hanya memiliki maksimal satu catatan rekap pendapatan (`rekap_pendapatan.id_pesanan` bersifat `UNIQUE` sebagai FK). |

## 4. Daftar Entitas & Atribut

| Entitas | Primary Key (PK) | Foreign Key (FK) | Atribut Lainnya |
| :--- | :--- | :--- | :--- |
| `pengguna` | `id_pengguna` | — | `nama`, `no_hp`, `email` (`UNIQUE`), `password`, `role`, `alamat` |
| `pesanan` | `id_pesanan` | `id_pengguna` | `tanggal_pesanan`, `nama_pengguna`, `no_hp_pengguna`, `alamat_pengguna` |
| `kategori_layanan` | `id_layanan` | — | `nama_layanan`, `harga_layanan` |
| `kategori_barang` | `id_barang` | — | `nama_barang`, `harga_satuan` |
| `detail_pesanan` | `id_detail_pesanan` | `id_pesanan`, `id_layanan`, `id_barang` | `jenis_order`, `berat_cucian`, `subtotal_harga`, `status_pesanan` |
| `rekap_pendapatan` | `id_rekap` | `id_pesanan` (`UNIQUE`) | `tanggal_rekap`, `metode_pembayaran`, `nominal_pendapatan`, `keterangan` |
