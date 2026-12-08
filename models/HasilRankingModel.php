git <?php
/**
 * Model Hasil Ranking
 * Query database untuk manajemen hasil ranking akhir
 */

require_once ROOT_PATH . 'config/database.php';

class HasilRankingModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getConnection();
    }

    /**
     * Ambil semua ranking untuk suatu perhitungan
     */
    public function getRankingByPerhitunganId(int $perhitunganId): array
    {
        $sql = 'SELECT hr.*, a.kode, a.nama
                FROM hasil_ranking hr
                JOIN alternatif a ON hr.alternatif_id = a.id
                WHERE hr.perhitungan_id = :perhitungan_id
                ORDER BY hr.ranking ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['perhitungan_id' => $perhitunganId]);

        return $stmt->fetchAll();
    }

    /**
     * Simpan hasil ranking
     */
    public function saveRanking(int $perhitunganId, array $rankingData): bool
    {
        try {
            $this->db->beginTransaction();

            // Hapus data lama
            $sqlDelete = 'DELETE FROM hasil_ranking WHERE perhitungan_id = :perhitungan_id';
            $stmtDelete = $this->db->prepare($sqlDelete);
            $stmtDelete->execute(['perhitungan_id' => $perhitunganId]);

            // Insert data baru
            $sqlInsert = 'INSERT INTO hasil_ranking (perhitungan_id, alternatif_id, skor_akhir, ranking)
                         VALUES (:perhitungan_id, :alternatif_id, :skor_akhir, :ranking)';
            $stmtInsert = $this->db->prepare($sqlInsert);

            foreach ($rankingData as $item) {
                $stmtInsert->execute([
                    'perhitungan_id' => $perhitunganId,
                    'alternatif_id' => $item['alternatif_id'],
                    'skor_akhir' => $item['skor_akhir'],
                    'ranking' => $item['ranking']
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
