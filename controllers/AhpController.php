<?php
/**
 * Controller AHP
 * Menangani proses perhitungan Analytical Hierarchy Process
 */

require_once ROOT_PATH . 'models/PerhitunganModel.php';
require_once ROOT_PATH . 'models/KriteriaModel.php';
require_once ROOT_PATH . 'models/PerbandinganKriteriaModel.php';
require_once ROOT_PATH . 'models/BobotKriteriaModel.php';
require_once ROOT_PATH . 'models/AlternatifModel.php';
require_once ROOT_PATH . 'models/PerbandinganAlternatifModel.php';
require_once ROOT_PATH . 'models/BobotAlternatifModel.php';
require_once ROOT_PATH . 'models/HasilRankingModel.php';
require_once ROOT_PATH . 'helpers/AhpHelper.php';

class AhpController
{
    private PerhitunganModel $perhitunganModel;
    private KriteriaModel $kriteriaModel;
    private PerbandinganKriteriaModel $perbandinganKriteriaModel;
    private BobotKriteriaModel $bobotKriteriaModel;
    private AlternatifModel $alternatifModel;
    private PerbandinganAlternatifModel $perbandinganAlternatifModel;
    private BobotAlternatifModel $bobotAlternatifModel;
    private HasilRankingModel $hasilRankingModel;

    public function __construct()
    {
        Auth::requireLogin();
        $this->perhitunganModel = new PerhitunganModel();
        $this->kriteriaModel = new KriteriaModel();
        $this->perbandinganKriteriaModel = new PerbandinganKriteriaModel();
        $this->bobotKriteriaModel = new BobotKriteriaModel();
        $this->alternatifModel = new AlternatifModel();
        $this->perbandinganAlternatifModel = new PerbandinganAlternatifModel();
        $this->bobotAlternatifModel = new BobotAlternatifModel();
        $this->hasilRankingModel = new HasilRankingModel();
    }

    /**
     * Tampilkan daftar perhitungan
     */
    public function index(): void
    {
        $pageTitle = 'Perhitungan AHP';
        $perhitunganList = $this->perhitunganModel->getAll();

        require ROOT_PATH . 'views/layouts/header.php';
        require ROOT_PATH . 'views/layouts/sidebar.php';
        require ROOT_PATH . 'views/ahp/index.php';
        require ROOT_PATH . 'views/layouts/footer.php';
    }

    /**
     * Tampilkan form buat perhitungan baru
     */
    public function create(): void
    {
        $pageTitle = 'Perhitungan AHP';
        $errors = [];
        $old = [
            'judul' => '',
            'tanggal' => date('Y-m-d'),
            'keterangan' => ''
        ];

        $kriteria = $this->kriteriaModel->getAll();

        if (isPost()) {
            $old = [
                'judul' => trim($_POST['judul'] ?? ''),
                'tanggal' => $_POST['tanggal'] ?? date('Y-m-d'),
                'keterangan' => trim($_POST['keterangan'] ?? '')
            ];

            // Validasi
            $errors = validateRequired(
                ['judul' => $old['judul'], 'tanggal' => $old['tanggal']],
                ['judul' => 'Judul Perhitungan', 'tanggal' => 'Tanggal']
            );

            // Pastikan ada kriteria aktif
            if (empty($kriteria)) {
                $errors['kriteria'] = 'Tidak ada kriteria aktif. Silakan tambahkan kriteria terlebih dahulu.';
            }

            if (empty($errors)) {
                $data = [
                    'user_id' => Auth::user()['id'],
                    'judul' => $old['judul'],
                    'tanggal' => $old['tanggal'],
                    'keterangan' => $old['keterangan']
                ];
                $perhitunganId = $this->perhitunganModel->create($data);
                Flash::success('Perhitungan berhasil dibuat!', 'Sukses');
                redirect(url('ahp/edit/' . $perhitunganId));
            }
        }

        require ROOT_PATH . 'views/layouts/header.php';
        require ROOT_PATH . 'views/layouts/sidebar.php';
        require ROOT_PATH . 'views/ahp/create.php';
        require ROOT_PATH . 'views/layouts/footer.php';
    }

