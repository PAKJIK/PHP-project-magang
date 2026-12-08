<?php
require_once __DIR__ . '/config/app.php';
require_once ROOT_PATH . '/models/PerhitunganModel.php';
require_once ROOT_PATH . '/models/BobotKriteriaModel.php';
require_once ROOT_PATH . '/models/BobotAlternatifModel.php';
require_once ROOT_PATH . '/models/KriteriaModel.php';
require_once ROOT_PATH . '/models/AlternatifModel.php';

$id = 2; // Ganti dengan id perhitunganmu

$perhitunganModel = new PerhitunganModel();
$bobotKriteriaModel = new BobotKriteriaModel();
$bobotAlternatifModel = new BobotAlternatifModel();
$kriteriaModel = new KriteriaModel();
$alternatifModel = new AlternatifModel();

$perhitungan = $perhitunganModel->findById($id);
$kriteria = $kriteriaModel->getAll();
$alternatif = $alternatifModel->getAll();
$bobotKriteria = $bobotKriteriaModel->getByPerhitunganId($id);
$bobotAlternatif = $bobotAlternatifModel->getBobotByPerhitunganId($id);

echo "<h2>Debug Perhitungan ID: $id</h2>";
echo "<h3>Perhitungan:</h3><pre>";
print_r($perhitungan);
echo "</pre>";
echo "<h3>Bobot Kriteria:</h3><pre>";
print_r($bobotKriteria);
echo "</pre>";
echo "<h3>Bobot Alternatif (per Kriteria):</h3><pre>";
print_r($bobotAlternatif);
echo "</pre>";

// Hitung manual untuk debug
$bobotKriteriaArr = [];
foreach ($bobotKriteria as $bk) {
    $bobotKriteriaArr[$bk['kriteria_id']] = (float)$bk['bobot'];
}

echo "<h3>Perhitungan Manual Skor Akhir:</h3>";
$skorAkhir = [];
foreach ($alternatif as $alt) {
    $total = 0;
    foreach ($kriteria as $krit) {
        if (isset($bobotAlternatif[$krit['id']][$alt['id']]) && isset($bobotKriteriaArr[$krit['id']])) {
            $bobotAlt = (float)$bobotAlternatif[$krit['id']][$alt['id']];
            $bobotKrit = (float)$bobotKriteriaArr[$krit['id']];
            $total += $bobotAlt * $bobotKrit;
            echo "Alt: {$alt['nama']}, Krit: {$krit['nama']} → $bobotAlt * $bobotKrit = " . ($bobotAlt * $bobotKrit) . "<br>";
        }
    }
    $skorAkhir[] = [
        'nama' => $alt['nama'],
        'total' => $total
    ];
}

echo "<h4>Hasil Skor Akhir:</h4><pre>";
print_r($skorAkhir);
echo "</pre>";
?>