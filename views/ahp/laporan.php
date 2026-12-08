<?php
/**
 * @var array $perhitungan
 * @var array $kriteria
 * @var array $alternatif
 * @var array $ranking
 * @var array $matriksPerbandinganKriteria
 * @var array $bobotKriteriaList
 * @var array $peringkatKriteria
 * @var float $totalBobotKriteria
 * @var array $matriksPerbandinganAlternatifPerKriteria
 * @var array $bobotAlternatifData
 * @var array $bobotKriteriaById
 * @var array $nilaiPrioritasAlternatif
 * @var array $hasilPerhitunganAHP
 * @var int $nKriteria
 * @var float $riKriteria
 */
$numTable = 0;
$nextTable = function () use (&$numTable): string {
    $numTable++;
    return 'Tabel 4.' . sprintf('%02d', $numTable);
};
?>

<!-- Page Header -->
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="fas fa-file-contract me-2 text-primary"></i>Rancangan Output Laporan AHP 
        </h4>
        <p class="text-muted mb-0 small">
            <?= e($perhitungan['judul']) ?> • <?= formatTanggal($perhitungan['tanggal']) ?> • Oleh: <?= e($perhitungan['nama_user']) ?>
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= e(url('ahp/laporan_list')) ?>" class="btn btn-outline-secondary shadow-sm">
            <i class="fas fa-arrow-left me-2"></i>Daftar Laporan
        </a>
        <a href="<?= e(url('ahp/download_pdf/' . $perhitungan['id'])) ?>" class="btn btn-danger shadow-sm">
            <i class="fas fa-file-pdf me-2"></i>PDF
        </a>
        <button onclick="window.print()" class="btn btn-primary shadow-sm">
            <i class="fas fa-print me-2"></i>Cetak
        </button>
    </div>
</div>

<!-- Identitas Laporan -->
<div class="card border-0 shadow-sm mb-4 laporan-identitas">
    <div class="card-body">
        <div class="row g-3 align-items-center">
            <div class="col-auto d-none d-md-block">
                <img src="<?= e(BASE_URL) ?>assets/img/logo-agam.png" alt="Logo Kabupaten Agam" class="logo-agam-laporan">
            </div>
            <div class="col">
                <h5 class="fw-bold mb-1">
                    Sistem Pendukung Keputusan Penentuan Prioritas Layanan Administrasi Kependudukan
                </h5>
                <p class="text-muted small mb-1">
                    Dinas Kependudukan dan Pencatatan Sipil Kabupaten Agam
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge bg-primary"><?= e($perhitungan['status']) ?></span>
                    <span class="badge bg-light text-dark border">
                        Tanggal Perhitungan: <?= formatTanggal($perhitungan['tanggal']) ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Isi Tabel -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0 pt-3 pb-0">
        <h6 class="fw-bold mb-0">
            <i class="fas fa-list me-2 text-primary"></i>Daftar Isi Tabel Laporan
        </h6>
    </div>
    <div class="card-body">
        <ol class="mb-0 laporan-toc">
            <li><a href="#laporan-kriteria">Laporan Data Kriteria</a></li>
            <li><a href="#laporan-alternatif">Laporan Data Alternatif</a></li>
            <li><a href="#laporan-perbandingan-kriteria">Laporan Perbandingan Kriteria</a></li>
            <li><a href="#laporan-bobot-kriteria">Laporan Bobot Kriteria</a></li>
            <li><a href="#laporan-perbandingan-alternatif">Laporan Perbandingan Alternatif Berdasarkan Kriteria</a></li>
            <li><a href="#laporan-bobot-alternatif">Laporan Bobot Alternatif</a></li>
            <li><a href="#laporan-hasil-perhitungan-ahp">Laporan Hasil Perhitungan AHP</a></li>
            <li><a href="#laporan-hasil-prioritas">Laporan Hasil Prioritas Layanan Administrasi Kependudukan</a></li>
        </ol>
    </div>
</div>