    /**
     * Edit dan input matriks perbandingan kriteria
     */
    public function edit(int $id): void
    {
        $pageTitle = 'Perhitungan AHP';
        $perhitungan = $this->perhitunganModel->findById($id);

        if (!$perhitungan) {
            Flash::error('Perhitungan tidak ditemukan.', 'Error');
            redirect(url('ahp/index'));
        }

        $kriteria = $this->kriteriaModel->getAll();
        $kriteriaIds = array_column($kriteria, 'id');
        $n = count($kriteria);

        // Ambil matriks yang sudah ada (atau buat matriks default)
        $matriks = $this->perbandinganKriteriaModel->getMatriksByPerhitunganId($id, $kriteriaIds);
        $hasilHitung = null;

        if (isPost()) {
            // Terima input matriks
            for ($i = 0; $i < $n; $i++) {
                for ($j = 0; $j < $n; $j++) {
                    $key = "matriks_{$i}_{$j}";
                    if (isset($_POST[$key])) {
                        $matriks[$i][$j] = (float) $_POST[$key];
                    }
                }
            }

            // Hitung AHP
            $hasilHitung = AhpHelper::hitungSemua($matriks);

            // Simpan matriks
            $this->perbandinganKriteriaModel->saveMatriks($id, $kriteriaIds, $matriks);

            // Jika disimpan dan valid
            if (isset($_POST['simpan'])) {
                // Simpan bobot kriteria
                $this->bobotKriteriaModel->saveBobot($id, $kriteriaIds, $hasilHitung['priorityVector']);

                // Update perhitungan
                $this->perhitunganModel->update($id, [
                    'judul' => $perhitungan['judul'],
                    'tanggal' => $perhitungan['tanggal'],
                    'status' => 'kriteria_selesai',
                    'cr_kriteria' => $hasilHitung['cr'],
                    'ci_kriteria' => $hasilHitung['ci'],
                    'lambda_max' => $hasilHitung['eigenValueMax'],
                    'is_konsisten' => $hasilHitung['isKonsisten'] ? 1 : 0,
                    'keterangan' => $perhitungan['keterangan']
                ]);

                Flash::success('Perhitungan kriteria berhasil disimpan!', 'Sukses');
                redirect(url('ahp/edit/' . $id));
            }
        } else {
            // Hitung otomatis jika matriks sudah ada
            if (count($matriks) > 0 && $n > 0) {
                $hasilHitung = AhpHelper::hitungSemua($matriks);
            }
        }

        require ROOT_PATH . 'views/layouts/header.php';
        require ROOT_PATH . 'views/layouts/sidebar.php';
        require ROOT_PATH . 'views/ahp/edit.php';
        require ROOT_PATH . 'views/layouts/footer.php';
    }

    /**
     * Hapus perhitungan
     */
    public function delete(int $id): void
    {
        $perhitungan = $this->perhitunganModel->findById($id);

        if (!$perhitungan) {
            Flash::error('Perhitungan tidak ditemukan.', 'Error');
            redirect(url('ahp/index'));
        }

        try {
            $this->perhitunganModel->delete($id);
            Flash::success('Perhitungan berhasil dihapus!', 'Sukses');
        } catch (Exception $e) {
            Flash::error('Gagal menghapus perhitungan.', 'Error');
        }

        redirect(url('ahp/index'));
    }

