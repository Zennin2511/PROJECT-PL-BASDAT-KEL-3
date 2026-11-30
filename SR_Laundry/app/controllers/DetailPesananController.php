<?php
class DetailPesananController extends Controller
{
    public function __construct()
    {
        $this->requireAdmin();
    }

    public function index(): void
    {
        $pesananModel = $this->model('DetailPesananModel');
        $layananModel = $this->model('KategoriLayananModel');

        $statusFilter = $_GET['status'] ?? '';
        $layananFilter = $_GET['layanan'] ?? '';
        $search = trim($_GET['q'] ?? '');
        $selectedId = $_GET['id'] ?? '';

        $orders = $pesananModel->getAll([
            'status' => $statusFilter,
            'id_layanan' => $layananFilter,
            'search' => $search,
        ]);

        $selectedOrder = null;
        if ($selectedId !== '') {
            $selectedOrder = $pesananModel->getById($selectedId);
        } elseif (!empty($orders)) {
            $selectedOrder = $orders[0];
        }

        $this->view('detail_pesanan/index', [
            'pageTitle' => 'Manajemen & Detail Pesanan',
            'activeMenu' => 'pesanan',
            'dbError' => $pesananModel->isConnected() ? null : $pesananModel->getConnectionError(),
            'flash' => $this->getFlash(),
            'orders' => $orders,
            'selectedOrder' => $selectedOrder,
            'statusSummary' => $pesananModel->getStatusSummary(),
            'layananList' => $layananModel->getAll(),
            'statusFilter' => $statusFilter,
            'layananFilter' => $layananFilter,
            'search' => $search,
        ]);
    }

    public function create(): void
    {
        $pesananModel = $this->model('DetailPesananModel');
        $penggunaModel = $this->model('PenggunaModel');
        $layananModel = $this->model('KategoriLayananModel');
        $barangModel = $this->model('KategoriBarangModel');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = Validator::required([
                'id_detail_pesanan' => 'ID Nota',
                'tanggal_pesanan' => 'Tanggal Pesanan',
                'nama_pengguna' => 'Nama Pelanggan',
                'no_hp_pengguna' => 'No. HP',
                'alamat_pengguna' => 'Alamat',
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
                $berat = (float)($_POST['berat_cucian'] ?? 0);
                $manualTotal = (float)($_POST['harga_total'] ?? 0);
                $isSingleCombo = (count($selectedLayanan) === 1 && count($selectedBarang) === 1);
                $createdCount = 0;

                foreach ($selectedLayanan as $idxL => $idLayanan) {
                    foreach ($selectedBarang as $idxB => $idBarang) {
                        $layanan = $layananModel->getById((string)$idLayanan);
                        $barang = $barangModel->getById((string)$idBarang);
                        if (!$layanan || !$barang) {
                            continue;
                        }

                        $notaId = ($idxL === 0 && $idxB === 0)
                            ? Validator::clean($_POST['id_detail_pesanan'])
                            : $pesananModel->generateNotaId();

                        $hargaTotal = ($isSingleCombo && $manualTotal > 0)
                            ? $manualTotal
                            : (((float)$layanan['harga_layanan'] * $berat) + (float)$barang['harga_satuan']);

                        $ok = $pesananModel->create([
                            'id_detail_pesanan' => $notaId,
                            'id_pengguna' => Validator::clean($_POST['id_pengguna'] ?? ''),
                            'id_layanan' => Validator::clean((string)$idLayanan),
                            'id_barang' => Validator::clean((string)$idBarang),
                            'tanggal_pesanan' => $_POST['tanggal_pesanan'],
                            'nama_pengguna' => Validator::clean($_POST['nama_pengguna']),
                            'no_hp_pengguna' => Validator::clean($_POST['no_hp_pengguna']),
                            'alamat_pengguna' => Validator::clean($_POST['alamat_pengguna']),
                            'jenis_order' => $_POST['jenis_order'] ?? 'Antar Jemput',
                            'berat_cucian' => $berat,
                            'harga_total' => $hargaTotal,
                            'status_pesanan' => $_POST['status_pesanan'] ?? 'Menunggu Penjemputan',
                        ]);
                        if ($ok) {
                            $createdCount++;
                        }
                    }
                }

                if ($createdCount > 0) {
                    $this->setFlash('success', "{$createdCount} pesanan baru berhasil disimpan.");
                    $this->redirect('pesanan');
                }
            }
            $this->setFlash('error', implode(' ', $errors ?: ['Gagal menyimpan pesanan.']));
        }

        $this->view('detail_pesanan/create', [
            'pageTitle' => 'Tambah Pesanan Baru',
            'activeMenu' => 'pesanan',
            'dbError' => $pesananModel->isConnected() ? null : $pesananModel->getConnectionError(),
            'flash' => $this->getFlash(),
            'notaId' => $pesananModel->generateNotaId(),
            'penggunaList' => $penggunaModel->getAll(),
            'layananList' => $layananModel->getAll(),
            'barangList' => $barangModel->getAll(),
            'statusList' => DetailPesananModel::STATUS_LIST,
            'jenisOrderList' => DetailPesananModel::JENIS_ORDER_LIST,
        ]);
    }

