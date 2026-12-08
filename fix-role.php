<?php
/**
 * Script untuk memastikan role admin benar!
 */

require_once __DIR__ . '/config/database.php';

try {
    $db = getConnection();
    echo "<h1>Fix Role Admin</h1>";

    // 1. Pastikan kolom role ada
    echo "<h2>1. Cek Kolom Role:</h2>";
    $checkColumn = $db->query("SHOW COLUMNS FROM users LIKE 'role'");
    $hasRole = $checkColumn->rowCount() > 0;
    if (!$hasRole) {
        echo "<p>Menambah kolom role...</p>";
        $db->exec("ALTER TABLE users ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user' AFTER email");
        echo "<p>Kolom role berhasil ditambah!</p>";
    } else {
        echo "<p>Kolom role sudah ada!</p>";
    }

    // 2. Pastikan user 'admin' punya role 'admin'
    echo "<h2>2. Update User Admin:</h2>";
    $stmt = $db->prepare("UPDATE users SET role = 'admin' WHERE username = 'admin'");
    $stmt->execute();
    echo "<p>User admin diupdate!</p>";

    // 3. Pastikan user 'user' punya role 'user'
    echo "<h2>3. Update User Biasa:</h2>";
    $stmt = $db->prepare("UPDATE users SET role = 'user' WHERE username = 'user'");
    $stmt->execute();
    echo "<p>User user diupdate!</p>";

    // 4. Tampilkan semua user
    echo "<h2>4. Semua User di Database:</h2>";
    $sql = "SELECT id, username, nama_lengkap, email, role, is_active FROM users";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $users = $stmt->fetchAll();

    echo "<table border='1' cellpadding='10' cellspacing='0'>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>Aktif?</th>
        </tr>";
    foreach ($users as $u) {
        echo "<tr>
            <td>{$u['id']}</td>
            <td>{$u['username']}</td>
            <td>{$u['nama_lengkap']}</td>
            <td>{$u['email']}</td>
            <td><strong>" . ($u['role'] ?? 'NULL') . "</strong></td>
            <td>" . ($u['is_active'] ? 'Ya' : 'Tidak') . "</td>
        </tr>";
    }
    echo "</table>";

    echo "<h2>Selesai!</h2>";
    echo "<p><a href='force-logout.php'>Force Logout</a></p>";
    echo "<p><a href='index.php?url=auth/login'>Go to Login</a></p>";

} catch (PDOException $e) {
    echo "<h1>Error!</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
}
