<?php
/**
 * Model Perbandingan Alternatif
 * Query database untuk manajemen matriks perbandingan alternatif
 */

require_once ROOT_PATH . 'config/database.php';

class PerbandinganAlternatifModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getConnection();
    }

    /**
     * Ambil semua perbandingan alternatif untuk suatu perhitungan dan kriteria
     */
    public function getByPerhitunganAndKriteriaId(int $perhitunganId, int $kriteriaId): array
    {
        $sql = 'SELECT pa.*,
                       a1.kode AS kode_alternatif_1, a1.nama AS nama_alternatif_1,
                       a2.kode AS kode_alternatif_2, a2.nama AS nama_alternatif_2
                FROM perbandingan_alternatif pa
                JOIN alternatif a1 ON pa.alternatif_1_id = a1.id
                JOIN alternatif a2 ON pa.alternatif_2_id = a2.id
                WHERE pa.perhitungan_id = :perhitungan_id
                  AND pa.kriteria_id = :kriteria_id
                ORDER BY alternatif_1_id, alternatif_2_id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'perhitungan_id' => $perhitunganId,
            'kriteria_id' => $kriteriaId
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Ambil matriks perbandingan dalam bentuk array 2D untuk suatu kriteria
     */
    public function getMatriksByPerhitunganAndKriteriaId(int $perhitunganId, int $kriteriaId, array $alternatifIds): array
    {
        $matriks = [];
        $n = count($alternatifIds);

        // Inisialisasi matriks dengan 1 (diagonal)
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $matriks[$i][$j] = 1;
            }
        }

        // Ambil data dari database
        $data = $this->getByPerhitunganAndKriteriaId($perhitunganId, $kriteriaId);

        // Mapping alternatif ID ke index
        $idToIndex = array_flip($alternatifIds);

        foreach ($data as $row) {
            $i = $idToIndex[$row['alternatif_1_id']] ?? null;
            $j = $idToIndex[$row['alternatif_2_id']] ?? null;

            if ($i !== null && $j !== null) {
                $matriks[$i][$j] = (float) $row['nilai'];
            }
        }

        return $matriks;
    }

    /**
     * Simpan matriks perbandingan alternatif untuk suatu kriteria
     */
    public function saveMatriks(int $perhitunganId, int $kriteriaId, array $alternatifIds, array $matriks): bool
    {
        try {
            $this->db->beginTransaction();

            // Hapus data lama
            $sqlDelete = 'DELETE FROM perbandingan_alternatif
                          WHERE perhitungan_id = :perhitungan_id
                            AND kriteria_id = :kriteria_id';
            $stmtDelete = $this->db->prepare($sqlDelete);
            $stmtDelete->execute([
                'perhitungan_id' => $perhitunganId,
                'kriteria_id' => $kriteriaId
            ]);

            // Insert data baru
            $sqlInsert = 'INSERT INTO perbandingan_alternatif (perhitungan_id, kriteria_id, alternatif_1_id, alternatif_2_id, nilai)
                         VALUES (:perhitungan_id, :kriteria_id, :alternatif_1_id, :alternatif_2_id, :nilai)';
            $stmtInsert = $this->db->prepare($sqlInsert);

            $n = count($alternatifIds);
            for ($i = 0; $i < $n; $i++) {
                for ($j = 0; $j < $n; $j++) {
                    $stmtInsert->execute([
                        'perhitungan_id' => $perhitunganId,
                        'kriteria_id' => $kriteriaId,
                        'alternatif_1_id' => $alternatifIds[$i],
                        'alternatif_2_id' => $alternatifIds[$j],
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
