<?php
/**
 * Model Kriteria
 * Query database untuk manajemen kriteria AHP
 */

require_once ROOT_PATH . 'config/database.php';

class KriteriaModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getConnection();
    }

    /**
     * Ambil semua kriteria (aktif)
     */
    public function getAll(): array
    {
        $sql = 'SELECT id, kode, nama, deskripsi, is_active, created_at, updated_at
                FROM kriteria
                ORDER BY kode ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Ambil kriteria berdasarkan ID
     */
    public function findById(int $id): ?array
    {
        $sql = 'SELECT id, kode, nama, deskripsi, is_active
                FROM kriteria
                WHERE id = :id
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $kriteria = $stmt->fetch();

        return $kriteria ?: null;
    }

    /**
     * Cek apakah kode kriteria sudah ada (untuk create/update)
     */
    public function kodeExists(string $kode, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM kriteria WHERE kode = :kode';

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
     * Tambah kriteria baru
     */
    public function create(array $data): int
    {
        $sql = 'INSERT INTO kriteria (kode, nama, deskripsi, is_active)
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
     * Update kriteria
     */
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE kriteria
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
     * Hapus kriteria (hard delete with cascading)
     */
    public function delete(int $id): bool
    {
        // Delete related data first
        $sqlDeleteBobotAlternatif = 'DELETE FROM bobot_alternatif WHERE kriteria_id = :id';
        $stmtBobotAlternatif = $this->db->prepare($sqlDeleteBobotAlternatif);
        $stmtBobotAlternatif->execute(['id' => $id]);

        $sqlDeletePerbandinganAlternatif = 'DELETE FROM perbandingan_alternatif WHERE kriteria_id = :id';
        $stmtPerbandinganAlternatif = $this->db->prepare($sqlDeletePerbandinganAlternatif);
        $stmtPerbandinganAlternatif->execute(['id' => $id]);

        $sqlDeleteBobotKriteria = 'DELETE FROM bobot_kriteria WHERE kriteria_id = :id';
        $stmtBobotKriteria = $this->db->prepare($sqlDeleteBobotKriteria);
        $stmtBobotKriteria->execute(['id' => $id]);

        $sqlDeletePerbandinganKriteria = 'DELETE FROM perbandingan_kriteria WHERE kriteria_1_id = :id1 OR kriteria_2_id = :id2';
        $stmtPerbandinganKriteria = $this->db->prepare($sqlDeletePerbandinganKriteria);
        $stmtPerbandinganKriteria->execute(['id1' => $id, 'id2' => $id]);

        // Now delete the kriteria itself
        $sql = 'DELETE FROM kriteria WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Hitung jumlah kriteria aktif
     */
    public function countActive(): int
    {
        $sql = 'SELECT COUNT(*) FROM kriteria WHERE is_active = 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }
}