    public function edit(string $id = ''): void
    {
        $pesananModel = $this->model('DetailPesananModel');
        $penggunaModel = $this->model('PenggunaModel');
        $layananModel = $this->model('KategoriLayananModel');
        $barangModel = $this->model('KategoriBarangModel');

        $order = $pesananModel->getById($id);
        if (!$order) {
            $this->setFlash('error', 'Data pesanan tidak ditemukan.');
            $this->redirect('pesanan');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $berat = (float)($_POST['berat_cucian'] ?? 0);
            $hargaTotal = (float)($_POST['harga_total'] ?? 0);
            $ok = $pesananModel->update($id, [
                'id_pengguna' => Validator::clean($_POST['id_pengguna'] ?? ''),
                'id_layanan' => Validator::clean($_POST['id_layanan']),
                'id_barang' => Validator::clean($_POST['id_barang']),
                'tanggal_pesanan' => $_POST['tanggal_pesanan'],
                'nama_pengguna' => Validator::clean($_POST['nama_pengguna']),
                'no_hp_pengguna' => Validator::clean($_POST['no_hp_pengguna']),
                'alamat_pengguna' => Validator::clean($_POST['alamat_pengguna']),
                'jenis_order' => $_POST['jenis_order'],
                'berat_cucian' => $berat,
                'harga_total' => $hargaTotal,
                'status_pesanan' => $_POST['status_pesanan'],
            ]);

            if ($ok) {
                $this->setFlash('success', "Pesanan {$id} berhasil diperbarui.");
                $this->redirect('pesanan?id=' . urlencode($id));
            }
            $this->setFlash('error', 'Gagal memperbarui pesanan.');
        }

        $this->view('detail_pesanan/edit', [
            'pageTitle' => 'Edit Pesanan ' . $id,
            'activeMenu' => 'pesanan',
            'dbError' => $pesananModel->isConnected() ? null : $pesananModel->getConnectionError(),
            'flash' => $this->getFlash(),
            'order' => $order,
            'penggunaList' => $penggunaModel->getAll(),
            'layananList' => $layananModel->getAll(),
            'barangList' => $barangModel->getAll(),
            'statusList' => DetailPesananModel::STATUS_LIST,
            'jenisOrderList' => DetailPesananModel::JENIS_ORDER_LIST,
        ]);
    }

    public function advanceStatus(string $id = ''): void
    {
        $pesananModel = $this->model('DetailPesananModel');
        $order = $pesananModel->getById($id);
        if ($order) {
            $statuses = DetailPesananModel::STATUS_LIST;
            $idx = array_search($order['status_pesanan'], $statuses, true);
            if ($idx !== false && $idx < count($statuses) - 1) {
                $nextStatus = $statuses[$idx + 1];
                $pesananModel->updateStatus($id, $nextStatus);
                $this->setFlash('success', "Status {$id} diubah menjadi {$nextStatus}.");
            }
        }
        $this->redirect('pesanan?id=' . urlencode($id));
    }

    public function delete(string $id = ''): void
    {
        $pesananModel = $this->model('DetailPesananModel');
        if ($id !== '' && $pesananModel->delete($id)) {
            $this->setFlash('success', "Pesanan {$id} berhasil dihapus.");
        } else {
            $this->setFlash('error', 'Gagal menghapus pesanan.');
        }
        $this->redirect('pesanan');
    }

    public function cetak(string $id = ''): void
    {
        $pesananModel = $this->model('DetailPesananModel');
        $order = $pesananModel->getById($id);
        if (!$order) {
            $this->setFlash('error', 'Nota tidak ditemukan.');
            $this->redirect('pesanan');
        }
        $this->view('detail_pesanan/cetak_nota', [
            'order' => $order,
        ]);
    }
}
