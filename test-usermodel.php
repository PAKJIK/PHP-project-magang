<?php
require_once __DIR__ . '/config/app.php';
require_once ROOT_PATH . 'models/UserModel.php';

echo "<h1>Test UserModel</h1>";

try {
    $userModel = new UserModel();

    echo "<h2>Class Methods:</h2>";
    echo "<pre>";
    print_r(get_class_methods($userModel));
    echo "</pre>";

    echo "<h2>getAll():</h2>";
    $users = $userModel->getAll();
    echo "<pre>";
    print_r($users);
    echo "</pre>";
} catch (Exception $e) {
    echo "<h1>Error:</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<p>" . $e->getTraceAsString() . "</p>";
}
