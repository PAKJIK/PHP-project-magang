<?php
/**
 * Model Bobot Kriteria
 * Query database untuk manajemen bobot (priority vector) kriteria
 */

require_once ROOT_PATH . 'config/database.php';

class BobotKriteriaModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getConnection();
    }

    /**
     * Ambil semua bobot kriteria untuk suatu perhitungan
     */
    public function getByPerhitunganId(int $perhitunganId): array
    {
        $sql = 'SELECT bk.*, k.kode, k.nama
                FROM bobot_kriteria bk
                JOIN kriteria k ON bk.kriteria_id = k.id
                WHERE bk.perhitungan_id = :perhitungan_id
                ORDER BY k.kode';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['perhitungan_id' => $perhitunganId]);

        return $stmt->fetchAll();
    }

    /**
     * Simpan bobot kriteria
     */
    public function saveBobot(int $perhitunganId, array $kriteriaIds, array $priorityVector): bool
    {
        try {
            $this->db->beginTransaction();

            // Hapus data lama
            $sqlDelete = 'DELETE FROM bobot_kriteria WHERE perhitungan_id = :perhitungan_id';
            $stmtDelete = $this->db->prepare($sqlDelete);
            $stmtDelete->execute(['perhitungan_id' => $perhitunganId]);

            // Insert data baru
            $sqlInsert = 'INSERT INTO bobot_kriteria (perhitungan_id, kriteria_id, bobot)
                         VALUES (:perhitungan_id, :kriteria_id, :bobot)';
            $stmtInsert = $this->db->prepare($sqlInsert);

            foreach ($kriteriaIds as $index => $kriteriaId) {
                $stmtInsert->execute([
                    'perhitungan_id' => $perhitunganId,
                    'kriteria_id' => $kriteriaId,
                    'bobot' => $priorityVector[$index]
                ]);
            }

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
