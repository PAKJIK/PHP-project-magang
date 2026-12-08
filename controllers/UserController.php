<?php
/**
 * Controller User
 * Menangani manajemen user (CRUD)
 */

require ROOT_PATH . 'models/UserModel.php';

class UserController
{
    private UserModel $userModel;

    public function __construct()
    {
        Auth::requireLogin();
        Auth::requireRole('admin');
        $this->userModel = new UserModel();
    }

    /**
     * Tampilkan daftar user
     */
    public function index(): void
    {
        $pageTitle = 'Manajemen User';
        $users = $this->userModel->getAll();

        require ROOT_PATH . 'views/layouts/header.php';
        require ROOT_PATH . 'views/layouts/sidebar.php';
        require ROOT_PATH . 'views/user/index.php';
        require ROOT_PATH . 'views/layouts/footer.php';
    }

    /**
     * Tampilkan form tambah user
     */
    public function create(): void
    {
        $pageTitle = 'Tambah User';
        $errors = [];
        $old = [
            'username' => '',
            'nama_lengkap' => '',
            'email' => '',
            'role' => 'user',
            'is_active' => 1
        ];

        if (isPost()) {
            $old = [
                'username' => trim($_POST['username'] ?? ''),
                'nama_lengkap' => trim($_POST['nama_lengkap'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'role' => $_POST['role'] ?? 'user',
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];
            $password = $_POST['password'] ?? '';
            $passwordConfirm = $_POST['password_confirm'] ?? '';

            // Validasi
            $errors = validateRequired(
                ['username' => $old['username'], 'nama_lengkap' => $old['nama_lengkap'], 'password' => $password],
                ['username' => 'Username', 'nama_lengkap' => 'Nama Lengkap', 'password' => 'Password']
            );

            if (empty($errors) && $this->userModel->usernameExists($old['username'])) {
                $errors['username'] = 'Username sudah digunakan.';
            }

            if (empty($errors) && $password !== $passwordConfirm) {
                $errors['password_confirm'] = 'Konfirmasi password tidak sesuai.';
            }

            if (empty($errors)) {
                $data = [
                    'username' => $old['username'],
                    'password' => $password,
                    'nama_lengkap' => $old['nama_lengkap'],
                    'email' => $old['email'],
                    'role' => $old['role'],
                    'is_active' => $old['is_active']
                ];
                $this->userModel->create($data);
                Flash::success('User berhasil ditambahkan!', 'Sukses');
                redirect(url('user/index'));
            }
        }

        require ROOT_PATH . 'views/layouts/header.php';
        require ROOT_PATH . 'views/layouts/sidebar.php';
        require ROOT_PATH . 'views/user/form.php';
        require ROOT_PATH . 'views/layouts/footer.php';
    }

    /**
     * Tampilkan form edit user
     */
    public function edit(int $id): void
    {
        $pageTitle = 'Edit User';
        $user = $this->userModel->findById($id);

        if (!$user) {
            Flash::error('User tidak ditemukan.', 'Error');
            redirect(url('user/index'));
        }

        $errors = [];
        $old = [
            'username' => $user['username'],
            'nama_lengkap' => $user['nama_lengkap'],
            'email' => $user['email'],
            'role' => $user['role'],
            'is_active' => $user['is_active']
        ];

        if (isPost()) {
            $old = [
                'username' => trim($_POST['username'] ?? ''),
                'nama_lengkap' => trim($_POST['nama_lengkap'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'role' => $_POST['role'] ?? 'user',
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];
            $password = $_POST['password'] ?? '';
            $passwordConfirm = $_POST['password_confirm'] ?? '';

            // Validasi
            $errors = validateRequired(
                ['username' => $old['username'], 'nama_lengkap' => $old['nama_lengkap']],
                ['username' => 'Username', 'nama_lengkap' => 'Nama Lengkap']
            );

            if (empty($errors) && $this->userModel->usernameExists($old['username'], $id)) {
                $errors['username'] = 'Username sudah digunakan.';
            }

            if (!empty($password) && $password !== $passwordConfirm) {
                $errors['password_confirm'] = 'Konfirmasi password tidak sesuai.';
            }

            if (empty($errors)) {
                $data = [
                    'username' => $old['username'],
                    'nama_lengkap' => $old['nama_lengkap'],
                    'email' => $old['email'],
                    'role' => $old['role'],
                    'is_active' => $old['is_active']
                ];
                if (!empty($password)) {
                    $data['password'] = $password;
                }
                $this->userModel->update($id, $data);
                Flash::success('User berhasil diperbarui!', 'Sukses');
                redirect(url('user/index'));
            }
        }

        require ROOT_PATH . 'views/layouts/header.php';
        require ROOT_PATH . 'views/layouts/sidebar.php';
        require ROOT_PATH . 'views/user/form.php';
        require ROOT_PATH . 'views/layouts/footer.php';
    }

    /**
     * Hapus user
     */
    public function delete(int $id): void
    {
        $user = $this->userModel->findById($id);

        if (!$user) {
            Flash::error('User tidak ditemukan.', 'Error');
            redirect(url('user/index'));
        }

        if ($user['id'] === Auth::user()['id']) {
            Flash::error('Anda tidak bisa menghapus akun sendiri.', 'Error');
            redirect(url('user/index'));
        }

        try {
            $this->userModel->delete($id);
            Flash::success('User berhasil dihapus!', 'Sukses');
        } catch (PDOException $e) {
            Flash::error('Gagal menghapus user. Mungkin ada data yang terkait.', 'Error');
        }

        redirect(url('user/index'));
    }
}
