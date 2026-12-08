<?php
/**
 * Controller Alternatif
 * Menangani CRUD data alternatif layanan AHP
 */

require_once ROOT_PATH . 'models/AlternatifModel.php';

class AlternatifController
{
    private AlternatifModel $alternatifModel;

    public function __construct()
    {
        Auth::requireRole('admin');
        $this->alternatifModel = new AlternatifModel();
    }

    /**
     * Tampilkan daftar alternatif
     */
    public function index(): void
    {
        $pageTitle = 'Alternatif';
        $alternatifList = $this->alternatifModel->getAll();

        require ROOT_PATH . 'views/layouts/header.php';
        require ROOT_PATH . 'views/layouts/sidebar.php';
        require ROOT_PATH . 'views/alternatif/index.php';
        require ROOT_PATH . 'views/layouts/footer.php';
    }

    /**
     * Tampilkan form tambah alternatif
     */
    public function create(): void
    {
        $pageTitle = 'Alternatif';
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
                ['kode' => 'Kode Alternatif', 'nama' => 'Nama Alternatif']
            );

            // Cek kode unik
            if (empty($errors) && $this->alternatifModel->kodeExists($old['kode'])) {
                $errors['kode'] = 'Kode alternatif sudah digunakan.';
            }

            if (empty($errors)) {
                $this->alternatifModel->create($old);
                Flash::success('Alternatif berhasil ditambahkan!', 'Sukses');
                redirect(url('alternatif/index'));
            }
        }

        require ROOT_PATH . 'views/layouts/header.php';
        require ROOT_PATH . 'views/layouts/sidebar.php';
        require ROOT_PATH . 'views/alternatif/form.php';
        require ROOT_PATH . 'views/layouts/footer.php';
    }

    /**
     * Tampilkan form edit alternatif
     */
    public function edit(int $id): void
    {
        $pageTitle = 'Alternatif';
        $alternatif = $this->alternatifModel->findById($id);

        if (!$alternatif) {
            Flash::error('Alternatif tidak ditemukan.', 'Error');
            redirect(url('alternatif/index'));
        }

        $errors = [];
        $old = $alternatif;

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
                ['kode' => 'Kode Alternatif', 'nama' => 'Nama Alternatif']
            );

            // Cek kode unik (exclude current id)
            if (empty($errors) && $this->alternatifModel->kodeExists($old['kode'], $id)) {
                $errors['kode'] = 'Kode alternatif sudah digunakan.';
            }

            if (empty($errors)) {
                $this->alternatifModel->update($id, $old);
                Flash::success('Alternatif berhasil diperbarui!', 'Sukses');
                redirect(url('alternatif/index'));
            }
        }

        require ROOT_PATH . 'views/layouts/header.php';
        require ROOT_PATH . 'views/layouts/sidebar.php';
        require ROOT_PATH . 'views/alternatif/form.php';
        require ROOT_PATH . 'views/layouts/footer.php';
    }

    /**
     * Hapus alternatif
     */
    public function delete(int $id): void
    {
        $alternatif = $this->alternatifModel->findById($id);

        if (!$alternatif) {
            Flash::error('Alternatif tidak ditemukan.', 'Error');
            redirect(url('alternatif/index'));
        }

        try {
            $this->alternatifModel->delete($id);
            Flash::success('Alternatif berhasil dihapus!', 'Sukses');
        } catch (PDOException $e) {
            Flash::error('Alternatif tidak dapat dihapus karena masih digunakan dalam perhitungan.', 'Gagal');
        }

        redirect(url('alternatif/index'));
    }
}
