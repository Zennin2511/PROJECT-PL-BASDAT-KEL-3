<?php
class DashboardController extends Controller
{
    public function __construct()
    {
        $this->requireAdmin();
    }

    public function index(): void
    {
        $pesananModel = $this->model('DetailPesananModel');
        $layananModel = $this->model('KategoriLayananModel');
        $rekapModel = $this->model('RekapPendapatanModel');

        $selectedLayanan = $_GET['layanan'] ?? '';
        $selectedNota = $_GET['nota'] ?? '';

        $allOrders = $pesananModel->getAll();
        $filteredOrders = $pesananModel->getAll([
            'id_layanan' => $selectedLayanan,
        ]);

        $statusSummary = $pesananModel->getStatusSummary();
        $layananList = $layananModel->getAll();
        $rekapSummary = $rekapModel->getSummary();

        // Hitung distribusi kategori layanan untuk donut chart
        $totalOrders = max(1, count($allOrders));
        $layananDist = [];
        $colors = ['#0F47E3', '#3B82F6', '#60A5FA', '#93C5FD', '#1D4ED8'];
        foreach ($layananList as $idx => $lay) {
            $count = (int)$lay['total_order'];
            $layananDist[] = [
                'id_layanan' => $lay['id_layanan'],
                'nama_layanan' => $lay['nama_layanan'],
                'count' => $count,
                'percent' => round(($count / $totalOrders) * 100),
                'color' => $colors[$idx % count($colors)],
            ];
        }

        if ($selectedNota === '' && !empty($filteredOrders)) {
            $selectedNota = $filteredOrders[0]['id_detail_pesanan'];
        }

        $this->view('dashboard/index', [
            'pageTitle' => 'Dashboard Overview',
            'activeMenu' => 'dashboard',
            'dbError' => $pesananModel->isConnected() ? null : $pesananModel->getConnectionError(),
            'flash' => $this->getFlash(),
            'orders' => $filteredOrders,
            'allOrdersCount' => count($allOrders),
            'statusSummary' => $statusSummary,
            'layananList' => $layananList,
            'layananDist' => $layananDist,
            'rekapSummary' => $rekapSummary,
            'selectedLayanan' => $selectedLayanan,
            'selectedNota' => $selectedNota,
        ]);
    }
}