<!-- 1. Laporan Data Kriteria -->
<section id="laporan-kriteria" class="mb-5 scroll-mt">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 pt-3 pb-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-list-check me-2 text-primary"></i>1. Laporan Data Kriteria
            </h6>
        </div>
        <div class="card-body">
            <p class="small text-muted mb-2 text-center laporan-caption">
                <strong><?= $nextTable() ?></strong> Rancangan Laporan Data Kriteria
            </p>
            <div class="table-responsive">
                <table class="table table-bordered align-middle laporan-table">
                    <thead class="laporan-thead">
                        <tr>
                            <th class="text-center" style="width: 60px;">No</th>
                            <th class="text-center" style="width: 100px;">Kode Kriteria</th>
                            <th>Nama Kriteria</th>
                            <th class="text-center" style="width: 120px;">Jenis</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($kriteria as $k): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td class="text-center fw-semibold"><?= e($k['kode']) ?></td>
                                <td><?= e($k['nama']) ?></td>
                                <td class="text-center">
                                    <span class="badge bg-success">Benefit</span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($kriteria)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">Data kriteria belum tersedia.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- 2. Laporan Data Alternatif -->
<section id="laporan-alternatif" class="mb-5 scroll-mt">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 pt-3 pb-0">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-layer-group me-2 text-primary"></i>2. Laporan Data Alternatif
            </h6>
        </div>
        <div class="card-body">
            <p class="small text-muted mb-2 text-center laporan-caption">
                <strong><?= $nextTable() ?></strong> Rancangan Laporan Data Alternatif
            </p>
            <div class="table-responsive">
                <table class="table table-bordered align-middle laporan-table">
                    <thead class="laporan-thead">
                        <tr>
                            <th class="text-center" style="width: 60px;">No</th>
                            <th class="text-center" style="width: 100px;">Kode Alternatif</th>
                            <th>Nama Layanan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($alternatif as $a): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td class="text-center fw-semibold"><?= e($a['kode']) ?></td>
                                <td><?= e($a['nama']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($alternatif)): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted py-3">Data alternatif belum tersedia.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- 3. Laporan Perbandingan Kriteria -->
<section id="laporan-perbandingan-kriteria" class="mb-5 scroll-mt">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 pt-3 pb-0">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-table-cells me-2 text-primary"></i>3. Laporan Perbandingan Kriteria
            </h6>
        </div>
        <div class="card-body">
            <p class="small text-muted mb-2 text-center laporan-caption">
                <strong><?= $nextTable() ?></strong> Rancangan Laporan Perbandingan Kriteria
            </p>
            <div class="table-responsive">
                <table class="table table-bordered align-middle laporan-table">
                    <thead class="laporan-thead">
                        <tr>
                            <th class="text-center" style="min-width: 240px;">Kriteria</th>
                            <?php foreach ($kriteria as $k): ?>
                                <th class="text-center" style="min-width: 100px;">
                                    <?= e($k['kode']) ?>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $n = count($kriteria); ?>
                        <?php for ($i = 0; $i < $n; $i++): ?>
                            <tr>
                                <td class="text-start">
                                    <span class="fw-semibold"><?= e($kriteria[$i]['kode']) ?></span>
                                    <span class="text-muted small ms-1">– <?= e($kriteria[$i]['nama']) ?></span>
                                </td>
                                <?php for ($j = 0; $j < $n; $j++): ?>
                                    <?php $nilai = isset($matriksPerbandinganKriteria[$i][$j]) ? (float)$matriksPerbandinganKriteria[$i][$j] : 0; ?>
                                    <td class="text-center laporan-matriks-cell <?= ($i === $j) ? 'laporan-matriks-diagonal' : '' ?>">
                                        <?= $nilai > 0 ? formatDecimal($nilai, 3) : '…' ?>
                                    </td>
                                <?php endfor; ?>
                            </tr>
                        <?php endfor; ?>
                        <?php if ($n === 0): ?>
                            <tr>
                                <td class="text-center text-muted py-3" colspan="<?= count($kriteria) + 1 ?>">Data kriteria belum tersedia.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <p class="laporan-keterangan small">
                <strong>Keterangan:</strong>
                Nilai pada tabel merupakan nilai perbandingan berpasangan antar kriteria yang digunakan sebagai input dalam proses AHP.
            </p>
        </div>
    </div>
</section>

