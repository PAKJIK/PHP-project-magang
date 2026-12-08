<?php
require_once __DIR__ . '/config/app.php';
require_once ROOT_PATH . '/helpers/AhpHelper.php';

// Data uji (contoh perbandingan kriteria)
$matriksKriteria = [
    [1, 3, 5, 7],
    [1/3, 1, 3, 5],
    [1/5, 1/3, 1, 3],
    [1/7, 1/5, 1/3, 1]
];

echo "<h2>Test Perhitungan AHP</h2>";
echo "<h3>Matriks Perbandingan:</h3>";
echo "<pre>";
print_r($matriksKriteria);
echo "</pre>";

$hasil = AhpHelper::hitungSemua($matriksKriteria);

echo "<h3>Hasil Perhitungan:</h3>";
echo "<pre>";
print_r($hasil);
echo "</pre>";
?>