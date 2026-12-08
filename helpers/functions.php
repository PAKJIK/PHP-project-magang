<?php
/**
 * Fungsi bantu global
 */

/**
 * Escape output HTML (cegah XSS)
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect dengan header Location
 */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/**
 * Generate URL aplikasi
 */
function url(string $path = ''): string
{
    return BASE_URL . 'index.php?url=' . ltrim($path, '/');
}

/**
 * Cek apakah request method POST
 */
function isPost(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/**
 * Validasi field wajib diisi
 *
 * @param array $fields ['nama_field' => 'Label']
 * @return array Daftar error
 */
function validateRequired(array $data, array $fields): array
{
    $errors = [];

    foreach ($fields as $field => $label) {
        if (!isset($data[$field]) || trim((string) $data[$field]) === '') {
            $errors[$field] = $label . ' wajib diisi.';
        }
    }

    return $errors;
}

/**
 * Format angka desimal untuk tampilan
 */
function formatDecimal(float|string|null $value, int $decimals = 4): string
{
    $formatted = number_format((float) ($value ?? 0), $decimals, ',', '.');
    // Hilangkan nol trailing di belakang koma, dan koma jika tidak ada desimal
    $formatted = rtrim(rtrim($formatted, '0'), ',');
    return $formatted;
}

/**
 * Format tanggal ke bahasa Indonesia
 */
function formatTanggal(?string $date, string $format = 'd F Y'): string
{
    if (!$date) {
        return '-';
    }

    $timestamp = strtotime($date);

    if ($format === 'd F Y') {
        $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                  'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        return date('d', $timestamp) . ' ' . $bulan[(int) date('n', $timestamp)] . ' ' . date('Y', $timestamp);
    }

    return date($format, $timestamp);
}

/**
 * Label badge status penilaian
 */
function statusBadge(string $status): string
{
    $map = [
        'draft'             => '<span class="badge bg-secondary">Draft</span>',
        'kriteria_selesai'  => '<span class="badge bg-warning text-dark">Kriteria Selesai</span>',
        'selesai'           => '<span class="badge bg-success">Selesai</span>',
    ];

    return $map[$status] ?? '<span class="badge bg-light text-dark">' . e($status) . '</span>';
}