<!-- 4. Laporan Bobot Kriteria -->
<section id="laporan-bobot-kriteria" class="mb-5 scroll-mt">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 pt-3 pb-0">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-chart-column me-2 text-primary"></i>4. Laporan Bobot Kriteria
            </h6>
        </div>
        <div class="card-body">
            <p class="small text-muted mb-2 text-center laporan-caption">
                <strong><?= $nextTable() ?></strong> Rancangan Laporan Bobot Kriteria
            </p>
            <div class="table-responsive">
                <table class="table table-bordered align-middle laporan-table">
                    <thead class="laporan-thead">
                        <tr>
                            <th class="text-center" style="width: 60px;">No</th>
                            <th class="text-center" style="width: 90px;">Kode</th>
                            <th>Nama Kriteria</th>
                            <th class="text-end" style="width: 160px;">Bobot Prioritas</th>
                            <th class="text-center" style="width: 110px;">Peringkat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; $total = 0; foreach ($bobotKriteriaList as $bk): ?>
                            <?php $total += (float)$bk['bobot'] ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td class="text-center fw-semibold"><?= e($bk['kode']) ?></td>
                                <td><?= e($bk['nama']) ?></td>
                                <td class="text-end laporan-matriks-cell">
                                    <?= formatDecimal((float)$bk['bobot'], 4) ?>
                                </td>
                                <td class="text-center">
                                    <span class="rank-badge
                                        <?php if (($peringkatKriteria[$bk['kriteria_id']] ?? 0) === 1): ?>rank-1
                                        <?php elseif (($peringkatKriteria[$bk['kriteria_id']] ?? 0) === 2): ?>rank-2
                                        <?php elseif (($peringkatKriteria[$bk['kriteria_id']] ?? 0) === 3): ?>rank-3
                                        <?php endif; ?>">
                                        <?= e($peringkatKriteria[$bk['kriteria_id']] ?? '-') ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($bobotKriteriaList)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">Data bobot kriteria belum tersedia. Lakukan perhitungan dan simpan kriteria terlebih dahulu.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                    <?php if (!empty($bobotKriteriaList)): ?>
                        <tfoot class="laporan-tfoot">
                            <tr>
                                <th class="text-end" colspan="3">Total</th>
                                <th class="text-end"><?= formatDecimal($totalBobotKriteria, 4) ?></th>
                                <th class="text-center">1,000</th>
                            </tr>
                        </tfoot>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- 5. Laporan Perbandingan Alternatif (per Kriteria) -->
<section id="laporan-perbandingan-alternatif" class="mb-5 scroll-mt">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 pt-3 pb-0">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-table-cells-large me-2 text-primary"></i>5. Laporan Perbandingan Alternatif Berdasarkan Kriteria
            </h6>
        </div>
        <div class="card-body">
            <?php $mA = count($alternatif); ?>
            <?php if (empty($kriteria)): ?>
                <p class="text-muted mb-0">Data kriteria belum tersedia.</p>
            <?php else: ?>
                <?php foreach ($kriteria as $k): ?>
                    <div class="mb-4">
                        <p class="small text-muted mb-2 text-center laporan-caption">
                            <strong><?= $nextTable() ?></strong>
                            Rancangan Laporan Perbandingan Alternatif Berdasarkan Kriteria
                            <span class="text-primary fw-semibold"><?= e($k['nama']) ?></span>
                        </p>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle laporan-table">
                                <thead class="laporan-thead">
                                    <tr>
                                        <th class="text-center" style="min-width: 200px;">Alternatif</th>
                                        <?php foreach ($alternatif as $a): ?>
                                            <th class="text-center" style="min-width: 90px;"><?= e($a['kode']) ?></th>
                                        <?php endforeach; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php for ($i = 0; $i < $mA; $i++): ?>
                                        <tr>
                                            <td class="text-start">
                                                <span class="fw-semibold"><?= e($alternatif[$i]['kode']) ?></span>
                                                <span class="text-muted small ms-1">– <?= e($alternatif[$i]['nama']) ?></span>
                                            </td>
                                            <?php
                                            $matriks = $matriksPerbandinganAlternatifPerKriteria[$k['id']] ?? [];
                                            ?>
                                            <?php for ($j = 0; $j < $mA; $j++): ?>
                                                <?php $nilai = isset($matriks[$i][$j]) ? (float)$matriks[$i][$j] : 0; ?>
                                                <td class="text-center laporan-matriks-cell <?= ($i === $j) ? 'laporan-matriks-diagonal' : '' ?>">
                                                    <?= $nilai > 0 ? formatDecimal($nilai, 3) : '…' ?>
                                                </td>
                                            <?php endfor; ?>
                                        </tr>
                                    <?php endfor; ?>
                                    <?php if ($mA === 0): ?>
                                        <tr>
                                            <td colspan="<?= count($alternatif) + 1 ?>" class="text-center text-muted py-3">Data alternatif belum tersedia.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <p class="laporan-keterangan small">
                            <strong>Kriteria:</strong>
                            <?= e($k['kode']) ?> – <?= e($k['nama']) ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- 6. Laporan Bobot Alternatif -->
