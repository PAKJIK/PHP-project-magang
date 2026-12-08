<?php
/**
 * Model Dashboard
 * Query statistik dan data ringkasan untuk halaman dashboard
 */

require_once ROOT_PATH . 'config/database.php';

class DashboardModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getConnection();
    }

    /**
     * Ambil semua statistik utama dashboard
     */
    public function getStatistik(): array
    {
        return [
            'kriteria'           => $this->countKriteria(),
            'alternatif'         => $this->countAlternatif(),
            'penilaian'          => $this->countPenilaian(),
            'penilaian_selesai'  => $this->countPenilaianSelesai(),
            'user'               => $this->countUser(),
        ];
    }

    /**
     * Hitung jumlah kriteria aktif
     */
    public function countKriteria(): int
    {
        $sql = 'SELECT COUNT(*) AS total FROM kriteria WHERE is_active = 1';
        return (int) $this->db->query($sql)->fetch()['total'];
    }

    /**
     * Hitung jumlah alternatif aktif
     */
    public function countAlternatif(): int
    {
        $sql = 'SELECT COUNT(*) AS total FROM alternatif WHERE is_active = 1';
        return (int) $this->db->query($sql)->fetch()['total'];
    }

    /**
     * Hitung jumlah sesi penilaian/perhitungan
     */
    public function countPenilaian(): int
    {
        $sql = 'SELECT COUNT(*) AS total FROM perhitungan';
        return (int) $this->db->query($sql)->fetch()['total'];
    }

    /**
     * Hitung penilaian yang sudah selesai
     */
    public function countPenilaianSelesai(): int
    {
        $sql = "SELECT COUNT(*) AS total FROM perhitungan WHERE status = 'selesai'";
        return (int) $this->db->query($sql)->fetch()['total'];
    }

    /**
     * Hitung jumlah user aktif
     */
    public function countUser(): int
    {
        $sql = 'SELECT COUNT(*) AS total FROM users WHERE is_active = 1';
        return (int) $this->db->query($sql)->fetch()['total'];
    }

    /**
     * Ambil perhitungan terbaru yang sudah selesai
     */
    public function getPerhitunganTerakhirSelesai(): ?array
    {
        $sql = "SELECT p.*, u.nama_lengkap AS nama_user
                FROM perhitungan p
                JOIN users u ON u.id = p.user_id
                WHERE p.status = 'selesai'
                ORDER BY p.updated_at DESC
                LIMIT 1";

        $result = $this->db->query($sql)->fetch();

        return $result ?: null;
    }

    /**
     * Ambil ranking alternatif berdasarkan ID perhitungan
     */
    public function getRankingByPerhitunganId(int $perhitunganId): array
    {
        $sql = 'SELECT hr.ranking, hr.skor_akhir, a.kode, a.nama AS nama_alternatif
                FROM hasil_ranking hr
                JOIN alternatif a ON a.id = hr.alternatif_id
                WHERE hr.perhitungan_id = :perhitungan_id
                ORDER BY hr.ranking ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['perhitungan_id' => $perhitunganId]);

        return $stmt->fetchAll();
    }

    /**
     * Ambil bobot kriteria untuk grafik
     */
    public function getBobotKriteriaByPerhitunganId(int $perhitunganId): array
    {
        $sql = 'SELECT k.nama, k.kode, bk.bobot
                FROM bobot_kriteria bk
                JOIN kriteria k ON k.id = bk.kriteria_id
                WHERE bk.perhitungan_id = :perhitungan_id
                ORDER BY k.kode ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['perhitungan_id' => $perhitunganId]);

        return $stmt->fetchAll();
    }

    /**
     * Daftar perhitungan terbaru
     */
    public function getPerhitunganTerbaru(int $limit = 5): array
    {
        $sql = 'SELECT p.id, p.judul, p.tanggal, p.status, p.is_konsisten,
                       p.cr_kriteria, p.created_at, u.nama_lengkap AS nama_user
                FROM perhitungan p
                JOIN users u ON u.id = p.user_id
                ORDER BY p.created_at DESC
                LIMIT :limit';

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Statistik penilaian per bulan (6 bulan terakhir) untuk grafik
     */
    public function getPenilaianPerBulan(int $bulan = 6): array
    {
        $sql = "SELECT DATE_FORMAT(created_at, '%Y-%m') AS bulan,
                       DATE_FORMAT(created_at, '%b %Y') AS label_bulan,
                       COUNT(*) AS jumlah
                FROM perhitungan
                WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL :bulan MONTH)
                GROUP BY DATE_FORMAT(created_at, '%Y-%m'), DATE_FORMAT(created_at, '%b %Y')
                ORDER BY bulan ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':bulan', $bulan, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Distribusi status penilaian untuk grafik doughnut
     */
    public function getDistribusiStatus(): array
    {
        $sql = "SELECT status, COUNT(*) AS jumlah
                FROM perhitungan
                GROUP BY status";

        return $this->db->query($sql)->fetchAll();
    }
}
