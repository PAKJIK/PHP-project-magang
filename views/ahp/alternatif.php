<?php
/**
 * @var array $perhitungan
 * @var array $kriteria
 * @var array $alternatif
 * @var int $nAlternatif
 * @var array $matriksAlternatif
 * @var array $hasilHitungAlternatif
 * @var bool $semuaBobotAlternatifDisimpan
 */
?><!-- Page Header -->
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="fas fa-layer-group me-2 text-primary"></i>Perbandingan Alternatif</h4>
        <p class="text-muted mb-0 small">
            <?= e($perhitungan['judul']) ?> • <?= formatTanggal($perhitungan['tanggal']) ?>
        </p>
    </div>
    <a href="<?= e(url('ahp/edit/' . $perhitungan['id'])) ?>" class="btn btn-secondary shadow-sm">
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

<!-- Panduan -->
<div class="alert alert-info mb-4">
    <i class="fas fa-info-circle me-2"></i>
    <strong>Cara mengisi:</strong> Isi matriks perbandingan untuk setiap kriteria, klik <strong>"Hitung"</strong>, kemudian klik <strong>"Simpan Hasil"</strong>. Setelah selesai semua kriteria, klik <strong>"Lanjutkan ke Perhitungan Ranking"</strong>!
</div>

<?php if (!$semuaBobotAlternatifDisimpan): ?>
    <div class="alert alert-warning mb-4">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>Perhatian!</strong> Bobot alternatif belum disimpan untuk semua kriteria! Silakan isi, hitung, dan simpan semua kriteria terlebih dahulu.
    </div>
<?php endif; ?>

