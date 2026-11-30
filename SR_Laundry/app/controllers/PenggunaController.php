<?php
class PenggunaController extends Controller
{
    public function __construct()
    {
        $this->requireAdmin();
    }

    public function index(): void
    {
        $penggunaModel = $this->model('PenggunaModel');
        $pesananModel = $this->model('DetailPesananModel');

        $search = trim($_GET['q'] ?? '');
        $selectedId = $_GET['id'] ?? '';

        $penggunaList = $penggunaModel->getAll($search);
        $selectedCustomer = null;
        $customerOrders = [];

        if ($selectedId !== '') {
            $selectedCustomer = $penggunaModel->getById($selectedId);
        } elseif (!empty($penggunaList)) {
            $selectedCustomer = $penggunaList[0];
        }

        if ($selectedCustomer) {
            $customerOrders = $pesananModel->getByPengguna($selectedCustomer['id_pengguna']);
        }

        $totalTransaksi = array_sum(array_map(fn($p) => (int)$p['total_transaksi'], $penggunaList));
        $totalBerat = array_sum(array_map(fn($p) => (float)$p['total_berat'], $penggunaList));
        $totalBelanja = array_sum(array_map(fn($p) => (float)$p['total_belanja'], $penggunaList));

        $this->view('pengguna/index', [
            'pageTitle' => 'Data Pelanggan & Riwayat Transaksi',
            'activeMenu' => 'pelanggan',
            'dbError' => $penggunaModel->isConnected() ? null : 'Database belum terhubung.',
            'flash' => $this->getFlash(),
            'penggunaList' => $penggunaList,
            'selectedCustomer' => $selectedCustomer,
            'customerOrders' => $customerOrders,
            'search' => $search,
            'stats' => [
                'total_pelanggan' => count($penggunaList),
                'total_transaksi' => $totalTransaksi,
                'total_berat' => $totalBerat,
                'total_belanja' => $totalBelanja,
            ],
        ]);
    }

    public function create(): void
    {
        $penggunaModel = $this->model('PenggunaModel');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = Validator::required([
                'id_pengguna' => 'ID Pengguna',
                'nama' => 'Nama Pelanggan',
                'no_hp' => 'No. HP',
            ], $_POST);

            if (empty($errors)) {
                $ok = $penggunaModel->create([
                    'id_pengguna' => Validator::clean($_POST['id_pengguna']),
                    'nama' => Validator::clean($_POST['nama']),
                    'no_hp' => Validator::clean($_POST['no_hp']),
                    'email' => Validator::clean($_POST['email'] ?? ''),
                    'alamat' => Validator::clean($_POST['alamat'] ?? ''),
                ]);
                if ($ok) {
                    $this->setFlash('success', 'Pelanggan baru berhasil ditambahkan.');
                    $this->redirect('pelanggan');
                }
            }
            $this->setFlash('error', implode(' ', $errors ?: ['Gagal menyimpan pelanggan.']));
        }

        $this->view('pengguna/create', [
            'pageTitle' => 'Tambah Pelanggan Baru',
            'activeMenu' => 'pelanggan',
            'flash' => $this->getFlash(),
            'newId' => $penggunaModel->generateId(),
        ]);
    }

    public function edit(string $id = ''): void
    {
        $penggunaModel = $this->model('PenggunaModel');
        $pelanggan = $penggunaModel->getById($id);
        if (!$pelanggan) {
            $this->setFlash('error', 'Data pelanggan tidak ditemukan.');
            $this->redirect('pelanggan');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ok = $penggunaModel->update($id, [
                'nama' => Validator::clean($_POST['nama']),
                'no_hp' => Validator::clean($_POST['no_hp']),
                'email' => Validator::clean($_POST['email'] ?? ''),
                'alamat' => Validator::clean($_POST['alamat'] ?? ''),
            ]);
            if ($ok) {
                $this->setFlash('success', 'Data pelanggan berhasil diperbarui.');
                $this->redirect('pelanggan?id=' . urlencode($id));
            }
            $this->setFlash('error', 'Gagal memperbarui pelanggan.');
        }

        $this->view('pengguna/edit', [
            'pageTitle' => 'Edit Pelanggan',
            'activeMenu' => 'pelanggan',
            'flash' => $this->getFlash(),
            'pelanggan' => $pelanggan,
        ]);
    }

    public function delete(string $id = ''): void
    {
        $penggunaModel = $this->model('PenggunaModel');
        if ($id !== '' && $penggunaModel->delete($id)) {
            $this->setFlash('success', "Pelanggan {$id} berhasil dihapus.");
        } else {
            $this->setFlash('error', 'Gagal menghapus pelanggan.');
        }
        $this->redirect('pelanggan');
    }
}
