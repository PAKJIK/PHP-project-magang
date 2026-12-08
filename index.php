<?php
/**
 * Front Controller & Router
 * Entry point aplikasi SPK AHP
 */

require_once __DIR__ . '/config/app.php';
require_once ROOT_PATH . 'config/database.php';
require_once ROOT_PATH . 'helpers/Session.php';
require_once ROOT_PATH . 'helpers/Flash.php';
require_once ROOT_PATH . 'helpers/Auth.php';
require_once ROOT_PATH . 'helpers/functions.php';
require_once ROOT_PATH . 'helpers/AhpHelper.php';

Session::start();

// Parse URL routing: index.php?url=controller/method
$url = $_GET['url'] ?? 'auth/login';
$url = rtrim(filter_var($url, FILTER_SANITIZE_URL), '/');
$urlParts = explode('/', $url);

$controllerName = ucfirst($urlParts[0] ?? 'auth') . 'Controller';
$methodName = $urlParts[1] ?? 'index';
$params = array_slice($urlParts, 2);

$controllerFile = ROOT_PATH . 'controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    http_response_code(404);
    echo '<h1>404 — Halaman tidak ditemukan</h1>';
    exit;
}

require_once $controllerFile;

if (!class_exists($controllerName)) {
    http_response_code(500);
    echo '<h1>500 — Controller tidak ditemukan</h1>';
    exit;
}

$controller = new $controllerName();

if (!method_exists($controller, $methodName)) {
    http_response_code(404);
    echo '<h1>404 — Method tidak ditemukan</h1>';
    exit;
}

call_user_func_array([$controller, $methodName], $params);