<form method="POST" id="formMatriksAlternatif">
    <!-- Matriks Perbandingan Alternatif per Kriteria -->
    <?php foreach ($kriteria as $kIndex => $k): ?>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0">
                    <i class="fas fa-square-root-alt me-2 text-primary"></i>Kriteria: <?= e($k['nama']) ?> (<?= e($k['kode']) ?>)
                </h6>
                <small class="text-muted">Isi nilai perbandingan berpasangan alternatif</small>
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
                            <?php for ($i = 0; $i < $nAlternatif; $i++): ?>
                                <tr>
                                    <td class="align-middle">
                                        <div class="fw-semibold"><?= e($alternatif[$i]['kode']) ?></div>
                                        <small class="text-muted d-block"><?= e($alternatif[$i]['nama']) ?></small>
                                    </td>
                                    <?php for ($j = 0; $j < $nAlternatif; $j++): ?>
                                        <td class="align-middle text-center">
                                            <?php if ($i == $j): ?>
                                            <input type="number"
                                                   class="form-control text-center bg-light"
                                                   name="matriks_<?= $kIndex ?>_<?= $i ?>_<?= $j ?>"
                                                   value="1"
                                                   step="0.0001"
                                                   readonly>
                                        <?php else: ?>
                                            <input type="number"
                                                   class="form-control text-center"
                                                   name="matriks_<?= $kIndex ?>_<?= $i ?>_<?= $j ?>"
                                                   id="input_<?= $kIndex ?>_<?= $i ?>_<?= $j ?>"
                                                   value="<?= isset($matriksAlternatif[$kIndex][$i][$j]) ? $matriksAlternatif[$kIndex][$i][$j] : 1 ?>"
                                                   step="0.0001"
                                                   required>
                                        <?php endif; ?>
                                        </td>
                                    <?php endfor; ?>
                                </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Hasil Perhitungan Kriteria <?= $k['kode'] ?> (always visible, updated via JS) -->
                <hr class="my-3">
                <div class="table-responsive mt-3">
                    <table class="table table-bordered table-hover" id="normalizedMatrixTable_<?= $kIndex ?>">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">Alternatif</th>
                                <?php foreach ($alternatif as $a): ?>
                                    <th class="text-center"><?= e($a['kode']) ?></th>
                                <?php endforeach; ?>
                                <th class="text-center">Jumlah Baris (P. Vektor)</th>
                                <th class="text-center">Priority Vector (Bobot)</th>
                            </tr>
                        </thead>
                        <tbody id="normalizedMatrixBody_<?= $kIndex ?>">
                            <?php for ($i = 0; $i < $nAlternatif; $i++): ?>
                                <tr>
                                    <td class="align-middle">
                                        <div class="fw-semibold"><?= e($alternatif[$i]['kode']) ?></div>
                                        <small class="text-muted d-block"><?= e($alternatif[$i]['nama']) ?></small>
                                    </td>
                                    <?php for ($j = 0; $j < $nAlternatif; $j++): ?>
                                        <td class="text-center" id="normalizedCell_<?= $kIndex ?>_<?= $i ?>_<?= $j ?>">
                                            <?php if (isset($hasilHitungAlternatif[$kIndex])): ?>
                                                <?= formatDecimal($hasilHitungAlternatif[$kIndex]['matriksNormalisasi'][$i][$j], 4) ?>
                                            <?php else: ?>
                                                0.0000
                                            <?php endif; ?>
                                        </td>
                                    <?php endfor; ?>
                                    <td class="text-center bg-info-subtle" id="rowSumCell_<?= $kIndex ?>_<?= $i ?>">
                                        <?php if (isset($hasilHitungAlternatif[$kIndex])): ?>
                                            <?php 
                                                // Calculate row sum manually
                                                $rowSum = 0; 
                                                foreach ($hasilHitungAlternatif[$kIndex]['matriksNormalisasi'][$i] as $val) { 
                                                    $rowSum += $val; 
                                                }
                                                echo formatDecimal($rowSum, 4); 
                                            ?>
                                        <?php else: ?>
                                            0.0000
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center fw-semibold bg-success-subtle" id="priorityCell_<?= $kIndex ?>_<?= $i ?>">
                                        <?php if (isset($hasilHitungAlternatif[$kIndex])): ?>
                                            <?= formatDecimal($hasilHitungAlternatif[$kIndex]['priorityVector'][$i], 4) ?>
                                        <?php else: ?>
                                            0.0000
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endfor; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th class="text-center">Jumlah</th>
                                <?php for ($j = 0; $j < $nAlternatif; $j++): ?>
                                    <th class="text-center" id="columnSum_<?= $kIndex ?>_<?= $j ?>">
                                        <?php if (isset($hasilHitungAlternatif[$kIndex])): ?>
                                            <?= formatDecimal($hasilHitungAlternatif[$kIndex]['totalKolom'][$j], 4) ?>
                                        <?php else: ?>
                                            0.0000
                                        <?php endif; ?>
                                    </th>
                                <?php endfor; ?>
                                <th class="text-center" id="rowSumTotal_<?= $kIndex ?>">
                                    <?php if (isset($hasilHitungAlternatif[$kIndex])): ?>
                                        <?php 
                                            $totalRowSum = 0;
                                            for ($k = 0; $k < $nAlternatif; $k++) {
                                                $rowSum = 0;
                                                foreach ($hasilHitungAlternatif[$kIndex]['matriksNormalisasi'][$k] as $val) {
                                                    $rowSum += $val;
                                                }
                                                $totalRowSum += $rowSum;
                                            }
                                            echo formatDecimal($totalRowSum, 4);
                                        ?>
                                    <?php else: ?>
                                        0.0000
                                    <?php endif; ?>
                                </th>
                                <th class="text-center" id="prioritySum_<?= $kIndex ?>">
                                    <?php if (isset($hasilHitungAlternatif[$kIndex])): ?>
                                        <?= formatDecimal(array_sum($hasilHitungAlternatif[$kIndex]['priorityVector']), 4) ?>
                                    <?php else: ?>
                                        0.0000
                                    <?php endif; ?>
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <!-- Tombol Aksi -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-primary shadow-sm" name="hitung" value="1">
                    <i class="fas fa-calculator me-2"></i>Hitung
                </button>
                <?php if (!empty($hasilHitungAlternatif)): ?>
                    <button type="submit" class="btn btn-success shadow-sm" name="simpan" value="1">
                        <i class="fas fa-save me-2"></i>Simpan Hasil
                    </button>
                <?php endif; ?>
                <a href="<?= e(url('ahp/hitung/' . $perhitungan['id'])) ?>" class="btn btn-outline-secondary ms-auto <?= (!$semuaBobotAlternatifDisimpan) ? 'disabled opacity-50 pointer-events-none' : '' ?>" tabindex="<?= (!$semuaBobotAlternatifDisimpan) ? '-1' : '0' ?>">
                    Lanjutkan ke Perhitungan Ranking
                </a>
            </div>
        </div>
    </div>
