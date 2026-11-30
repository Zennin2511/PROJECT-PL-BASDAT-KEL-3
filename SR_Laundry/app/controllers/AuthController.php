<?php
class AuthController extends Controller
{
    public function index(): void
    {
        $this->login();
    }

    public function login(): void
    {
        if ($this->currentUser()) {
            $this->redirect($this->isAdmin() ? 'dashboard' : 'home');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = Validator::clean($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $penggunaModel = $this->model('PenggunaModel');
            $user = $penggunaModel->findByEmail($email);

            if ($user && !empty($user['password']) && password_verify($password, $user['password'])) {
                $_SESSION['user'] = [
                    'id_pengguna' => $user['id_pengguna'],
                    'nama' => $user['nama'],
                    'no_hp' => $user['no_hp'],
                    'email' => $user['email'],
                    'alamat' => $user['alamat'],
                    'role' => $user['role'] ?? 'user',
                ];

                if ($_SESSION['user']['role'] === 'admin') {
                    $this->setFlash('success', 'Selamat datang di Dashboard Admin, ' . $user['nama'] . '!');
                    $this->redirect('dashboard');
                }

                $this->setFlash('success', 'Berhasil masuk! Selamat datang, ' . $user['nama'] . '.');
                $this->redirect('home');
            }

            $this->setFlash('error', 'Email atau password salah.');
            $this->redirect('auth/login');
        }

        $this->view('auth/login', [
            'pageTitle' => 'Masuk ke SR Laundry',
            'flash' => $this->getFlash(),
        ]);
    }

    public function register(): void
    {
        if ($this->currentUser()) {
            $this->redirect('home');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = Validator::required([
                'nama' => 'Nama Lengkap',
                'no_hp' => 'No. WhatsApp / HP',
                'email' => 'Email',
                'password' => 'Password',
                'alamat' => 'Alamat',
            ], $_POST);

            if (empty($errors)) {
                $penggunaModel = $this->model('PenggunaModel');
                $email = Validator::clean($_POST['email']);

                if ($penggunaModel->findByEmail($email)) {
                    $this->setFlash('error', 'Email sudah terdaftar. Silakan login.');
                    $this->redirect('auth/login');
                }

                $newId = $penggunaModel->generateId();
                $ok = $penggunaModel->create([
                    'id_pengguna' => $newId,
                    'nama' => Validator::clean($_POST['nama']),
                    'no_hp' => Validator::clean($_POST['no_hp']),
                    'email' => $email,
                    'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
                    'role' => 'user',
                    'alamat' => Validator::clean($_POST['alamat']),
                ]);

                if ($ok) {
                    $_SESSION['user'] = [
                        'id_pengguna' => $newId,
                        'nama' => Validator::clean($_POST['nama']),
                        'no_hp' => Validator::clean($_POST['no_hp']),
                        'email' => $email,
                        'alamat' => Validator::clean($_POST['alamat']),
                        'role' => 'user',
                    ];
                    $this->setFlash('success', 'Pendaftaran berhasil! Anda sudah masuk sebagai pelanggan.');
                    $this->redirect('home');
                }
            }

            $this->setFlash('error', implode(' ', $errors ?: ['Gagal mendaftar.']));
            $this->redirect('auth/register');
        }

        $this->view('auth/register', [
            'pageTitle' => 'Daftar Akun Pelanggan',
            'flash' => $this->getFlash(),
        ]);
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        $this->setFlash('success', 'Anda telah keluar dari sesi.');
        $this->redirect('home');
    }
}
