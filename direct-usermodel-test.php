<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h1>Direct Test</h1>";

// Manually define paths
define('ROOT_PATH', __DIR__ . '/');

require_once ROOT_PATH . 'config/database.php';

echo "<h2>Including UserModel.php...</h2>";
require_once ROOT_PATH . 'models/UserModel.php';

echo "<h2>UserModel class exists?</h2>";
echo class_exists('UserModel') ? "Yes" : "No";

echo "<h2>UserModel methods:</h2>";
echo "<pre>";
print_r(get_class_methods('UserModel'));
echo "</pre>";

echo "<h2>Creating UserModel instance...</h2>";
$userModel = new UserModel();

echo "<h2>Calling getAll()...</h2>";
$users = $userModel->getAll();
echo "<pre>";
print_r($users);
echo "</pre>";
