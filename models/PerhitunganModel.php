<?php
/**
 * Model Perhitungan
 * Query database untuk manajemen header perhitungan AHP
 */

require_once ROOT_PATH . 'config/database.php';

class PerhitunganModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getConnection();
    }

    /**
     * Ambil semua perhitungan beserta nama user
     */
    public function getAll(): array
    {
        $sql = 'SELECT p.*, u.nama_lengkap AS nama_user
                FROM perhitungan p
                JOIN users u ON p.user_id = u.id
                ORDER BY p.created_at DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Ambil perhitungan berdasarkan ID
     */
    public function findById(int $id): ?array
    {
        $sql = 'SELECT p.*, u.nama_lengkap AS nama_user
                FROM perhitungan p
                JOIN users u ON p.user_id = u.id
                WHERE p.id = :id
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $perhitungan = $stmt->fetch();

        return $perhitungan ?: null;
    }

    /**
     * Ambil perhitungan terbaru (selesai)
     */
    public function getTerbaruSelesai(): ?array
    {
        $sql = 'SELECT p.*, u.nama_lengkap AS nama_user
                FROM perhitungan p
                JOIN users u ON p.user_id = u.id
                WHERE p.status = "selesai"
                ORDER BY p.created_at DESC
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        $perhitungan = $stmt->fetch();

        return $perhitungan ?: null;
    }

    /**
     * Tambah perhitungan baru
     */
    public function create(array $data): int
    {
        $sql = 'INSERT INTO perhitungan (user_id, judul, tanggal, status, keterangan)
                VALUES (:user_id, :judul, :tanggal, :status, :keterangan)';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'user_id' => $data['user_id'],
            'judul' => $data['judul'],
            'tanggal' => $data['tanggal'],
            'status' => $data['status'] ?? 'draft',
            'keterangan' => $data['keterangan'] ?? null
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Update perhitungan
     */
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE perhitungan
                SET judul = :judul,
                    tanggal = :tanggal,
                    status = :status,
                    cr_kriteria = :cr_kriteria,
                    ci_kriteria = :ci_kriteria,
                    lambda_max = :lambda_max,
                    is_konsisten = :is_konsisten,
                    keterangan = :keterangan
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'judul' => $data['judul'],
            'tanggal' => $data['tanggal'],
            'status' => $data['status'] ?? 'draft',
            'cr_kriteria' => $data['cr_kriteria'] ?? null,
            'ci_kriteria' => $data['ci_kriteria'] ?? null,
            'lambda_max' => $data['lambda_max'] ?? null,
            'is_konsisten' => $data['is_konsisten'] ?? null,
            'keterangan' => $data['keterangan'] ?? null
        ]);
    }

    /**
     * Update status perhitungan
     */
    public function updateStatus(int $id, string $status): bool
    {
        $sql = 'UPDATE perhitungan SET status = :status WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id, 'status' => $status]);
    }

    /**
     * Hapus perhitungan (cascade)
     */
    public function delete(int $id): bool
    {
        // Hapus semua data terkait terlebih dahulu
        $sqlDeleteHasilRanking = 'DELETE FROM hasil_ranking WHERE perhitungan_id = :id';
        $stmtHasilRanking = $this->db->prepare($sqlDeleteHasilRanking);
        $stmtHasilRanking->execute(['id' => $id]);

        $sqlDeleteBobotAlternatif = 'DELETE FROM bobot_alternatif WHERE perhitungan_id = :id';
        $stmtBobotAlternatif = $this->db->prepare($sqlDeleteBobotAlternatif);
        $stmtBobotAlternatif->execute(['id' => $id]);

        $sqlDeletePerbandinganAlternatif = 'DELETE FROM perbandingan_alternatif WHERE perhitungan_id = :id';
        $stmtPerbandinganAlternatif = $this->db->prepare($sqlDeletePerbandinganAlternatif);
        $stmtPerbandinganAlternatif->execute(['id' => $id]);

        $sqlDeleteBobotKriteria = 'DELETE FROM bobot_kriteria WHERE perhitungan_id = :id';
        $stmtBobotKriteria = $this->db->prepare($sqlDeleteBobotKriteria);
        $stmtBobotKriteria->execute(['id' => $id]);

        $sqlDeletePerbandinganKriteria = 'DELETE FROM perbandingan_kriteria WHERE perhitungan_id = :id';
        $stmtPerbandinganKriteria = $this->db->prepare($sqlDeletePerbandinganKriteria);
        $stmtPerbandinganKriteria->execute(['id' => $id]);

        // Hapus perhitungan utama
        $sql = 'DELETE FROM perhitungan WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Hitung jumlah perhitungan
     */
    public function countAll(): int
    {
        $sql = 'SELECT COUNT(*) FROM perhitungan';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    /**
     * Hitung jumlah perhitungan selesai
     */
    public function countSelesai(): int
    {
        $sql = 'SELECT COUNT(*) FROM perhitungan WHERE status = "selesai"';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    /**
     * Ambil data per bulan untuk chart
     */
    public function getPerBulan(int $tahun): array
    {
        $sql = 'SELECT MONTH(tanggal) AS bulan, COUNT(*) AS jumlah
                FROM perhitungan
                WHERE YEAR(tanggal) = :tahun
                GROUP BY MONTH(tanggal)
                ORDER BY MONTH(tanggal)';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['tahun' => $tahun]);

        $result = [];
        for ($i = 1; $i <= 12; $i++) {
            $result[$i] = 0;
        }

        foreach ($stmt->fetchAll() as $row) {
            $result[(int) $row['bulan']] = (int) $row['jumlah'];
        }

        return $result;
    }

    /**
     * Ambil semua perhitungan yang sudah selesai
     */
    public function getAllSelesai(): array
    {
        $sql = 'SELECT p.*, u.nama_lengkap AS nama_user
                FROM perhitungan p
                JOIN users u ON p.user_id = u.id
                WHERE p.status = "selesai"
                ORDER BY p.created_at DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Ambil distribusi status
     */
    public function getDistribusiStatus(): array
    {
        $sql = 'SELECT status, COUNT(*) AS jumlah
                FROM perhitungan
                GROUP BY status';

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        $result = [
            'draft' => 0,
            'kriteria_selesai' => 0,
            'selesai' => 0
        ];

        foreach ($stmt->fetchAll() as $row) {
            $result[$row['status']] = (int) $row['jumlah'];
        }

        return $result;
    }
}
