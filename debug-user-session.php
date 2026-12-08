<?php
require_once __DIR__ . '/config/app.php';
require_once ROOT_PATH . '/helpers/Session.php';
require_once ROOT_PATH . '/helpers/Auth.php';

Session::start();

echo "<h1>USER SESSION DEBUG</h1>";

echo "<h2>_SESSION:</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<h2>Auth::user():</h2>";
$user = Auth::user();
echo "<pre>";
print_r($user);
echo "</pre>";

echo "<h2>Role Check:</h2>";
if ($user) {
    echo "User exists!<br>";
    if (isset($user['role'])) {
        echo "Role is set: " . $user['role'] . "<br>";
        echo "Role === 'admin'? " . ($user['role'] === 'admin' ? 'YES' : 'NO') . "<br>";
    } else {
        echo "Role is NOT set!<br>";
    }
} else {
    echo "User is NOT logged in!<br>";
}

echo "<p><a href='force-logout.php'>Force Logout</a></p>";
echo "<p><a href='index.php?url=auth/login'>Login</a></p>";
