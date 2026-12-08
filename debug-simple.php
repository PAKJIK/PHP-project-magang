<?php
// Super simple debug file
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔍 Debug Sederhana</h1>";

echo "<h2>1. Cek Path</h2>";
echo "__DIR__: " . __DIR__ . "<br>";
echo "ROOT_PATH: " . dirname(__DIR__) . DIRECTORY_SEPARATOR . "<br>";

echo "<h2>2. Cek File Exist</h2>";
$files_to_check = [
    'config/app.php',
    'config/database.php',
    'helpers/Session.php',
    'helpers/Flash.php',
    'helpers/Auth.php',
    'helpers/functions.php',
    'helpers/AhpHelper.php',
    'controllers/AuthController.php',
    'models/UserModel.php'
];

foreach ($files_to_check as $file) {
    $full_path = __DIR__ . DIRECTORY_SEPARATOR . $file;
    if (file_exists($full_path)) {
        echo "<span style='color:green;'>✅ $file</span><br>";
    } else {
        echo "<span style='color:red;'>❌ $file</span><br>";
    }
}

echo "<hr>";
echo "<h2>3. Coba Include Satu Per Satu</h2>";

try {
    echo "include config/app.php... ";
    require_once __DIR__ . '/config/app.php';
    echo "<span style='color:green;'>OK!</span><br>";

    echo "include config/database.php... ";
    require_once __DIR__ . '/config/database.php';
    echo "<span style='color:green;'>OK!</span><br>";

    echo "include helpers/Session.php... ";
    require_once __DIR__ . '/helpers/Session.php';
    echo "<span style='color:green;'>OK!</span><br>";

    echo "include helpers/Flash.php... ";
    require_once __DIR__ . '/helpers/Flash.php';
    echo "<span style='color:green;'>OK!</span><br>";

    echo "include helpers/Auth.php... ";
    require_once __DIR__ . '/helpers/Auth.php';
    echo "<span style='color:green;'>OK!</span><br>";

    echo "include helpers/functions.php... ";
    require_once __DIR__ . '/helpers/functions.php';
    echo "<span style='color:green;'>OK!</span><br>";

    echo "include helpers/AhpHelper.php... ";
    require_once __DIR__ . '/helpers/AhpHelper.php';
    echo "<span style='color:green;'>OK!</span><br>";

    echo "Session::start()... ";
    Session::start();
    echo "<span style='color:green;'>OK!</span><br>";

} catch (Exception $e) {
    echo "<span style='color:red;'>ERROR: " . $e->getMessage() . "</span><br>";
    echo "File: " . $e->getFile() . "<br>";
    echo "Line: " . $e->getLine() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

echo "<hr>";
echo "<h2>4. Coba Koneksi Database</h2>";
try {
    $pdo = getConnection();
    echo "<span style='color:green;'>✅ Koneksi database berhasil!</span><br>";

    // Cek tabel users
    $stmt = $pdo->query("SELECT * FROM users LIMIT 1");
    $user = $stmt->fetch();
    if ($user) {
        echo "User ditemukan: " . $user['username'] . "<br>";
    }

} catch (Exception $e) {
    echo "<span style='color:red;'>❌ Database error: " . $e->getMessage() . "</span><br>";
    echo "<br><strong>Pastikan:</strong><br>";
    echo "1. MySQL berjalan<br>";
    echo "2. Database 'spk_ahp_dukcapil' sudah dibuat<br>";
    echo "3. File database/spk_ahp_dukcapil.sql sudah diimport<br>";
}

echo "<hr>";
echo "<a href='index.php'>Buka index.php →</a> | ";
echo "<a href='test.php'>Buka test.php →</a>";
