<?php
require_once __DIR__ . '/config/app.php';
require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/helpers/Session.php';
require_once ROOT_PATH . '/helpers/Auth.php';

Session::start();

echo "<h1>Check Everything!</h1>";

// 1. Check Database Users
echo "<h2>Database Users:</h2>";
try {
    $db = getConnection();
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
} catch (Exception $e) {
    echo "<p>Error: " . $e->getMessage() . "</p>";
}

// 2. Check Current Session
echo "<h2>Current Session:</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// 3. Check Auth::user()
echo "<h2>Auth::user():</h2>";
echo "<pre>";
print_r(Auth::user());
echo "</pre>";

// 4. Links
echo "<h2>Links:</h2>";
echo "<p><a href='force-logout.php'>Force Logout</a></p>";
echo "<p><a href='fix-role.php'>Fix Roles</a></p>";
echo "<p><a href='index.php?url=auth/login'>Go to Login</a></p>";
