<?php
/**
 * Model Perbandingan Kriteria
 * Query database untuk manajemen matriks perbandingan kriteria
 */

require_once ROOT_PATH . 'config/database.php';

class PerbandinganKriteriaModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getConnection();
    }

    /**
     * Ambil semua perbandingan kriteria untuk suatu perhitungan
     */
    public function getByPerhitunganId(int $perhitunganId): array
    {
        $sql = 'SELECT pk.*,
                       k1.kode AS kode_kriteria_1, k1.nama AS nama_kriteria_1,
                       k2.kode AS kode_kriteria_2, k2.nama AS nama_kriteria_2
                FROM perbandingan_kriteria pk
                JOIN kriteria k1 ON pk.kriteria_1_id = k1.id
                JOIN kriteria k2 ON pk.kriteria_2_id = k2.id
                WHERE pk.perhitungan_id = :perhitungan_id
                ORDER BY kriteria_1_id, kriteria_2_id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['perhitungan_id' => $perhitunganId]);

        return $stmt->fetchAll();
    }

    /**
     * Ambil matriks perbandingan dalam bentuk array 2D
     */
    public function getMatriksByPerhitunganId(int $perhitunganId, array $kriteriaIds): array
    {
        $matriks = [];
        $n = count($kriteriaIds);

        // Inisialisasi matriks dengan 1 (diagonal)
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $matriks[$i][$j] = 1;
            }
        }

        // Ambil data dari database
        $data = $this->getByPerhitunganId($perhitunganId);

        // Mapping kriteria ID ke index
        $idToIndex = array_flip($kriteriaIds);

        foreach ($data as $row) {
            $i = $idToIndex[$row['kriteria_1_id']] ?? null;
            $j = $idToIndex[$row['kriteria_2_id']] ?? null;

            if ($i !== null && $j !== null) {
                $matriks[$i][$j] = (float) $row['nilai'];
            }
        }

        return $matriks;
    }

    /**
     * Simpan matriks perbandingan kriteria
     */
    public function saveMatriks(int $perhitunganId, array $kriteriaIds, array $matriks): bool
    {
        try {
            $this->db->beginTransaction();

            // Hapus data lama
            $sqlDelete = 'DELETE FROM perbandingan_kriteria WHERE perhitungan_id = :perhitungan_id';
            $stmtDelete = $this->db->prepare($sqlDelete);
            $stmtDelete->execute(['perhitungan_id' => $perhitunganId]);

            // Insert data baru
            $sqlInsert = 'INSERT INTO perbandingan_kriteria (perhitungan_id, kriteria_1_id, kriteria_2_id, nilai)
                         VALUES (:perhitungan_id, :kriteria_1_id, :kriteria_2_id, :nilai)';
            $stmtInsert = $this->db->prepare($sqlInsert);

            $n = count($kriteriaIds);
            for ($i = 0; $i < $n; $i++) {
                for ($j = 0; $j < $n; $j++) {
                    $stmtInsert->execute([
                        'perhitungan_id' => $perhitunganId,
                        'kriteria_1_id' => $kriteriaIds[$i],
                        'kriteria_2_id' => $kriteriaIds[$j],
                        'nilai' => $matriks[$i][$j]
                    ]);
                }
            }

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
