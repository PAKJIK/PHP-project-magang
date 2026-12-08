<?php
/**
 * Controller Kriteria
 * Menangani CRUD data kriteria AHP
 */

require_once ROOT_PATH . 'models/KriteriaModel.php';

class KriteriaController
{
    private KriteriaModel $kriteriaModel;

    public function __construct()
    {
        Auth::requireRole('admin');
        $this->kriteriaModel = new KriteriaModel();
    }

    /**
     * Tampilkan daftar kriteria
     */
    public function index(): void
    {
        $pageTitle = 'Kriteria';
        $kriteriaList = $this->kriteriaModel->getAll();

        require ROOT_PATH . 'views/layouts/header.php';
        require ROOT_PATH . 'views/layouts/sidebar.php';
        require ROOT_PATH . 'views/kriteria/index.php';
        require ROOT_PATH . 'views/layouts/footer.php';
    }

    /**
     * Tampilkan form tambah kriteria
     */
    public function create(): void
    {
        $pageTitle = 'Kriteria';
        $errors = [];
        $old = ['kode' => '', 'nama' => '', 'deskripsi' => '', 'is_active' => 1];

        if (isPost()) {
            $old = [
                'kode'      => trim($_POST['kode'] ?? ''),
                'nama'      => trim($_POST['nama'] ?? ''),
                'deskripsi' => trim($_POST['deskripsi'] ?? ''),
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
            ];

            // Validasi
            $errors = validateRequired(
                ['kode' => $old['kode'], 'nama' => $old['nama']],
                ['kode' => 'Kode Kriteria', 'nama' => 'Nama Kriteria']
            );

            // Cek kode unik
            if (empty($errors) && $this->kriteriaModel->kodeExists($old['kode'])) {
                $errors['kode'] = 'Kode kriteria sudah digunakan.';
            }

            if (empty($errors)) {
                $this->kriteriaModel->create($old);
                Flash::success('Kriteria berhasil ditambahkan!', 'Sukses');
                redirect(url('kriteria/index'));
            }
        }

        require ROOT_PATH . 'views/layouts/header.php';
        require ROOT_PATH . 'views/layouts/sidebar.php';
        require ROOT_PATH . 'views/kriteria/form.php';
        require ROOT_PATH . 'views/layouts/footer.php';
    }

    /**
     * Tampilkan form edit kriteria
     */
    public function edit(int $id): void
    {
        $pageTitle = 'Kriteria';
        $kriteria = $this->kriteriaModel->findById($id);

        if (!$kriteria) {
            Flash::error('Kriteria tidak ditemukan.', 'Error');
            redirect(url('kriteria/index'));
        }

        $errors = [];
        $old = $kriteria;

        if (isPost()) {
            $old = [
                'kode'      => trim($_POST['kode'] ?? ''),
                'nama'      => trim($_POST['nama'] ?? ''),
                'deskripsi' => trim($_POST['deskripsi'] ?? ''),
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
            ];

            // Validasi
            $errors = validateRequired(
                ['kode' => $old['kode'], 'nama' => $old['nama']],
                ['kode' => 'Kode Kriteria', 'nama' => 'Nama Kriteria']
            );

            // Cek kode unik (exclude current id)
            if (empty($errors) && $this->kriteriaModel->kodeExists($old['kode'], $id)) {
                $errors['kode'] = 'Kode kriteria sudah digunakan.';
            }

            if (empty($errors)) {
                $this->kriteriaModel->update($id, $old);
                Flash::success('Kriteria berhasil diperbarui!', 'Sukses');
                redirect(url('kriteria/index'));
            }
        }

        require ROOT_PATH . 'views/layouts/header.php';
        require ROOT_PATH . 'views/layouts/sidebar.php';
        require ROOT_PATH . 'views/kriteria/form.php';
        require ROOT_PATH . 'views/layouts/footer.php';
    }

    /**
     * Hapus kriteria
     */
    public function delete(int $id): void
    {
        $kriteria = $this->kriteriaModel->findById($id);

        if (!$kriteria) {
            Flash::error('Kriteria tidak ditemukan.', 'Error');
            redirect(url('kriteria/index'));
        }

        try {
            $this->kriteriaModel->delete($id);
            Flash::success('Kriteria berhasil dihapus!', 'Sukses');
        } catch (PDOException $e) {
            Flash::error('Kriteria tidak dapat dihapus karena masih digunakan dalam perhitungan.', 'Gagal');
        }

        redirect(url('kriteria/index'));
    }
}