    /**
     * Tampilkan perbandingan alternatif
     */
    public function alternatif(int $id): void
    {
        $pageTitle = 'Perbandingan Alternatif';
        $perhitungan = $this->perhitunganModel->findById($id);

        if (!$perhitungan) {
            Flash::error('Perhitungan tidak ditemukan.', 'Error');
            redirect(url('ahp/index'));
        }

        $kriteria = $this->kriteriaModel->getAll();
        $alternatif = $this->alternatifModel->getAll();
        $kriteriaIds = array_column($kriteria, 'id');
        $alternatifIds = array_column($alternatif, 'id');
        $nAlternatif = count($alternatif);

        $matriksAlternatif = [];
        $hasilHitungAlternatif = [];

        foreach ($kriteria as $index => $k) {
            $matriksAlternatif[$index] = $this->perbandinganAlternatifModel->getMatriksByPerhitunganAndKriteriaId($id, $k['id'], $alternatifIds);
        }

        if (isPost()) {
            foreach ($kriteria as $kIndex => $k) {
                $matriks = [];
                for ($i = 0; $i < $nAlternatif; $i++) {
                    for ($j = 0; $j < $nAlternatif; $j++) {
                        $key = "matriks_{$kIndex}_{$i}_{$j}";
                        if (isset($_POST[$key])) {
                            $matriks[$i][$j] = (float) $_POST[$key];
                        }
                    }
                }
                $matriksAlternatif[$kIndex] = $matriks;
                $hasilHitungAlternatif[$kIndex] = AhpHelper::hitungSemua($matriks);
            }

            if (isset($_POST['simpan'])) {
                foreach ($kriteria as $kIndex => $k) {
                    $this->perbandinganAlternatifModel->saveMatriks($id, $k['id'], $alternatifIds, $matriksAlternatif[$kIndex]);
                    $this->bobotAlternatifModel->saveBobot(
                        $id,
                        $k['id'],
                        $alternatifIds,
                        $hasilHitungAlternatif[$kIndex]['priorityVector'],
                        $hasilHitungAlternatif[$kIndex]['cr'],
                        true
                    );
                }
                Flash::success('Perbandingan alternatif berhasil disimpan!', 'Sukses');
                redirect(url('ahp/hitung/' . $id));
            }
        } else {
            foreach ($kriteria as $kIndex => $k) {
                if (count($matriksAlternatif[$kIndex]) > 0 && $nAlternatif > 0) {
                    $hasilHitungAlternatif[$kIndex] = AhpHelper::hitungSemua($matriksAlternatif[$kIndex]);
                }
            }
        }

        $bobotAlternatifData = $this->bobotAlternatifModel->getBobotByPerhitunganId($id);
        $semuaBobotAlternatifDisimpan = count($bobotAlternatifData) == count($kriteria);

        require ROOT_PATH . 'views/layouts/header.php';
        require ROOT_PATH . 'views/layouts/sidebar.php';
        require ROOT_PATH . 'views/ahp/alternatif.php';
        require ROOT_PATH . 'views/layouts/footer.php';
    }

    /**
     * Hitung ranking akhir
     */
    public function hitung(int $id): void
    {
        $pageTitle = 'Perhitungan Ranking';
        $perhitungan = $this->perhitunganModel->findById($id);

        if (!$perhitungan) {
            Flash::error('Perhitungan tidak ditemukan.', 'Error');
            redirect(url('ahp/index'));
        }

        $kriteria = $this->kriteriaModel->getAll();
        $alternatif = $this->alternatifModel->getAll();
        $kriteriaIds = array_column($kriteria, 'id');
        $alternatifIds = array_column($alternatif, 'id');

        // Get comparison matrices
        $matriksKriteria = $this->perbandinganKriteriaModel->getMatriksByPerhitunganId($id, $kriteriaIds);
        $matriksAlternatif = [];
        foreach ($kriteria as $kIndex => $k) {
            $matriksAlternatif[$kIndex] = $this->perbandinganAlternatifModel->getMatriksByPerhitunganAndKriteriaId($id, $k['id'], $alternatifIds);
        }

        $bobotKriteria = [];
        $bobotAlternatifData = $this->bobotAlternatifModel->getBobotByPerhitunganId($id);

        $bobotKriteriaFromDB = $this->bobotKriteriaModel->getByPerhitunganId($id);
        foreach ($bobotKriteriaFromDB as $bk) {
            $bobotKriteria[$bk['kriteria_id']] = (float) $bk['bobot'];
        }

        $skorAkhir = [];
        foreach ($alternatif as $a) {
            $total = 0;
            foreach ($kriteria as $k) {
                if (isset($bobotAlternatifData[$k['id']][$a['id']]) && isset($bobotKriteria[$k['id']])) {
                    $total += $bobotAlternatifData[$k['id']][$a['id']] * $bobotKriteria[$k['id']];
                }
            }
            $skorAkhir[] = [
                'alternatif_id' => $a['id'],
                'kode' => $a['kode'],
                'nama' => $a['nama'],
                'skor_akhir' => $total
            ];
        }

        usort($skorAkhir, function ($a, $b) {
            return $b['skor_akhir'] <=> $a['skor_akhir'];
        });

        $rankingData = [];
        foreach ($skorAkhir as $index => $item) {
            $rankingData[] = [
                'alternatif_id' => $item['alternatif_id'],
                'skor_akhir' => $item['skor_akhir'],
                'ranking' => $index + 1
            ];
        }

        if (isPost() && isset($_POST['simpan'])) {
            $this->hasilRankingModel->saveRanking($id, $rankingData);
            $this->perhitunganModel->updateStatus($id, 'selesai');
            Flash::success('Perhitungan ranking berhasil disimpan!', 'Sukses');
            redirect(url('ahp/laporan/' . $id));
        }

        $adaBobotKriteria = count($bobotKriteriaFromDB);
        $adaBobotAlternatif = $bobotAlternatifData;

        require ROOT_PATH . 'views/layouts/header.php';
        require ROOT_PATH . 'views/layouts/sidebar.php';
        require ROOT_PATH . 'views/ahp/hitung.php';
        require ROOT_PATH . 'views/layouts/footer.php';
    }

