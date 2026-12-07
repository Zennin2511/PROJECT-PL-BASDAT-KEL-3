<?php
class AuthController extends Controller
{
    public function index(): void
    {
        $this->login('user');
    }

    public function login(string $mode = 'user'): void
    {
        $isAdminPortal = (strtolower($mode) === 'admin');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = Validator::clean($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $penggunaModel = $this->model('PenggunaModel');
            $user = $penggunaModel->findByEmail($email);

            if ($user && !empty($user['password']) && ($password === $user['password'] || password_verify($password, $user['password']))) {
                $role = $user['role'] ?? 'user';

                if ($isAdminPortal && $role !== 'admin') {
                    $this->setFlash('error', 'Akun ini bukan akun Admin. Gunakan halaman login pelanggan.');
                    $this->redirect('auth/login/admin');
                }

                if (!$isAdminPortal && $role === 'admin') {
                    $this->setFlash('error', 'Akun Admin harus login melalui portal /auth/login/admin.');
                    $this->redirect('auth/login');
                }

                $_SESSION['user'] = [
                    'id_pengguna' => $user['id_pengguna'],
                    'nama' => $user['nama'],
                    'no_hp' => $user['no_hp'],
                    'email' => $user['email'],
                    'alamat' => $user['alamat'],
                    'role' => $role,
                ];

                if ($role === 'admin') {
                    $this->setFlash('success', 'Selamat datang di Dashboard Admin, ' . $user['nama'] . '!');
                    $this->redirect('dashboard');
                }

                $this->setFlash('success', 'Selamat datang kembali, ' . $user['nama'] . '!');
                $this->redirect('home/profil');
            }

            $this->setFlash('error', 'Email atau password salah.');
            $this->redirect($isAdminPortal ? 'auth/login/admin' : 'auth/login');
        }

        if ($isAdminPortal) {
            $this->view('auth/login_admin', [
                'pageTitle' => 'Login Admin Operasional',
                'flash' => $this->getFlash(),
                'activeUser' => $this->currentUser(),
            ]);
            return;
        }

        $this->view('auth/login', [
            'pageTitle' => 'Masuk Pelanggan SR Laundry',
            'flash' => $this->getFlash(),
            'activeUser' => $this->currentUser(),
        ]);
    }

    public function register(): void
    {
        if ($this->currentUser() && !$this->isAdmin()) {
            $this->redirect('home/profil');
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
                    'password' => $_POST['password'],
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
                    $this->setFlash('success', 'Pendaftaran berhasil! Silakan ajukan penjemputan cucian Anda.');
                    $this->redirect('home/profil');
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
        $wasAdmin = $this->isAdmin();
        unset($_SESSION['user']);
        $this->setFlash('success', 'Anda telah keluar dari sesi.');
        $this->redirect($wasAdmin ? 'auth/login/admin' : 'home');
    }
}
