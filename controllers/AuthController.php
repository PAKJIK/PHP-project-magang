<?php
/**
 * Controller Autentikasi
 * Menangani login dan logout admin
 */

require_once ROOT_PATH . 'models/UserModel.php';

class AuthController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Tampilkan form login & proses autentikasi
     */
    public function login(): void
    {
        Auth::requireGuest();

        $errors = [];
        $old = ['username' => ''];

        if (isPost()) {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            $old['username'] = $username;

            // Validasi input
            $errors = validateRequired(
                ['username' => $username, 'password' => $password],
                ['username' => 'Username', 'password' => 'Password']
            );

            if (empty($errors)) {
                $user = $this->userModel->verifyLogin($username, $password);

                if ($user) {
                    Auth::login($user);
                    Flash::success('Selamat datang, ' . $user['nama_lengkap'] . '!', 'Login Berhasil');
                    redirect(url('dashboard/index'));
                }

                $errors['general'] = 'Username atau password salah.';
            }
        }

        require ROOT_PATH . 'views/auth/login.php';
    }

    /**
     * Proses logout
     */
    public function logout(): void
    {
        Auth::logout();
        Session::start();
        Flash::success('Anda telah keluar dari sistem.', 'Logout Berhasil');
        redirect(url('auth/login'));
    }
}