    /**
     * Tampilkan laporan lengkap BAB IV (8 tabel laporan sesuai rancangan output)
     */
    public function laporan(int $id): void
    {
        $pageTitle = 'Laporan Lengkap AHP';
        $perhitungan = $this->perhitunganModel->findById($id);

        if (!$perhitungan) {
            Flash::error('Perhitungan tidak ditemukan.', 'Error');
            redirect(url('ahp/index'));
        }

        $kriteria = $this->kriteriaModel->getAll();
        $alternatif = $this->alternatifModel->getAll();
        $kriteriaIds = array_column($kriteria, 'id');
        $alternatifIds = array_column($alternatif, 'id');

        // 1 & 2) Kriteria & Alternatif data sudah ada di $kriteria dan $alternatif

        // 3) Perbandingan Kriteria
        $matriksPerbandinganKriteria = [];
        if (!empty($kriteriaIds)) {
            $matriksPerbandinganKriteria = $this->perbandinganKriteriaModel->getMatriksByPerhitunganId($id, $kriteriaIds);
        }

        // 4) Bobot Kriteria + peringkat
        $bobotKriteriaList = $this->bobotKriteriaModel->getByPerhitunganId($id);
        $bobotKriteriaSorted = $bobotKriteriaList;
        usort($bobotKriteriaSorted, fn($a, $b) => (float)$b['bobot'] <=> (float)$a['bobot']);
        $peringkatKriteria = [];
        foreach ($bobotKriteriaSorted as $rank => $item) {
            $peringkatKriteria[$item['kriteria_id']] = $rank + 1;
        }
        $totalBobotKriteria = 0;
        foreach ($bobotKriteriaList as $bk) {
            $totalBobotKriteria += (float)$bk['bobot'];
        }

        // 5) Perbandingan Alternatif per Kriteria
        $matriksPerbandinganAlternatifPerKriteria = [];
        foreach ($kriteria as $k) {
            $matriksPerbandinganAlternatifPerKriteria[$k['id']] = !empty($alternatifIds)
                ? $this->perbandinganAlternatifModel->getMatriksByPerhitunganAndKriteriaId($id, $k['id'], $alternatifIds)
                : [];
        }

        // 6) Bobot Alternatif per Kriteria (dari DB) + Nilai Prioritas
        $bobotAlternatifData = $this->bobotAlternatifModel->getBobotByPerhitunganId($id);
        // Buat map kriteria_id -> bobot
        $bobotKriteriaById = [];
        foreach ($bobotKriteriaList as $bk) {
            $bobotKriteriaById[$bk['kriteria_id']] = (float)$bk['bobot'];
        }
        // Hitung nilai prioritas (weighted sum) untuk setiap alternatif
        $nilaiPrioritasAlternatif = [];
        foreach ($alternatif as $a) {
            $total = 0;
            foreach ($kriteria as $k) {
                $ba = isset($bobotAlternatifData[$k['id']][$a['id']]) ? (float)$bobotAlternatifData[$k['id']][$a['id']] : 0;
                $bk = $bobotKriteriaById[$k['id']] ?? 0;
                $total += $ba * $bk;
            }
            $nilaiPrioritasAlternatif[$a['id']] = $total;
        }

        // 7) Hasil Perhitungan AHP: λmax, CI, RI, CR
        $nKriteria = count($kriteria);
        $riKriteria = AhpHelper::getRandomIndex($nKriteria);
        $lambdaMax = (float)($perhitungan['lambda_max'] ?? 0);
        $ciKriteria = (float)($perhitungan['ci_kriteria'] ?? 0);
        $crKriteria = (float)($perhitungan['cr_kriteria'] ?? 0);
        $statusKonsistensi = ((int)($perhitungan['is_konsisten'] ?? 0) === 1) ? 'Konsisten' : 'Tidak Konsisten';
        $hasilPerhitunganAHP = [
            ['label' => 'Bobot Kriteria K1', 'value' => $bobotKriteriaById[$kriteriaIds[0] ?? 0] ?? 0, 'format' => 'decimal'],
            ['label' => 'Bobot Kriteria K2', 'value' => $bobotKriteriaById[$kriteriaIds[1] ?? 0] ?? 0, 'format' => 'decimal'],
            ['label' => 'Bobot Kriteria K3', 'value' => $bobotKriteriaById[$kriteriaIds[2] ?? 0] ?? 0, 'format' => 'decimal'],
            ['label' => 'Bobot Kriteria K4', 'value' => $bobotKriteriaById[$kriteriaIds[3] ?? 0] ?? 0, 'format' => 'decimal'],
            ['label' => 'λ Maksimum (λmax)', 'value' => $lambdaMax, 'format' => 'decimal'],
            ['label' => 'Consistency Index (CI)', 'value' => $ciKriteria, 'format' => 'decimal'],
            ['label' => 'Random Index (RI)', 'value' => $riKriteria, 'format' => 'decimal'],
            ['label' => 'Consistency Ratio (CR)', 'value' => $crKriteria, 'format' => 'decimal'],
            ['label' => 'Status Konsistensi', 'value' => $statusKonsistensi, 'format' => 'text'],
        ];

        // 8) Hasil Ranking Akhir
        $ranking = $this->hasilRankingModel->getRankingByPerhitunganId($id);

        require ROOT_PATH . 'views/layouts/header.php';
        require ROOT_PATH . 'views/layouts/sidebar.php';
        require ROOT_PATH . 'views/ahp/laporan.php';
        require ROOT_PATH . 'views/layouts/footer.php';
    }

