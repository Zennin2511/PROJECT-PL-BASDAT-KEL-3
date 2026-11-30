<?php
/**
 * Front Controller / Router
 */
class App
{
    protected string|object $controller = 'HomeController';
    protected string $method = 'index';
    protected array $params = [];

    private array $routeMap = [
        'dashboard' => 'DashboardController',
        'home' => 'HomeController',
        'pesanan' => 'DetailPesananController',
        'detail_pesanan' => 'DetailPesananController',
        'layanan' => 'KategoriLayananController',
        'kategori_layanan' => 'KategoriLayananController',
        'barang' => 'KategoriBarangController',
        'kategori_barang' => 'KategoriBarangController',
        'pelanggan' => 'PenggunaController',
        'pengguna' => 'PenggunaController',
        'rekap' => 'RekapPendapatanController',
        'rekap_pendapatan' => 'RekapPendapatanController',
        'laporan' => 'LaporanController',
    ];

    public function __construct()
    {
        $url = $this->parseUrl();

        if (!empty($url[0])) {
            $segment = strtolower($url[0]);
            if (isset($this->routeMap[$segment])) {
                $this->controller = $this->routeMap[$segment];
                unset($url[0]);
            } else {
                $candidate = ucfirst($segment) . 'Controller';
                if (file_exists(__DIR__ . '/../controllers/' . $candidate . '.php')) {
                    $this->controller = $candidate;
                    unset($url[0]);
                }
            }
        }

        require_once __DIR__ . '/../controllers/' . $this->controller . '.php';
        $this->controller = new $this->controller();

        if (isset($url[1]) && method_exists($this->controller, $url[1])) {
            $this->method = $url[1];
            unset($url[1]);
        }

        $this->params = $url ? array_values($url) : [];
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    public function parseUrl(): array
    {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            return explode('/', $url);
        }
        return [];
    }
}