<section id="laporan-bobot-alternatif" class="mb-5 scroll-mt">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 pt-3 pb-0">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-chart-pie me-2 text-primary"></i>6. Laporan Bobot Alternatif
            </h6>
        </div>
        <div class="card-body">
            <p class="small text-muted mb-2 text-center laporan-caption">
                <strong><?= $nextTable() ?></strong> Rancangan Laporan Bobot Alternatif
            </p>
            <div class="table-responsive">
                <table class="table table-bordered align-middle laporan-table laporan-table-small">
                    <thead class="laporan-thead">
                        <tr>
                            <th class="text-center" style="width: 50px;">No</th>
                            <th class="text-center" style="width: 80px;">Kode</th>
                            <th>Nama Layanan</th>
                            <?php foreach ($kriteria as $k): ?>
                                <th class="text-center" style="min-width: 90px;">
                                    <span class="d-block fw-bold"><?= e($k['kode']) ?></span>
                                    <span class="d-block small fw-normal text-light-66">
                                        (bobot: <?= formatDecimal($bobotKriteriaById[$k['id']] ?? 0, 3) ?>)
                                    </span>
                                </th>
                            <?php endforeach; ?>
                            <th class="text-center" style="min-width: 110px;">Nilai Prioritas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($alternatif as $a): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td class="text-center fw-semibold"><?= e($a['kode']) ?></td>
                                <td><?= e($a['nama']) ?></td>
                                <?php foreach ($kriteria as $k): ?>
                                    <?php $ba = isset($bobotAlternatifData[$k['id']][$a['id']]) ? (float)$bobotAlternatifData[$k['id']][$a['id']] : 0; ?>
                                    <td class="text-end laporan-matriks-cell">
                                        <?= $ba > 0 ? formatDecimal($ba, 4) : '…' ?>
                                    </td>
                                <?php endforeach; ?>
                                <td class="text-end fw-semibold laporan-priority-cell">
                                    <?= formatDecimal($nilaiPrioritasAlternatif[$a['id']] ?? 0, 4) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($alternatif)): ?>
                            <tr>
                                <td colspan="<?= 3 + count($kriteria) + 1 ?>" class="text-center text-muted py-3">
                                    Data alternatif belum tersedia.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- 7. Laporan Hasil Perhitungan AHP -->
<section id="laporan-hasil-perhitungan-ahp" class="mb-5 scroll-mt">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 pt-3 pb-0">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-calculator me-2 text-primary"></i>7. Laporan Hasil Perhitungan AHP
            </h6>
        </div>
        <div class="card-body">
            <p class="small text-muted mb-2 text-center laporan-caption">
                <strong><?= $nextTable() ?></strong> Rancangan Laporan Hasil Perhitungan AHP
            </p>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle laporan-table">
                            <thead class="laporan-thead">
                                <tr>
                                    <th class="text-center" style="width: 60px;">No</th>
                                    <th>Komponen Perhitungan</th>
                                    <th class="text-end" style="width: 220px;">Nilai</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($hasilPerhitunganAHP as $h): ?>
                                    <tr>
                                        <td class="text-center"><?= $no++ ?></td>
                                        <td><?= e($h['label']) ?></td>
                                        <?php if ($h['format'] === 'decimal'): ?>
                                            <td class="text-end fw-semibold laporan-matriks-cell">
                                                <?= formatDecimal($h['value'], 4) ?>
                                            </td>
                                        <?php else: ?>
                                            <td class="text-end">
                                                <?php if ($h['value'] === 'Konsisten'): ?>
                                                    <span class="badge bg-success"><?= e($h['value']) ?></span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger"><?= e($h['value']) ?></span>
                                                <?php endif; ?>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <p class="laporan-keterangan small mb-0">
                        <strong>Keterangan:</strong>
                        Random Index (RI) untuk n = <?= $nKriteria ?> adalah
                        <strong><?= formatDecimal($riKriteria, 2) ?></strong> sesuai standar Tabel RI Saaty.
                        Konsistensi dinyatakan <strong>baik</strong> apabila Consistency Ratio (CR) ≤ 0,10.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 8. Laporan Hasil Prioritas Layanan -->