    /**
     * Tampilkan daftar atau detail hasil ranking yang selesai
     */
    public function hasil(int $id = null): void
    {
        $pageTitle = 'Hasil Ranking';

        if ($id) {
            // Tampilkan detail ranking
            $perhitungan = $this->perhitunganModel->findById($id);
            if (!$perhitungan || $perhitungan['status'] != 'selesai') {
                Flash::error('Perhitungan tidak ditemukan atau belum selesai!', 'Error');
                redirect(url('ahp/hasil'));
            }

            $ranking = $this->hasilRankingModel->getRankingByPerhitunganId($id);

            require ROOT_PATH . 'views/layouts/header.php';
            require ROOT_PATH . 'views/layouts/sidebar.php';
            require ROOT_PATH . 'views/ahp/hasil-detail.php';
            require ROOT_PATH . 'views/layouts/footer.php';
        } else {
            // Tampilkan daftar
            $perhitunganList = $this->perhitunganModel->getAllSelesai();

            require ROOT_PATH . 'views/layouts/header.php';
            require ROOT_PATH . 'views/layouts/sidebar.php';
            require ROOT_PATH . 'views/ahp/hasil.php';
            require ROOT_PATH . 'views/layouts/footer.php';
        }
    }

    /**
     * Tampilkan daftar laporan yang selesai
     */
    public function laporan_list(): void
    {
        $pageTitle = 'Laporan';
        $perhitunganList = $this->perhitunganModel->getAllSelesai();

        require ROOT_PATH . 'views/layouts/header.php';
        require ROOT_PATH . 'views/layouts/sidebar.php';
        require ROOT_PATH . 'views/ahp/laporan_list.php';
        require ROOT_PATH . 'views/layouts/footer.php';
    }

