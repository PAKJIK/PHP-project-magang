<?php
require_once __DIR__ . '/config/app.php';
require_once ROOT_PATH . '/helpers/Session.php';
require_once ROOT_PATH . '/helpers/Auth.php';

Session::start();

echo "<h1>Session Debug</h1>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<h2>Auth::user():</h2>";
echo "<pre>";
print_r(Auth::user());
echo "</pre>";

echo "<p><a href='" . url('auth/logout') . "'>Logout Now</a></p>";
