<?php
/**
 * Helper Perhitungan AHP
 * Berisi fungsi-fungsi untuk perhitungan metode Analytical Hierarchy Process
 */

class AhpHelper
{
    /**
     * Tabel Random Index (RI) berdasarkan Saaty
     */
    private static array $randomIndex = [
        1 => 0.00,
        2 => 0.00,
        3 => 0.58,
        4 => 0.90,
        5 => 1.12,
        6 => 1.24,
        7 => 1.32,
        8 => 1.41,
        9 => 1.45,
        10 => 1.49
    ];

    /**
     * Hitung total kolom matriks
     */
    public static function hitungTotalKolom(array $matriks): array
    {
        $totalKolom = [];
        $n = count($matriks);

        for ($j = 0; $j < $n; $j++) {
            $total = 0;
            for ($i = 0; $i < $n; $i++) {
                $total += $matriks[$i][$j];
            }
            $totalKolom[$j] = $total;
        }

        return $totalKolom;
    }

    /**
     * Normalisasikan matriks perbandingan
     */
    public static function normalisasiMatriks(array $matriks, array $totalKolom): array
    {
        $matriksNormalisasi = [];
        $n = count($matriks);

        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $matriksNormalisasi[$i][$j] = $matriks[$i][$j] / $totalKolom[$j];
            }
        }

        return $matriksNormalisasi;
    }

    /**
     * Hitung priority vector (bobot)
     */
    public static function hitungPriorityVector(array $matriksNormalisasi): array
    {
        $priorityVector = [];
        $n = count($matriksNormalisasi);

        for ($i = 0; $i < $n; $i++) {
            $totalBaris = 0;
            for ($j = 0; $j < $n; $j++) {
                $totalBaris += $matriksNormalisasi[$i][$j];
            }
            $priorityVector[$i] = $totalBaris / $n;
        }

        return $priorityVector;
    }

    /**
     * Hitung eigen value max (λ max)
     */
    public static function hitungEigenValueMax(array $totalKolom, array $priorityVector): float
    {
        $eigenValueMax = 0;
        $n = count($totalKolom);

        for ($i = 0; $i < $n; $i++) {
            $eigenValueMax += $totalKolom[$i] * $priorityVector[$i];
        }

        return $eigenValueMax;
    }

    /**
     * Hitung Consistency Index (CI)
     */
    public static function hitungConsistencyIndex(float $eigenValueMax, int $n): float
    {
        if ($n <= 1) {
            return 0;
        }
        return ($eigenValueMax - $n) / ($n - 1);
    }

    /**
     * Hitung Consistency Ratio (CR)
     */
    public static function hitungConsistencyRatio(float $ci, int $n): float
    {
        if ($n <= 2) {
            return 0;
        }

        $ri = self::$randomIndex[$n] ?? 0.00;

        if ($ri == 0) {
            return 0;
        }

        return $ci / $ri;
    }

    /**
     * Cek apakah konsisten (CR ≤ 0.1)
     */
    public static function isKonsisten(float $cr): bool
    {
        return $cr <= 0.1;
    }

    /**
     * Dapatkan Random Index (RI)
     */
    public static function getRandomIndex(int $n): float
    {
        return self::$randomIndex[$n] ?? 0.00;
    }

    /**
     * Lakukan semua perhitungan AHP sekaligus
     */
    public static function hitungSemua(array $matriks): array
    {
        $n = count($matriks);

        $totalKolom = self::hitungTotalKolom($matriks);
        $matriksNormalisasi = self::normalisasiMatriks($matriks, $totalKolom);
        $priorityVector = self::hitungPriorityVector($matriksNormalisasi);
        $eigenValueMax = self::hitungEigenValueMax($totalKolom, $priorityVector);
        $ci = self::hitungConsistencyIndex($eigenValueMax, $n);
        $cr = self::hitungConsistencyRatio($ci, $n);
        $isKonsisten = self::isKonsisten($cr);

        return [
            'matriks' => $matriks,
            'totalKolom' => $totalKolom,
            'matriksNormalisasi' => $matriksNormalisasi,
            'priorityVector' => $priorityVector,
            'eigenValueMax' => $eigenValueMax,
            'ci' => $ci,
            'cr' => $cr,
            'isKonsisten' => $isKonsisten,
            'n' => $n
        ];
    }
}
