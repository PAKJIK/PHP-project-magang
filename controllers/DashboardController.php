<?php
/**
 * Controller Dashboard
 * Menampilkan statistik, grafik, dan ranking terbaru
 */

require_once ROOT_PATH . 'models/DashboardModel.php';

class DashboardController
{
    private DashboardModel $dashboardModel;

    public function __construct()
    {
        $this->dashboardModel = new DashboardModel();
    }

    /**
     * Halaman dashboard utama
     */
    public function index(): void
    {
        Auth::requireLogin();

        $user = Auth::user();
        $pageTitle = 'Dashboard';

        // Statistik ringkas
        $statistik = $this->dashboardModel->getStatistik();

        // Perhitungan & ranking terbaru
        $perhitunganTerakhir = $this->dashboardModel->getPerhitunganTerakhirSelesai();
        $rankingTerbaru = [];
        $bobotKriteria = [];

        if ($perhitunganTerakhir) {
            $rankingTerbaru = $this->dashboardModel->getRankingByPerhitunganId((int) $perhitunganTerakhir['id']);
            $bobotKriteria = $this->dashboardModel->getBobotKriteriaByPerhitunganId((int) $perhitunganTerakhir['id']);
        }

        // Data untuk grafik & tabel
        $perhitunganTerbaru = $this->dashboardModel->getPerhitunganTerbaru(5);
        $penilaianPerBulan = $this->dashboardModel->getPenilaianPerBulan(6);
        $distribusiStatus = $this->dashboardModel->getDistribusiStatus();

        // Siapkan data JSON untuk Chart.js
        $chartData = [
            'ranking' => [
                'labels' => array_column($rankingTerbaru, 'nama_alternatif'),
                'scores' => array_map(fn($r) => round((float) $r['skor_akhir'], 4), $rankingTerbaru),
            ],
            'bobotKriteria' => [
                'labels' => array_column($bobotKriteria, 'nama'),
                'values' => array_map(fn($b) => round((float) $b['bobot'], 4), $bobotKriteria),
            ],
            'penilaianBulan' => [
                'labels' => array_column($penilaianPerBulan, 'label_bulan'),
                'values' => array_column($penilaianPerBulan, 'jumlah'),
            ],
            'distribusiStatus' => [
                'labels' => array_map(fn($d) => ucfirst(str_replace('_', ' ', $d['status'])), $distribusiStatus),
                'values' => array_column($distribusiStatus, 'jumlah'),
            ],
        ];

        require ROOT_PATH . 'views/layouts/header.php';
        require ROOT_PATH . 'views/layouts/sidebar.php';
        require ROOT_PATH . 'views/dashboard/index.php';
        require ROOT_PATH . 'views/layouts/footer.php';
    }
}
