<?php
class HomeController extends Controller
{
    /**
     * Halaman awal publik (tanpa wajib login)
     */
    public function index(): void
    {
        $layananModel = $this->model('KategoriLayananModel');
        $barangModel = $this->model('KategoriBarangModel');

        $this->view('home/index', [
            'pageTitle' => 'Laundry Bersih, Wangi & Antar Jemput Balikpapan',
            'flash' => $this->getFlash(),
            'currentUser' => $this->currentUser(),
            'layananList' => $layananModel->getAll(),
            'barangList' => $barangModel->getAll(),
        ]);
    }

    /**
     * Halaman Profil Pelanggan, Form Order Antar Jemput, & Riwayat Pencucian (wajib login)
     */
    public function profil(): void
    {
        $this->requireLogin();

        $pesananModel = $this->model('DetailPesananModel');
        $penggunaModel = $this->model('PenggunaModel');
        $layananModel = $this->model('KategoriLayananModel');
        $barangModel = $this->model('KategoriBarangModel');

        $currentUser = $this->currentUser();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = Validator::required([
                'nama' => 'Nama Lengkap',
                'no_hp' => 'No. WhatsApp / HP',
                'alamat' => 'Alamat Penjemputan',
            ], $_POST);

            $selectedLayanan = array_values(array_filter((array)($_POST['id_layanan'] ?? [])));
            $selectedBarang = array_values(array_filter((array)($_POST['id_barang'] ?? [])));

            if (empty($selectedLayanan)) {
                $errors[] = 'Pilih minimal satu Kategori Layanan.';
            }
            if (empty($selectedBarang)) {
                $errors[] = 'Pilih minimal satu Kategori Barang.';
            }

            if (empty($errors)) {
                $nama = Validator::clean($_POST['nama']);
                $noHp = Validator::clean($_POST['no_hp']);
                $alamat = Validator::clean($_POST['alamat']);
                $idPengguna = $currentUser['id_pengguna'] ?? null;

                $items = [];
                foreach ($selectedLayanan as $idLayanan) {
                    foreach ($selectedBarang as $idBarang) {
                        $items[] = [
                            'id_layanan' => Validator::clean((string)$idLayanan),
                            'id_barang' => Validator::clean((string)$idBarang),
                            'jenis_order' => 'Antar Jemput',
                            'berat_cucian' => 0.00,
                            'subtotal_harga' => 0.00,
                            'status_pesanan' => 'Menunggu Penjemputan',
                        ];
                    }
                }

                $notaId = $pesananModel->generateNotaId();
                $ok = $pesananModel->createWithItems([
                    'id_pesanan' => $notaId,
                    'id_pengguna' => $idPengguna,
                    'tanggal_pesanan' => date('Y-m-d'),
                    'nama_pengguna' => $nama,
                    'no_hp_pengguna' => $noHp,
                    'alamat_pengguna' => $alamat,
                ], $items);

                if ($ok) {
                    $this->setFlash('success', 'Permintaan penjemputan berhasil dikirim! Pihak SR Laundry akan segera mengambil barang cucian Anda. Nota Elektrik akan dikirim ke WhatsApp Anda setelah cucian diterima.');
                    $this->redirect('home/profil');
                }
            }

            $this->setFlash('error', implode(' ', $errors ?: ['Gagal mengirim pesanan.']));
            $this->redirect('home/profil');
        }

        $myOrders = [];
        if ($currentUser && ($currentUser['role'] ?? 'user') === 'user') {
            $myOrders = $pesananModel->getByPengguna(
                $currentUser['id_pengguna'],
                $currentUser['no_hp'] ?? ''
            );
        }

        $notaQuery = trim($_GET['nota'] ?? '');
        $trackedOrder = null;
        $trackNotFound = false;
        if ($notaQuery !== '') {
            $trackedOrder = $pesananModel->getById($notaQuery);
            if (!$trackedOrder) {
                $trackNotFound = true;
            }
        }

        $totalBerat = array_sum(array_map(fn($o) => (float)$o['berat_cucian'], $myOrders));
        $totalBelanja = array_sum(array_map(fn($o) => (float)$o['harga_total'], $myOrders));

        $this->view('home/profil', [
            'pageTitle' => 'Profil & Riwayat Pencucian Saya',
            'dbError' => $pesananModel->isConnected() ? null : $pesananModel->getConnectionError(),
            'flash' => $this->getFlash(),
            'currentUser' => $currentUser,
            'myOrders' => $myOrders,
            'stats' => [
                'total_order' => count($myOrders),
                'total_berat' => $totalBerat,
                'total_belanja' => $totalBelanja,
            ],
            'layananList' => $layananModel->getAll(),
            'barangList' => $barangModel->getAll(),
            'notaQuery' => $notaQuery,
            'trackedOrder' => $trackedOrder,
            'trackNotFound' => $trackNotFound,
        ]);
    }

    /**
     * Halaman Nota Elektrik (link dari WhatsApp / Riwayat Pencucian)
     */
    public function nota(string $id = ''): void
    {
        $pesananModel = $this->model('DetailPesananModel');
        $order = $id !== '' ? $pesananModel->getById($id) : false;

        $this->view('home/nota', [
            'pageTitle' => $order ? 'Nota Elektrik ' . $order['id_detail_pesanan'] : 'Nota Tidak Ditemukan',
            'order' => $order,
            'notaId' => $id,
        ]);
    }
}
