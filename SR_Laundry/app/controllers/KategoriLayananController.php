<?php
class KategoriLayananController extends Controller
{
    public function __construct()
    {
        $this->requireAdmin();
    }

    public function index(): void
    {
        $layananModel = $this->model('KategoriLayananModel');
        $barangModel = $this->model('KategoriBarangModel');

        $this->view('kategori_layanan/index', [
            'pageTitle' => 'Data Master: Kategori & Layanan',
            'activeMenu' => 'master',
            'flash' => $this->getFlash(),
            'layananList' => $layananModel->getAll(),
            'barangList' => $barangModel->getAll(),
        ]);
    }

    public function create(): void
    {
        $layananModel = $this->model('KategoriLayananModel');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = Validator::required([
                'id_layanan' => 'ID Layanan',
                'nama_layanan' => 'Nama Layanan',
                'harga_layanan' => 'Harga Layanan',
            ], $_POST);

            if (empty($errors)) {
                $ok = $layananModel->create([
                    'id_layanan' => Validator::clean($_POST['id_layanan']),
                    'nama_layanan' => Validator::clean($_POST['nama_layanan']),
                    'harga_layanan' => (float)$_POST['harga_layanan'],
                ]);
                if ($ok) {
                    $this->setFlash('success', 'Kategori layanan berhasil ditambahkan.');
                    $this->redirect('layanan');
                }
            }
            $this->setFlash('error', implode(' ', $errors ?: ['Gagal menyimpan layanan.']));
        }

        $this->view('kategori_layanan/create', [
            'pageTitle' => 'Tambah Kategori Layanan',
            'activeMenu' => 'master',
            'flash' => $this->getFlash(),
            'newId' => $layananModel->generateId(),
        ]);
    }

    public function edit(string $id = ''): void
    {
        $layananModel = $this->model('KategoriLayananModel');
        $layanan = $layananModel->getById($id);
        if (!$layanan) {
            $this->setFlash('error', 'Kategori layanan tidak ditemukan.');
            $this->redirect('layanan');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ok = $layananModel->update($id, [
                'nama_layanan' => Validator::clean($_POST['nama_layanan']),
                'harga_layanan' => (float)$_POST['harga_layanan'],
            ]);
            if ($ok) {
                $this->setFlash('success', 'Kategori layanan berhasil diperbarui.');
                $this->redirect('layanan');
            }
            $this->setFlash('error', 'Gagal memperbarui layanan.');
        }

        $this->view('kategori_layanan/edit', [
            'pageTitle' => 'Edit Kategori Layanan',
            'activeMenu' => 'master',
            'flash' => $this->getFlash(),
            'layanan' => $layanan,
        ]);
    }

    public function delete(string $id = ''): void
    {
        $layananModel = $this->model('KategoriLayananModel');
        try {
            if ($id !== '' && $layananModel->delete($id)) {
                $this->setFlash('success', "Layanan {$id} berhasil dihapus.");
            }
        } catch (Throwable $e) {
            $this->setFlash('error', 'Layanan tidak bisa dihapus karena masih digunakan oleh data pesanan.');
        }
        $this->redirect('layanan');
    }
}