    /**
     * Download laporan dalam bentuk PDF
     */
    public function download_pdf(int $id): void
    {
        $perhitungan = $this->perhitunganModel->findById($id);
        if (!$perhitungan || $perhitungan['status'] != 'selesai') {
            Flash::error('Perhitungan tidak ditemukan atau belum selesai!', 'Error');
            redirect(url('ahp/laporan_list'));
        }

        $ranking = $this->hasilRankingModel->getRankingByPerhitunganId($id);
        $kriteria = $this->kriteriaModel->getAll();
        
        $bobotKriteriaFromDB = $this->bobotKriteriaModel->getByPerhitunganId($id);
        $bobotKriteria = [];
        foreach ($bobotKriteriaFromDB as $bk) {
            $bobotKriteria[$bk['kriteria_id']] = (float)$bk['bobot'];
        }

        // Use a simple HTML to PDF approach for now
        self::generateSimplePdf($perhitungan, $ranking, $kriteria, $bobotKriteria);
    }

    /**
     * Simple PDF generator using HTML
     */
    private static function generateSimplePdf($perhitungan, $ranking, $kriteria, $bobotKriteria)
    {
        // First, let's just create a printable HTML page and use browser's print to PDF
        // But for proper PDF, let's use a simpler approach with TCPDF (we'll use a minimal version)
        // For now, let's create a simple HTML page that's printer-friendly
        $pageTitle = 'Laporan Ranking - ' . $perhitungan['judul'];
        
        // Create HTML content
        ob_start();
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <title><?= $pageTitle ?></title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                h1, h2, h3 { text-align: center; }
                table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                th, td { border: 1px solid #000; padding: 8px; text-align: left; }
                th { background-color: #f0f0f0; }
                .rank-1 { background-color: #d4edda; font-weight: bold; }
                .rank-2 { background-color: #fff3cd; font-weight: bold; }
                .rank-3 { background-color: #f8d7da; font-weight: bold; }
                .text-center { text-align: center; }
                .text-right { text-align: right; }
                .footer { margin-top: 50px; text-align: right; font-size: 12px; }
            </style>
        </head>
        <body>
            <h1>LAPORAN HASIL PERANKINGAN AHP</h1>
            <h2><?= htmlspecialchars($perhitungan['judul']) ?></h2>
            <p class="text-center">Tanggal Perhitungan: <?= date('d/m/Y', strtotime($perhitungan['tanggal'])) ?></p>
            <hr>
            
            <h3>Bobot Kriteria</h3>
            <table>
                <thead>
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th>Nama Kriteria</th>
                        <th class="text-right" width="20%">Bobot (%)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($kriteria as $k): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><?= htmlspecialchars($k['nama']) ?></td>
                        <td class="text-right">
                            <?php 
                                $bobot = isset($bobotKriteria[$k['id']]) ? ($bobotKriteria[$k['id']] * 100) : 0;
                                echo number_format($bobot, 2) . '%';
                            ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <h3>Hasil Ranking Akhir</h3>
            <table>
                <thead>
                    <tr>
                        <th class="text-center" width="10%">Ranking</th>
                        <th width="15%">Kode</th>
                        <th>Nama Alternatif</th>
                        <th class="text-right" width="20%">Skor Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ranking as $item): ?>
                    <tr class="<?= $item['ranking'] <= 3 ? 'rank-' . $item['ranking'] : '' ?>">
                        <td class="text-center"><?= $item['ranking'] ?></td>
                        <td><?= htmlspecialchars($item['kode']) ?></td>
                        <td><?= htmlspecialchars($item['nama']) ?></td>
                        <td class="text-right"><?= number_format($item['skor_akhir'], 6) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="footer">
                <p>Dicetak pada: <?= date('d/m/Y H:i:s') ?></p>
                <p>SPK AHP Dukcapil Agam</p>
            </div>
            
            <script>
                window.onload = function() {
                    window.print();
                };
            </script>
        </body>
        </html>
        <?php
        $content = ob_get_clean();
        
        echo $content;
        exit;
    }
}
