<?php
/**
 * Konfigurasi Aplikasi
 * SPK AHP — Dukcapil Kabupaten Agam
 */

// Nama aplikasi
define('APP_NAME', 'SPK AHP Dukcapil Agam');

// Versi aplikasi
define('APP_VERSION', '1.0.0');

// Base URL — deteksi otomatis dari request
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$scriptDir = ($scriptDir === '/') ? '' : $scriptDir;
define('BASE_URL', $protocol . '://' . $host . $scriptDir . '/');

// Path root aplikasi
define('ROOT_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);

// Path upload
define('UPLOAD_PATH', ROOT_PATH . 'uploads' . DIRECTORY_SEPARATOR);

// Threshold Consistency Ratio AHP (standar Saaty)
define('CR_THRESHOLD', 0.1);

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Session configuration
$sessionPath = ROOT_PATH . 'tmp' . DIRECTORY_SEPARATOR . 'sessions';
if (!is_dir($sessionPath)) {
    mkdir($sessionPath, 0777, true);
}
session_save_path($sessionPath);

// Error reporting (matikan di production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
