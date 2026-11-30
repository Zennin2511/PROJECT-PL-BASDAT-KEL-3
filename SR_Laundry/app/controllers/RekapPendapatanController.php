<?php
class RekapPendapatanController extends Controller
{
    public function __construct()
    {
        $this->requireAdmin();
    }

    public function index(): void
    {
        $rekapModel = $this->model('RekapPendapatanModel');
        $pesananModel = $this->model('DetailPesananModel');

        $periode = $_GET['periode'] ?? '';
        $metode = $_GET['metode'] ?? '';

        $rekapList = $rekapModel->getAll([
            'periode' => $periode,
            'metode' => $metode,
        ]);

        $this->view('rekap_pendapatan/index', [
            'pageTitle' => 'Rekap Pendapatan',
            'activeMenu' => 'rekap',
            'flash' => $this->getFlash(),
            'rekapList' => $rekapList,
            'summary' => $rekapModel->getSummary(),
            'orderSummary' => $pesananModel->getStatusSummary(),
            'dailyTrend' => $rekapModel->getDailyTrend(),
            'periode' => $periode,
            'metode' => $metode,
        ]);
    }

    public function create(): void
    {
        $rekapModel = $this->model('RekapPendapatanModel');
        $pesananModel = $this->model('DetailPesananModel');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = Validator::required([
                'id_rekap' => 'ID Rekap',
                'id_detail_pesanan' => 'No. Nota',
                'tanggal_rekap' => 'Tanggal Rekap',
                'nominal_pendapatan' => 'Nominal Pendapatan',
            ], $_POST);

            if (empty($errors)) {
                $ok = $rekapModel->create([
                    'id_rekap' => Validator::clean($_POST['id_rekap']),
                    'id_detail_pesanan' => Validator::clean($_POST['id_detail_pesanan']),
                    'tanggal_rekap' => $_POST['tanggal_rekap'],
                    'metode_pembayaran' => $_POST['metode_pembayaran'] ?? 'CASH',
                    'nominal_pendapatan' => (float)$_POST['nominal_pendapatan'],
                    'keterangan' => Validator::clean($_POST['keterangan'] ?? ''),
                ]);
                if ($ok) {
                    $this->setFlash('success', 'Transaksi pendapatan berhasil dicatat.');
                    $this->redirect('rekap');
                }
            }
            $this->setFlash('error', implode(' ', $errors ?: ['Gagal mencatat pendapatan.']));
        }

        $this->model('PembayaranModel');
        $this->view('rekap_pendapatan/create', [
            'pageTitle' => 'Catat Pembayaran / Rekap',
            'activeMenu' => 'rekap',
            'flash' => $this->getFlash(),
            'newId' => $rekapModel->generateId(),
            'unpaidOrders' => $pesananModel->getUnpaidOrders(),
            'preselectedNota' => $_GET['nota'] ?? '',
            'metodeList' => PembayaranModel::METODE,
        ]);
    }

    public function delete(string $id = ''): void
    {
        $rekapModel = $this->model('RekapPendapatanModel');
        if ($id !== '' && $rekapModel->delete($id)) {
            $this->setFlash('success', "Rekap {$id} berhasil dihapus.");
        } else {
            $this->setFlash('error', 'Gagal menghapus data rekap.');
        }
        $this->redirect('rekap');
    }
}
