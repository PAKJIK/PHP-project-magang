<?php
require_once __DIR__ . '/config/database.php';

try {
    $db = getConnection();
    echo "<h2>Daftar User di Database:</h2>";
    echo "<table border='1' cellpadding='10' cellspacing='0'>";
    echo "<tr><th>ID</th><th>Username</th><th>Nama Lengkap</th><th>Email</th><th>Role</th><th>Aktif?</th></tr>";
    $sql = 'SELECT id, username, nama_lengkap, email, role, is_active FROM users';
    foreach ($db->query($sql) as $row) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['username'] . "</td>";
        echo "<td>" . $row['nama_lengkap'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td><strong>" . $row['role'] . "</strong></td>";
        echo "<td>" . ($row['is_active'] ? 'Ya' : 'Tidak') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<h3>Untuk melihat Master Data, login dengan akun ADMIN:</h3>";
    echo "<ul><li><strong>Username: admin</strong></li><li><strong>Password: admin123</strong></li></ul>";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>