<section id="laporan-hasil-prioritas" class="mb-4 scroll-mt">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 pt-3 pb-0">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-ranking-star me-2 text-warning"></i>8. Laporan Hasil Prioritas Layanan Administrasi Kependudukan
            </h6>
        </div>
        <div class="card-body">
            <p class="small text-muted mb-2 text-center laporan-caption">
                <strong><?= $nextTable() ?></strong> Rancangan Laporan Hasil Prioritas Layanan Administrasi Kependudukan
            </p>
            <div class="table-responsive">
                <table class="table table-bordered align-middle laporan-table">
                    <thead class="laporan-thead">
                        <tr>
                            <th class="text-center" style="width: 100px;">Peringkat</th>
                            <th class="text-center" style="width: 100px;">Kode</th>
                            <th>Nama Layanan</th>
                            <th class="text-end" style="width: 150px;">Nilai Prioritas</th>
                            <th class="text-center" style="width: 140px;">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($ranking)): ?>
                            <?php foreach ($ranking as $item): ?>
                                <tr class="<?= ($item['ranking'] ?? 0) === 1 ? 'table-warning-light' : '' ?>">
                                    <td class="text-center">
                                        <span class="badge
                                            <?php if (($item['ranking'] ?? 0) == 1): ?>bg-warning text-dark
                                            <?php elseif (($item['ranking'] ?? 0) == 2): ?>bg-secondary
                                            <?php elseif (($item['ranking'] ?? 0) == 3): ?>bg-info
                                            <?php else: ?>bg-light text-dark
                                            <?php endif; ?> fs-6">
                                            #<?= e($item['ranking']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center fw-semibold"><?= e($item['kode']) ?></td>
                                    <td><?= e($item['nama']) ?></td>
                                    <td class="text-end fw-semibold laporan-priority-cell">
                                        <?= formatDecimal($item['skor_akhir'] ?? 0, 4) ?>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border">
                                            Prioritas <?= e($item['ranking']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <?php
                            // Fallback jika ranking belum tersimpan di DB — hitung dari $nilaiPrioritasAlternatif
                            $fallbackRanking = [];
                            foreach ($alternatif as $a) {
                                $fallbackRanking[] = [
                                    'kode' => $a['kode'],
                                    'nama' => $a['nama'],
                                    'skor_akhir' => $nilaiPrioritasAlternatif[$a['id']] ?? 0
                                ];
                            }
                            usort($fallbackRanking, fn($x, $y) => $y['skor_akhir'] <=> $x['skor_akhir']);
                            ?>
                            <?php if (!empty($fallbackRanking)): ?>
                                <?php foreach ($fallbackRanking as $idx => $item): ?>
                                    <?php $rank = $idx + 1; ?>
                                    <tr class="<?= $rank === 1 ? 'table-warning-light' : '' ?>">
                                        <td class="text-center">
                                            <span class="badge
                                                <?php if ($rank == 1): ?>bg-warning text-dark
                                                <?php elseif ($rank == 2): ?>bg-secondary
                                                <?php elseif ($rank == 3): ?>bg-info
                                                <?php else: ?>bg-light text-dark
                                                <?php endif; ?> fs-6">
                                                #<?= $rank ?>
                                            </span>
                                        </td>
                                        <td class="text-center fw-semibold"><?= e($item['kode']) ?></td>
                                        <td><?= e($item['nama']) ?></td>
                                        <td class="text-end fw-semibold laporan-priority-cell">
                                            <?= formatDecimal($item['skor_akhir'], 4) ?>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-light text-dark border">Prioritas <?= $rank ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">
                                        Hasil ranking belum tersedia. Selesaikan perhitungan AHP dan simpan hasil ranking terlebih dahulu.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <p class="laporan-keterangan small mb-0">
                <strong>Interpretasi:</strong>
                Alternatif dengan nilai prioritas tertinggi menempati urutan prioritas pertama yang direkomendasikan untuk mendapatkan
                alokasi perhatian / sumber daya terlebih dahulu dalam layanan administrasi kependudukan.
            </p>
        </div>
    </div>
</section>

<!-- Tombol Aksi Akhir -->
<div class="d-flex flex-wrap gap-2 justify-content-end mb-4">
    <a href="<?= e(url('ahp/laporan_list')) ?>" class="btn btn-outline-secondary shadow-sm">
        <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Laporan
    </a>
    <button onclick="window.print()" class="btn btn-primary shadow-sm">
        <i class="fas fa-print me-2"></i>Cetak Laporan
    </button>
    <a href="<?= e(url('ahp/download_pdf/' . $perhitungan['id'])) ?>" class="btn btn-danger shadow-sm">
        <i class="fas fa-file-pdf me-2"></i>Download PDF
    </a>
</div>
