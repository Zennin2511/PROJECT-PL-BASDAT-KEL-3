<?php
class HomeController extends Controller
{
    public function index(): void
    {
        $pesananModel = $this->model('DetailPesananModel');
        $penggunaModel = $this->model('PenggunaModel');
        $layananModel = $this->model('KategoriLayananModel');
        $barangModel = $this->model('KategoriBarangModel');

        // Proses pengajuan order Antar Jemput dari web publik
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
                $email = Validator::clean($_POST['email'] ?? '');
                $alamat = Validator::clean($_POST['alamat']);

                $currentUser = $this->currentUser();
                if ($currentUser && ($currentUser['role'] ?? 'user') === 'user') {
                    $idPengguna = $currentUser['id_pengguna'];
                } else {
                    // Cari atau buat pelanggan di tabel `pengguna`
                    $existingUser = $penggunaModel->findByPhone($noHp);
                    if ($existingUser) {
                        $idPengguna = $existingUser['id_pengguna'];
                    } else {
                        $idPengguna = $penggunaModel->generateId();
                        $penggunaModel->create([
                            'id_pengguna' => $idPengguna,
                            'nama' => $nama,
                            'no_hp' => $noHp,
                            'email' => $email,
                            'alamat' => $alamat,
                        ]);
                    }
                }

                $createdCount = 0;
                foreach ($selectedLayanan as $idLayanan) {
                    foreach ($selectedBarang as $idBarang) {
                        $notaId = $pesananModel->generateNotaId();
                        $ok = $pesananModel->create([
                            'id_detail_pesanan' => $notaId,
                            'id_pengguna' => $idPengguna,
                            'id_layanan' => Validator::clean((string)$idLayanan),
                            'id_barang' => Validator::clean((string)$idBarang),
                            'tanggal_pesanan' => date('Y-m-d'),
                            'nama_pengguna' => $nama,
                            'no_hp_pengguna' => $noHp,
                            'alamat_pengguna' => $alamat,
                            'jenis_order' => 'Antar Jemput',
                            'berat_cucian' => 0.00,
                            'harga_total' => 0.00,
                            'status_pesanan' => 'Menunggu Penjemputan',
                        ]);
                        if ($ok) {
                            $createdCount++;
                        }
                    }
                }

                if ($createdCount > 0) {
                    $this->setFlash('success', 'Permintaan penjemputan berhasil dikirim! Pihak SR Laundry akan segera mengambil barang cucian Anda. Nota Elektrik akan dikirim ke WhatsApp Anda setelah cucian diterima.');
                    $this->redirect('home#order-jemput');
                }
            }

            $this->setFlash('error', implode(' ', $errors ?: ['Gagal mengirim pesanan. Pastikan database terhubung.']));
            $this->redirect('home#order-jemput');
        }

        // Lacak status pesanan berdasarkan ID Nota
        $notaQuery = trim($_GET['nota'] ?? '');
        $trackedOrder = null;
        $trackNotFound = false;

        if ($notaQuery !== '') {
            $trackedOrder = $pesananModel->getById($notaQuery);
            if (!$trackedOrder) {
                $trackNotFound = true;
            }
        }

        $currentUser = $this->currentUser();
        $myOrders = [];
        if ($currentUser && ($currentUser['role'] ?? 'user') === 'user') {
            $myOrders = $pesananModel->getByPengguna($currentUser['id_pengguna']);
        }

        $this->view('home/index', [
            'pageTitle' => 'Layanan Antar Jemput & Lacak Cucian',
            'dbError' => $pesananModel->isConnected() ? null : $pesananModel->getConnectionError(),
            'flash' => $this->getFlash(),
            'currentUser' => $currentUser,
            'myOrders' => $myOrders,
            'layananList' => $layananModel->getAll(),
            'barangList' => $barangModel->getAll(),
            'notaQuery' => $notaQuery,
            'trackedOrder' => $trackedOrder,
            'trackNotFound' => $trackNotFound,
            'isNewOrder' => isset($_GET['created']),
        ]);
    }

    /**
     * Halaman Nota Elektrik Publik (untuk Antar Jemput maupun Datang Langsung)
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
