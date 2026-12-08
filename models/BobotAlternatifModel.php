<?php
/**
 * Model Bobot Alternatif
 * Query database untuk manajemen bobot alternatif per kriteria
 */

require_once ROOT_PATH . 'config/database.php';

class BobotAlternatifModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getConnection();
    }

    /**
     * Ambil semua bobot alternatif untuk suatu perhitungan (dikelompokkan per kriteria)
     */
    public function getBobotByPerhitunganId(int $perhitunganId): array
    {
        $sql = 'SELECT ba.*, a.kode, a.nama
                FROM bobot_alternatif ba
                JOIN alternatif a ON ba.alternatif_id = a.id
                WHERE ba.perhitungan_id = :perhitungan_id
                ORDER BY ba.kriteria_id, a.kode';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['perhitungan_id' => $perhitunganId]);

        $result = [];
        foreach ($stmt->fetchAll() as $row) {
            $result[$row['kriteria_id']][$row['alternatif_id']] = (float) $row['bobot'];
        }

        return $result;
    }

    /**
     * Simpan bobot alternatif untuk suatu kriteria
     */
    public function saveBobot(int $perhitunganId, int $kriteriaId, array $alternatifIds, array $priorityVector, float $cr, bool $isKonsisten): bool
    {
        try {
            $this->db->beginTransaction();

            // Hapus data lama
            $sqlDelete = 'DELETE FROM bobot_alternatif
                          WHERE perhitungan_id = :perhitungan_id
                            AND kriteria_id = :kriteria_id';
            $stmtDelete = $this->db->prepare($sqlDelete);
            $stmtDelete->execute([
                'perhitungan_id' => $perhitunganId,
                'kriteria_id' => $kriteriaId
            ]);

            // Insert data baru
            $sqlInsert = 'INSERT INTO bobot_alternatif (perhitungan_id, kriteria_id, alternatif_id, bobot, cr_alternatif, is_konsisten)
                         VALUES (:perhitungan_id, :kriteria_id, :alternatif_id, :bobot, :cr_alternatif, :is_konsisten)';
            $stmtInsert = $this->db->prepare($sqlInsert);

            foreach ($alternatifIds as $index => $alternatifId) {
                $stmtInsert->execute([
                    'perhitungan_id' => $perhitunganId,
                    'kriteria_id' => $kriteriaId,
                    'alternatif_id' => $alternatifId,
                    'bobot' => $priorityVector[$index],
                    'cr_alternatif' => $cr,
                    'is_konsisten' => $isKonsisten ? 1 : 0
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
