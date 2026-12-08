<?php
/**
 * @var array $perhitungan
 * @var array $kriteria
 * @var array $alternatif
 * @var array $bobotKriteria
 * @var array $bobotAlternatifData
 * @var array $skorAkhir
 */
?><!-- Page Header -->
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="fas fa-trophy me-2 text-primary"></i>Perhitungan Ranking Akhir</h4>
        <p class="text-muted mb-0 small">
            <?= e($perhitungan['judul']) ?> • <?= formatTanggal($perhitungan['tanggal']) ?>
        </p>
    </div>
    <a href="<?= e(url('ahp/alternatif/' . $perhitungan['id'])) ?>" class="btn btn-secondary shadow-sm">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<!-- Informasi Umum -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="border rounded p-3">
                    <small class="text-muted d-block mb-1">Status</small>
                    <span class="fw-semibold"><?= statusBadge($perhitungan['status']) ?></span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="border rounded p-3">
                    <small class="text-muted d-block mb-1">Dibuat Oleh</small>
                    <span class="fw-semibold"><?= e($perhitungan['nama_user']) ?></span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="border rounded p-3">
                    <small class="text-muted d-block mb-1">Keterangan</small>
                    <span class="fw-semibold"><?= e($perhitungan['keterangan'] ?? '-') ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$adaBobotKriteria = count($bobotKriteria) > 0;
$adaBobotAlternatif = count($bobotAlternatifData) > 0;
if (!$adaBobotKriteria || !$adaBobotAlternatif):
?>
    <div class="alert alert-warning mb-4">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>Perhatian!</strong> Data bobot belum lengkap! Silakan selesaikan:
        <ol class="mb-0 mt-1">
            <?php if (!$adaBobotKriteria): ?>
                <li><a href="<?= e(url('ahp/edit/' . $perhitungan['id'])) ?>" class="alert-link">Perbandingan Kriteria</a></li>
            <?php endif; ?>
            <?php if (!$adaBobotAlternatif): ?>
                <li><a href="<?= e(url('ahp/alternatif/' . $perhitungan['id'])) ?>" class="alert-link">Perbandingan Alternatif</a></li>
            <?php endif; ?>
        </ol>
    </div>
<?php endif; ?>

<!-- Matriks Perbandingan Kriteria -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0 pt-3 pb-0">
        <h6 class="fw-bold mb-0">
            <i class="fas fa-square-root-alt me-2 text-primary"></i>Matriks Perbandingan Kriteria
        </h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">Kriteria</th>
                        <?php foreach ($kriteria as $k): ?>
                            <th class="text-center" style="min-width: 120px;">
                                <div class="fw-semibold"><?= e($k['kode']) ?></div>
                                <small class="text-muted d-block"><?= e($k['nama']) ?></small>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $nKriteria = count($kriteria); for ($i = 0; $i < $nKriteria; $i++): ?>
                        <tr>
                            <td class="align-middle">
                                <div class="fw-semibold"><?= e($kriteria[$i]['kode']) ?></div>
                                <small class="text-muted d-block"><?= e($kriteria[$i]['nama']) ?></small>
                            </td>
                            <?php for ($j = 0; $j < $nKriteria; $j++): ?>
                                <td class="align-middle text-center">
                                    <input type="text"
                                           class="form-control text-center <?= ($i == $j) ? 'bg-light' : '' ?>"
                                           value="<?= isset($matriksKriteria[$i][$j]) ? formatDecimal($matriksKriteria[$i][$j], 4) : '1.0000' ?>"
                                           readonly>
                                </td>
                            <?php endfor; ?>
                        </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Matriks Perbandingan Alternatif per Kriteria -->
<?php foreach ($kriteria as $kIndex => $k): ?>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-0 pt-3 pb-0">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-square-root-alt me-2 text-primary"></i>Matriks Perbandingan Alternatif - <?= e($k['nama']) ?> (<?= e($k['kode']) ?>)
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">Alternatif</th>
                            <?php foreach ($alternatif as $a): ?>
                                <th class="text-center" style="min-width: 120px;">
                                    <div class="fw-semibold"><?= e($a['kode']) ?></div>
                                    <small class="text-muted d-block"><?= e($a['nama']) ?></small>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $nAlternatif = count($alternatif); for ($i = 0; $i < $nAlternatif; $i++): ?>
                            <tr>
                                <td class="align-middle">
                                    <div class="fw-semibold"><?= e($alternatif[$i]['kode']) ?></div>
                                    <small class="text-muted d-block"><?= e($alternatif[$i]['nama']) ?></small>
                                </td>
                                <?php for ($j = 0; $j < $nAlternatif; $j++): ?>
                                    <td class="align-middle text-center">
                                        <input type="text"
                                               class="form-control text-center <?= ($i == $j) ? 'bg-light' : '' ?>"
                                               value="<?= isset($matriksAlternatif[$kIndex][$i][$j]) ? formatDecimal($matriksAlternatif[$kIndex][$i][$j], 4) : '1.0000' ?>"
                                               readonly>
                                    </td>
                                <?php endfor; ?>
                            </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<!-- Hasil Perhitungan -->
<div class="row g-4 mb-4">
    <!-- Tabel Skor Akhir -->
    <div class="col-lg-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0">
                    <i class="fas fa-chart-line me-2 text-success"></i>Hasil Perhitungan Skor Akhir
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">Alternatif</th>
                                <th class="text-center">Skor Akhir</th>
                                <th class="text-center">Ranking</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($skorAkhir as $index => $item): ?>
                                <tr>
                                    <td class="align-middle text-center">
                                        <div class="fw-semibold"><?= e($item['nama']) ?></div>
                                        <small class="text-muted d-block"><?= e($item['kode']) ?></small>
                                    </td>
                                    <td class="align-middle text-center fw-semibold">
                                        <?= formatDecimal($item['skor_akhir'], 6) ?>
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="badge
                                            <?php if ($index == 0): ?>bg-warning
                                            <?php elseif ($index == 1): ?>bg-secondary
                                            <?php elseif ($index == 2): ?>bg-info
                                            <?php else: ?>bg-light text-dark
                                            <?php endif; ?> fs-6">
                                            <?php if ($index == 0): ?>🥇
                                            <?php elseif ($index == 1): ?>🥈
                                            <?php elseif ($index == 2): ?>🥉
                                            <?php endif; ?>
                                            #<?= $index + 1 ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<form method="POST">
    <!-- Tombol Aksi -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-success shadow-sm" name="simpan" value="1" <?= (!$adaBobotKriteria || !$adaBobotAlternatif) ? 'disabled' : '' ?>>
                    <i class="fas fa-save me-2"></i>Simpan Ranking
                </button>
                <a href="<?= e(url('ahp/laporan/' . $perhitungan['id'])) ?>" class="btn btn-outline-primary ms-auto">
                    Lihat Laporan
                </a>
            </div>
        </div>
    </div>
</form>
