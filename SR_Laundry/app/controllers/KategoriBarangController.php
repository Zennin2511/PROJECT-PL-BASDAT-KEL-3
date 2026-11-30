<?php
class KategoriBarangController extends Controller
{
    public function __construct()
    {
        $this->requireAdmin();
    }

    public function index(): void
    {
        $barangModel = $this->model('KategoriBarangModel');
        $this->view('kategori_barang/index', [
            'pageTitle' => 'Kategori Barang',
            'activeMenu' => 'master',
            'flash' => $this->getFlash(),
            'barangList' => $barangModel->getAll(),
        ]);
    }

    public function create(): void
    {
        $barangModel = $this->model('KategoriBarangModel');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = Validator::required([
                'id_barang' => 'ID Barang',
                'nama_barang' => 'Nama Barang',
                'harga_satuan' => 'Harga Satuan',
            ], $_POST);

            if (empty($errors)) {
                $ok = $barangModel->create([
                    'id_barang' => Validator::clean($_POST['id_barang']),
                    'nama_barang' => Validator::clean($_POST['nama_barang']),
                    'harga_satuan' => (float)$_POST['harga_satuan'],
                ]);
                if ($ok) {
                    $this->setFlash('success', 'Kategori barang berhasil ditambahkan.');
                    $this->redirect('layanan');
                }
            }
            $this->setFlash('error', implode(' ', $errors ?: ['Gagal menyimpan barang.']));
        }

        $this->view('kategori_barang/create', [
            'pageTitle' => 'Tambah Kategori Barang',
            'activeMenu' => 'master',
            'flash' => $this->getFlash(),
            'newId' => $barangModel->generateId(),
        ]);
    }

    public function edit(string $id = ''): void
    {
        $barangModel = $this->model('KategoriBarangModel');
        $barang = $barangModel->getById($id);
        if (!$barang) {
            $this->setFlash('error', 'Kategori barang tidak ditemukan.');
            $this->redirect('layanan');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ok = $barangModel->update($id, [
                'nama_barang' => Validator::clean($_POST['nama_barang']),
                'harga_satuan' => (float)$_POST['harga_satuan'],
            ]);
            if ($ok) {
                $this->setFlash('success', 'Kategori barang berhasil diperbarui.');
                $this->redirect('layanan');
            }
            $this->setFlash('error', 'Gagal memperbarui barang.');
        }

        $this->view('kategori_barang/edit', [
            'pageTitle' => 'Edit Kategori Barang',
            'activeMenu' => 'master',
            'flash' => $this->getFlash(),
            'barang' => $barang,
        ]);
    }

    public function delete(string $id = ''): void
    {
        $barangModel = $this->model('KategoriBarangModel');
        try {
            if ($id !== '' && $barangModel->delete($id)) {
                $this->setFlash('success', "Barang {$id} berhasil dihapus.");
            }
        } catch (Throwable $e) {
            $this->setFlash('error', 'Barang tidak bisa dihapus karena masih digunakan oleh data pesanan.');
        }
        $this->redirect('layanan');
    }
}