</form>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const nAlternatif = <?= $nAlternatif ?>;
    const nKriteria = <?= count($kriteria) ?>;
    const randomIndex = {
        1: 0.00,
        2: 0.00,
        3: 0.58,
        4: 0.90,
        5: 1.12,
        6: 1.24,
        7: 1.32,
        8: 1.41,
        9: 1.45,
        10: 1.49
    };

    function formatDecimal(num) {
        return Number(Number(num).toFixed(4)).toString();
    }

    function getInput(kIndex, i, j) {
        return document.getElementById('input_' + kIndex + '_' + i + '_' + j);
    }

    function validateAndSyncPair(kIndex, i, j, enforce = false) {
        const input = getInput(kIndex, i, j);
        if (!input) return;

        let val = parseFloat(input.value);
        let useVal = val;
        let swap = false;

        // Validate: if user entered a value <1, swap to use reciprocal
        if (!Number.isNaN(val) && val > 0 && val < 1) {
            useVal = 1 / val;
            swap = true;
        } else if (Number.isNaN(val) || val < 1 || val > 9) {
            useVal = 1;
        }

        // Now useVal is between 1-9!
        if (swap) {
            // Swap: set (i,j) to reciprocal, set (j,i) to useVal
            input.dataset.updating = 'true';
            input.value = formatDecimal(1 / useVal);
            setTimeout(() => input.dataset.updating = '', 50);

            const pairInput = getInput(kIndex, j, i);
            if (pairInput) {
                pairInput.dataset.updating = 'true';
                pairInput.value = formatDecimal(useVal);
                setTimeout(() => pairInput.dataset.updating = '', 50);
            }
        } else {
            // Normal: set (j,i) to reciprocal of useVal
            if (enforce) {
                input.value = formatDecimal(useVal);
            }
            const pairInput = getInput(kIndex, j, i);
            if (pairInput) {
                pairInput.dataset.updating = 'true';
                pairInput.value = formatDecimal(1 / useVal);
                setTimeout(() => pairInput.dataset.updating = '', 50);
            }
        }

        return useVal;
    }

    function enforceMatrixRules(kIndex, enforce = false, sourceI = null, sourceJ = null) {
        for (let i = 0; i < nAlternatif; i++) {
            const diagonal = getInput(kIndex, i, i);
            if (diagonal) {
                diagonal.value = '1';
            }
            for (let j = 0; j < nAlternatif; j++) {
                if (i < j) {
                    if ((sourceI === i && sourceJ === j) || (sourceI === j && sourceJ === i)) {
                        // If user interacted, use that cell
                        validateAndSyncPair(kIndex, sourceI, sourceJ, enforce);
                        continue;
                    } else {
                        // Initialize: prioritize cell with value >= 1
                        let useI = i, useJ = j;
                        const cellIJ = getInput(kIndex, i, j);
                        const cellJI = getInput(kIndex, j, i);
                        
                        let valIJ = 1, valJI = 1;
                        if (cellIJ) {
                            valIJ = parseFloat(cellIJ.value);
                            if (Number.isNaN(valIJ)) valIJ = 1;
                        }
                        if (cellJI) {
                            valJI = parseFloat(cellJI.value);
                            if (Number.isNaN(valJI)) valJI = 1;
                        }

                        if (valJI >= 1 && valJI !== 1) {
                            useI = j;
                            useJ = i;
                        } else if (valIJ >= 1 && valIJ !== 1) {
                            useI = i;
                            useJ = j;
                        } else if (valJI !== 1) {
                            useI = j;
                            useJ = i;
                        }

                        validateAndSyncPair(kIndex, useI, useJ, enforce);
                    }
                }
            }
        }
    }

    function getMatrix(kIndex) {
        const matrix = [];
        for (let i = 0; i < nAlternatif; i++) {
            matrix[i] = [];
            for (let j = 0; j < nAlternatif; j++) {
                const input = getInput(kIndex, i, j);
                matrix[i][j] = input ? parseFloat(input.value) : 1;
                if (Number.isNaN(matrix[i][j])) {
                    matrix[i][j] = 1;
                }
            }
        }
        return matrix;
    }

    function calculateAll(kIndex) {
        const matrix = getMatrix(kIndex);
        const colSums = Array(nAlternatif).fill(0);
        for (let j = 0; j < nAlternatif; j++) {
            for (let i = 0; i < nAlternatif; i++) {
                colSums[j] += matrix[i][j];
            }
        }
        const norm = [];
        for (let i = 0; i < nAlternatif; i++) {
            norm[i] = [];
            for (let j = 0; j < nAlternatif; j++) {
                norm[i][j] = colSums[j] === 0 ? 0 : matrix[i][j] / colSums[j];
            }
        }
        const rowSums = [];
        const priority = [];
        for (let i = 0; i < nAlternatif; i++) {
            let rowSum = 0;
            for (let j = 0; j < nAlternatif; j++) {
                rowSum += norm[i][j];
            }
            rowSums[i] = rowSum;
            priority[i] = rowSum / nAlternatif;
        }
        let lambdaMax = 0;
        for (let j = 0; j < nAlternatif; j++) {
            lambdaMax += colSums[j] * priority[j];
        }
        const ci = nAlternatif > 1 ? (lambdaMax - nAlternatif) / (nAlternatif - 1) : 0;
        const ri = randomIndex[nAlternatif] || 0;
        const cr = nAlternatif > 2 && ri !== 0 ? ci / ri : 0;
        return { colSums, norm, rowSums, priority, lambdaMax, ci, cr };
    }

    function updateUI(kIndex, result) {
        for (let j = 0; j < nAlternatif; j++) {
            const el = document.getElementById('columnSum_' + kIndex + '_' + j);
            if (el) el.textContent = formatDecimal(result.colSums[j]);
        }
        for (let i = 0; i < nAlternatif; i++) {
            for (let j = 0; j < nAlternatif; j++) {
                const el = document.getElementById('normalizedCell_' + kIndex + '_' + i + '_' + j);
                if (el) el.textContent = formatDecimal(result.norm[i][j]);
            }
            const rowSumEl = document.getElementById('rowSumCell_' + kIndex + '_' + i);
            if (rowSumEl) rowSumEl.textContent = formatDecimal(result.rowSums[i]);
            const priorityEl = document.getElementById('priorityCell_' + kIndex + '_' + i);
            if (priorityEl) priorityEl.textContent = formatDecimal(result.priority[i]);
        }
        const rowSumTotalEl = document.getElementById('rowSumTotal_' + kIndex);
        if (rowSumTotalEl) {
            rowSumTotalEl.textContent = formatDecimal(result.rowSums.reduce((a, b) => a + b, 0));
        }
        const prioritySumEl = document.getElementById('prioritySum_' + kIndex);
        if (prioritySumEl) {
            prioritySumEl.textContent = formatDecimal(result.priority.reduce((a, b) => a + b, 0));
        }
    }

    function recalculate(kIndex, enforce = false, sourceI = null, sourceJ = null) {
        enforceMatrixRules(kIndex, enforce, sourceI, sourceJ);
        updateUI(kIndex, calculateAll(kIndex));
    }

    for (let kIndex = 0; kIndex < nKriteria; kIndex++) {
        for (let i = 0; i < nAlternatif; i++) {
            for (let j = 0; j < nAlternatif; j++) {
                if (i !== j) {
                    const input = getInput(kIndex, i, j);
                    if (!input) continue;
                    input.addEventListener('input', function() {
                        if (this.dataset.updating === 'true') return;
                        validateAndSyncPair(kIndex, i, j, false);
                        recalculate(kIndex, false, i, j);
                    });
                    input.addEventListener('change', function() {
                        if (this.dataset.updating === 'true') return;
                        validateAndSyncPair(kIndex, i, j, true);
                        recalculate(kIndex, true, i, j);
                    });
                    input.addEventListener('blur', function() {
                        if (this.dataset.updating === 'true') return;
                        validateAndSyncPair(kIndex, i, j, true);
                        recalculate(kIndex, true, i, j);
                    });
                }
            }
        }
    }

    (function init() {
            for (let kIndex = 0; kIndex < nKriteria; kIndex++) {
                recalculate(kIndex, false);
            }
        })();
});
</script>
