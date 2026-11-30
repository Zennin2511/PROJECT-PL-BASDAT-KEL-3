<?php
class LaporanController extends Controller
{
    public function __construct()
    {
        $this->requireAdmin();
    }

    public function index(): void
    {
        $pesananModel = $this->model('DetailPesananModel');
        $rekapModel = $this->model('RekapPendapatanModel');
        $layananModel = $this->model('KategoriLayananModel');

        $this->view('laporan/index', [
            'pageTitle' => 'Laporan Operasional & Keuangan',
            'activeMenu' => 'laporan',
            'flash' => $this->getFlash(),
            'orderSummary' => $pesananModel->getStatusSummary(),
            'rekapSummary' => $rekapModel->getSummary(),
            'layananList' => $layananModel->getAll(),
            'orders' => $pesananModel->getAll(),
        ]);
    }
}
