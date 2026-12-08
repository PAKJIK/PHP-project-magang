<?php
/**
 * Model Alternatif
 * Query database untuk manajemen alternatif layanan AHP
 */

require_once ROOT_PATH . 'config/database.php';

class AlternatifModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getConnection();
    }

    /**
     * Ambil semua alternatif (aktif)
     */
    public function getAll(): array
    {
        $sql = 'SELECT id, kode, nama, deskripsi, is_active, created_at, updated_at
                FROM alternatif
                ORDER BY kode ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Ambil alternatif berdasarkan ID
     */
    public function findById(int $id): ?array
    {
        $sql = 'SELECT id, kode, nama, deskripsi, is_active
                FROM alternatif
                WHERE id = :id
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $alternatif = $stmt->fetch();

        return $alternatif ?: null;
    }

    /**
     * Cek apakah kode alternatif sudah ada (untuk create/update)
     */
    public function kodeExists(string $kode, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM alternatif WHERE kode = :kode';

        if ($excludeId !== null) {
            $sql .= ' AND id != :id';
        }

        $stmt = $this->db->prepare($sql);
        $params = ['kode' => $kode];

        if ($excludeId !== null) {
            $params['id'] = $excludeId;
        }

        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Tambah alternatif baru
     */
    public function create(array $data): int
    {
        $sql = 'INSERT INTO alternatif (kode, nama, deskripsi, is_active)
                VALUES (:kode, :nama, :deskripsi, :is_active)';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'kode'      => $data['kode'],
            'nama'      => $data['nama'],
            'deskripsi' => $data['deskripsi'],
            'is_active' => $data['is_active'] ?? 1,
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Update alternatif
     */
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE alternatif
                SET kode = :kode,
                    nama = :nama,
                    deskripsi = :deskripsi,
                    is_active = :is_active
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id'        => $id,
            'kode'      => $data['kode'],
            'nama'      => $data['nama'],
            'deskripsi' => $data['deskripsi'],
            'is_active' => $data['is_active'] ?? 1,
        ]);
    }

    /**
     * Hapus alternatif (hard delete with cascading)
     */
    public function delete(int $id): bool
    {
        // Delete related data first
        $sqlDeleteHasilRanking = 'DELETE FROM hasil_ranking WHERE alternatif_id = :id';
        $stmtHasilRanking = $this->db->prepare($sqlDeleteHasilRanking);
        $stmtHasilRanking->execute(['id' => $id]);

        $sqlDeleteBobotAlternatif = 'DELETE FROM bobot_alternatif WHERE alternatif_id = :id';
        $stmtBobotAlternatif = $this->db->prepare($sqlDeleteBobotAlternatif);
        $stmtBobotAlternatif->execute(['id' => $id]);

        $sqlDeletePerbandinganAlternatif = 'DELETE FROM perbandingan_alternatif WHERE alternatif_1_id = :id1 OR alternatif_2_id = :id2';
        $stmtPerbandinganAlternatif = $this->db->prepare($sqlDeletePerbandinganAlternatif);
        $stmtPerbandinganAlternatif->execute(['id1' => $id, 'id2' => $id]);

        // Now delete the alternatif itself
        $sql = 'DELETE FROM alternatif WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Hitung jumlah alternatif aktif
     */
    public function countActive(): int
    {
        $sql = 'SELECT COUNT(*) FROM alternatif WHERE is_active = 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }
}
