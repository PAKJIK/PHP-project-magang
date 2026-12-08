<?php
// Test file untuk cek error
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Test Aplikasi SPK AHP</h1>";

echo "<h2>1. Cek PHP Version</h2>";
echo "PHP Version: " . phpversion() . "<br>";

echo "<h2>2. Cek Koneksi Database</h2>";
try {
    $host = 'localhost';
    $dbname = 'spk_ahp_dukcapil';
    $username = 'root';
    $password = '';
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<span style='color: green;'>✅ Koneksi database berhasil!</span><br>";
    
    // Cek tabel users
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    echo "Jumlah user: " . $stmt->fetchColumn() . "<br>";
    
} catch (PDOException $e) {
    echo "<span style='color: red;'>❌ Koneksi database gagal: " . $e->getMessage() . "</span><br>";
    echo "<br><strong>Langkah-langkah perbaikan:</strong><br>";
    echo "1. Pastikan MySQL server berjalan<br>";
    echo "2. Import file database: database/spk_ahp_dukcapil.sql<br>";
    echo "3. Sesuaikan username/password di config/database.php<br>";
}

echo "<h2>3. Cek Struktur Folder</h2>";
$folders = ['config', 'controllers', 'models', 'views', 'helpers', 'assets'];
foreach ($folders as $folder) {
    if (is_dir($folder)) {
        echo "<span style='color: green;'>✅ Folder $folder ada</span><br>";
    } else {
        echo "<span style='color: red;'>❌ Folder $folder tidak ada</span><br>";
    }
}

echo "<h2>4. Cek File Utama</h2>";
$files = [
    'config/database.php',
    'config/app.php',
    'controllers/AuthController.php',
    'controllers/DashboardController.php',
    'controllers/KriteriaController.php',
    'controllers/AlternatifController.php',
    'controllers/AhpController.php',
    'index.php'
];
foreach ($files as $file) {
    if (file_exists($file)) {
        echo "<span style='color: green;'>✅ File $file ada</span><br>";
    } else {
        echo "<span style='color: red;'>❌ File $file tidak ada</span><br>";
    }
}

echo "<br><hr><br>";
echo "<a href='index.php' style='font-size: 18px;'>Buka Aplikasi →</a>";
