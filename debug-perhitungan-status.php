<?php
require_once __DIR__ . '/config/app.php';
require_once ROOT_PATH . '/config/database.php';

echo "<h1>Debug Status Perhitungan & Hasil Ranking</h1>";

try {
    $db = getConnection();
    
    echo "<h2>Daftar Semua Perhitungan:</h2>";
    $sql = 'SELECT p.*, u.nama_lengkap AS nama_user
            FROM perhitungan p
            JOIN users u ON p.user_id = u.id
            ORDER BY p.created_at DESC';
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $perhitungan = $stmt->fetchAll();
    
    if (empty($perhitungan)) {
        echo "<p>Belum ada perhitungan</p>";
    } else {
        echo "<table border='1' cellpadding='10' cellspacing='0'>";
        echo "<tr><th>ID</th><th>Judul</th><th>Tanggal</th><th>Status</th><th>User</th><th>Aksi</th></tr>";
        foreach ($perhitungan as $p) {
            echo "<tr>";
            echo "<td>{$p['id']}</td>";
            echo "<td>{$p['judul']}</td>";
            echo "<td>{$p['tanggal']}</td>";
            echo "<td><strong>" . ($p['status'] ?? 'NULL') . "</strong></td>";
            echo "<td>{$p['nama_user']}</td>";
            echo "<td><a href='?set_selesai={$p['id']}'>Set Status Jadi 'selesai'</a></td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Handle set status to selesai
    if (isset($_GET['set_selesai'])) {
        $id = (int)$_GET['set_selesai'];
        $updateSql = 'UPDATE perhitungan SET status = "selesai" WHERE id = :id';
        $updateStmt = $db->prepare($updateSql);
        $updateStmt->execute(['id' => $id]);
        echo "<p style='color: green; font-weight: bold;'>Status perhitungan ID {$id} berhasil diubah menjadi 'selesai'!</p>";
        echo "<p><a href='debug-perhitungan-status.php'>Refresh</a></p>";
        exit;
    }
    
    echo "<h2>Daftar Hasil Ranking:</h2>";
    $sqlRanking = 'SELECT hr.*, a.kode, a.nama AS nama_alternatif
                   FROM hasil_ranking hr
                   JOIN alternatif a ON hr.alternatif_id = a.id
                   ORDER BY hr.perhitungan_id, hr.ranking ASC';
    $stmtRanking = $db->prepare($sqlRanking);
    $stmtRanking->execute();
    $ranking = $stmtRanking->fetchAll();
    
    if (empty($ranking)) {
        echo "<p>Belum ada data ranking</p>";
    } else {
        echo "<table border='1' cellpadding='10' cellspacing='0'>";
        echo "<tr><th>Perhitungan ID</th><th>Ranking</th><th>Alternatif</th><th>Skor Akhir</th></tr>";
        foreach ($ranking as $r) {
            echo "<tr>";
            echo "<td>{$r['perhitungan_id']}</td>";
            echo "<td>{$r['ranking']}</td>";
            echo "<td>{$r['kode']} - {$r['nama_alternatif']}</td>";
            echo "<td>{$r['skor_akhir']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
} catch (Exception $e) {
    echo "<h2>Error:</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
?>