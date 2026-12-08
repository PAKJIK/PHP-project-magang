<?php
/**
 * @var array $perhitungan
 * @var array $kriteria
 * @var int $n
 * @var array $matriks
 * @var array|null $hasilHitung
 */
?><!-- Page Header -->
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="fas fa-calculator me-2 text-primary"></i>Perbandingan Kriteria</h4>
        <p class="text-muted mb-0 small">
            <?= e($perhitungan['judul']) ?> • <?= formatTanggal($perhitungan['tanggal']) ?>
        </p>
    </div>
    <a href="<?= e(url('ahp/index')) ?>" class="btn btn-secondary shadow-sm">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
</div>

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

<form method="POST" id="formMatriks">
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-0 pt-3 pb-0">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-square-root-alt me-2 text-primary"></i>Matriks Perbandingan Kriteria
            </h6>
            <small class="text-muted">Isi nilai perbandingan berpasangan (skala Saaty 1-9)</small>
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
                        <?php for ($i = 0; $i < $n; $i++): ?>
                            <tr>
                                <td class="align-middle">
                                    <div class="fw-semibold"><?= e($kriteria[$i]['kode']) ?></div>
                                    <small class="text-muted d-block"><?= e($kriteria[$i]['nama']) ?></small>
                                </td>
                                <?php for ($j = 0; $j < $n; $j++): ?>
                                    <td class="align-middle text-center">
                                        <?php if ($i == $j): ?>
                                            <input type="number"
                                                   class="form-control text-center bg-light"
                                                   name="matriks_<?= $i ?>_<?= $j ?>"
                                                   value="1"
                                                   step="0.0001"
                                                   readonly>
                                        <?php else: ?>
                                            <input type="number"
                                                   class="form-control text-center"
                                                   name="matriks_<?= $i ?>_<?= $j ?>"
                                                   id="input_<?= $i ?>_<?= $j ?>"
                                                   value="<?= isset($matriks[$i][$j]) ? $matriks[$i][$j] : 1 ?>"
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
        </div>
    </div>

    <div class="row g-4 mb-4" id="hasilPerhitunganSection">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-percentage me-2 text-success"></i>Matriks Normalisasi
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="normalizedMatrixTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center">Kriteria</th>
                                    <?php foreach ($kriteria as $k): ?>
                                        <th class="text-center"><?= e($k['kode']) ?></th>
                                    <?php endforeach; ?>
                                    <th class="text-center">Jumlah Baris (P. Vektor)</th>
                                    <th class="text-center">Priority Vector (Bobot)</th>
                                </tr>
                            </thead>
                            <tbody id="normalizedMatrixBody">
                                <?php for ($i = 0; $i < $n; $i++): ?>
                                    <tr>
                                        <td class="align-middle">
                                            <div class="fw-semibold"><?= e($kriteria[$i]['kode']) ?></div>
                                            <small class="text-muted d-block"><?= e($kriteria[$i]['nama']) ?></small>
                                        </td>
                                        <?php for ($j = 0; $j < $n; $j++): ?>
                                            <td class="align-middle text-center" id="normalizedCell_<?= $i ?>_<?= $j ?>">
                                                <?php if ($hasilHitung): ?>
                                                    <?= formatDecimal($hasilHitung['matriksNormalisasi'][$i][$j], 4) ?>
                                                <?php else: ?>
                                                    0.0000
                                                <?php endif; ?>
                                            </td>
                                        <?php endfor; ?>
                                        <td class="align-middle text-center bg-info-subtle" id="rowSumCell_<?= $i ?>">
                                            <?php if ($hasilHitung): ?>
                                                <?php 
                                                    // Calculate row sum manually
                                                    $rowSum = 0; 
                                                    foreach ($hasilHitung['matriksNormalisasi'][$i] as $val) { 
                                                        $rowSum += $val; 
                                                    }
                                                    echo formatDecimal($rowSum, 4); 
                                                ?>
                                            <?php else: ?>
                                                0.0000
                                            <?php endif; ?>
                                        </td>
                                        <td class="align-middle text-center fw-semibold bg-primary-subtle" id="priorityCell_<?= $i ?>">
                                            <?php if ($hasilHitung): ?>
                                                <?= formatDecimal($hasilHitung['priorityVector'][$i], 4) ?>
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
                                    <?php for ($j = 0; $j < $n; $j++): ?>
                                        <th class="text-center" id="columnSum_<?= $j ?>">
                                            <?php if ($hasilHitung): ?>
                                                <?= formatDecimal($hasilHitung['totalKolom'][$j], 4) ?>
                                            <?php else: ?>
                                                0.0000
                                            <?php endif; ?>
                                        </th>
                                    <?php endfor; ?>
                                    <th class="text-center" id="rowSumTotal">
                                        <?php if ($hasilHitung): ?>
                                            <?php 
                                                $totalRowSum = 0;
                                                for ($k = 0; $k < $n; $k++) {
                                                    $rowSum = 0;
                                                    foreach ($hasilHitung['matriksNormalisasi'][$k] as $val) {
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
                                    <th class="text-center" id="prioritySum">
                                        <?php if ($hasilHitung): ?>
                                            <?= formatDecimal(array_sum($hasilHitung['priorityVector']), 4) ?>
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
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-balance-scale me-2 text-warning"></i>Uji Konsistensi
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="border rounded p-3">
                                <small class="text-muted d-block mb-1">λ Max (Eigen Value)</small>
                                <span class="fw-semibold fs-5" id="lambdaMax">
                                    <?php if ($hasilHitung): ?>
                                        <?= formatDecimal($hasilHitung['eigenValueMax'], 4) ?>
                                    <?php else: ?>
                                        0.0000
                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3">
                                <small class="text-muted d-block mb-1">n (Jumlah Kriteria)</small>
                                <span class="fw-semibold fs-5" id="nCriteria"><?= $n ?></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3">
                                <small class="text-muted d-block mb-1">CI (Consistency Index)</small>
                                <span class="fw-semibold fs-5" id="ciValue">
                                    <?php if ($hasilHitung): ?>
                                        <?= formatDecimal($hasilHitung['ci'], 4) ?>
                                    <?php else: ?>
                                        0.0000
                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3">
                                <small class="text-muted d-block mb-1">RI (Random Index)</small>
                                <span class="fw-semibold fs-5" id="riValue"><?= formatDecimal(AhpHelper::getRandomIndex($n), 4) ?></span>
                            </div>
                        </div>
                        <div class="col-12" id="crContainer">
                            <div class="border rounded p-3" id="crBorder">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted d-block mb-1">CR (Consistency Ratio)</small>
                                        <span class="fw-semibold fs-4" id="crValue">
                                            <?php if ($hasilHitung): ?>
                                                <?= formatDecimal($hasilHitung['cr'], 4) ?>
                                            <?php else: ?>
                                                0.0000
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                    <div class="text-end">
                                        <small class="text-muted d-block mt-1">CR ≤ 0.1</small>
                                    </div>
                                </div>
                                <div class="mt-2" id="consistencyMessage">
                                    <?php if ($hasilHitung): ?>
                                        <?php if ($hasilHitung['isKonsisten']): ?>
                                            <div class="alert alert-success small mb-0">
                                                <i class="fas fa-check-circle me-1"></i>
                                                Matriks konsisten dan dapat digunakan untuk proses perankingan.
                                            </div>
                                        <?php else: ?>
                                            <div class="alert alert-danger small mb-0">
                                                <i class="fas fa-exclamation-triangle me-1"></i>
                                                Matriks belum konsisten. Silakan ubah nilai perbandingan.
                                            </div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <div class="alert alert-secondary small mb-0">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Isi matriks perbandingan untuk melihat hasil.
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-weight-hanging me-2 text-info"></i>Bobot Kriteria (Priority Vector)
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="weightsTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Kriteria</th>
                                    <th class="text-end pe-3">Bobot</th>
                                </tr>
                            </thead>
                            <tbody id="weightsBody">
                                <?php for ($i = 0; $i < $n; $i++): ?>
                                    <tr>
                                        <td class="ps-3">
                                            <span class="fw-semibold"><?= e($kriteria[$i]['nama']) ?></span>
                                            <span class="text-muted ms-2">(<?= e($kriteria[$i]['kode']) ?>)</span>
                                        </td>
                                        <td class="text-end pe-3 fw-semibold" id="weightCell_<?= $i ?>">
                                            <?php if ($hasilHitung): ?>
                                                <?= formatDecimal($hasilHitung['priorityVector'][$i], 4) ?>
                                                (<?= formatDecimal($hasilHitung['priorityVector'][$i] * 100, 2) ?>%)
                                            <?php else: ?>
                                                0.0000 (0.00%)
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endfor; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-primary shadow-sm" name="hitung" value="1">
                    <i class="fas fa-calculator me-2"></i>Hitung
                </button>
                <?php if ($hasilHitung): ?>
                    <button type="submit" class="btn btn-success shadow-sm" name="simpan" value="1">
                        <i class="fas fa-save me-2"></i>Simpan Hasil
                    </button>
                    <?php if ($perhitungan['status'] == 'kriteria_selesai'): ?>
                        <a href="<?= e(url('ahp/alternatif/' . $perhitungan['id'])) ?>" class="btn btn-info shadow-sm text-white">
                            <i class="fas fa-arrow-right me-2"></i>Lanjut ke Perbandingan Alternatif
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
                <a href="<?= e(url('ahp/index')) ?>" class="btn btn-outline-secondary">
                    Kembali
                </a>
            </div>
        </div>
    </div>
</form>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 pt-3 pb-0">
        <h6 class="fw-bold mb-0">
            <i class="fas fa-book me-2 text-secondary"></i>Panduan Skala Perbandingan Saaty
        </h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-borderless">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 100px;">Nilai</th>
                        <th>Definisi</th>
                        <th style="width: 100px;">Reciprocal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td class="ps-3 fw-semibold text-center">1</td><td>Sama penting</td><td class="text-center">1</td></tr>
                    <tr><td class="ps-3 fw-semibold text-center">2</td><td>Sedikit lebih penting (intermediate)</td><td class="text-center">1/2</td></tr>
                    <tr><td class="ps-3 fw-semibold text-center">3</td><td>Sedikit lebih penting</td><td class="text-center">1/3</td></tr>
                    <tr><td class="ps-3 fw-semibold text-center">4</td><td>Lebih penting (intermediate)</td><td class="text-center">1/4</td></tr>
                    <tr><td class="ps-3 fw-semibold text-center">5</td><td>Lebih penting</td><td class="text-center">1/5</td></tr>
                    <tr><td class="ps-3 fw-semibold text-center">6</td><td>Sangat lebih penting (intermediate)</td><td class="text-center">1/6</td></tr>
                    <tr><td class="ps-3 fw-semibold text-center">7</td><td>Sangat lebih penting</td><td class="text-center">1/7</td></tr>
                    <tr><td class="ps-3 fw-semibold text-center">8</td><td>Mutlak lebih penting (intermediate)</td><td class="text-center">1/8</td></tr>
                    <tr><td class="ps-3 fw-semibold text-center">9</td><td>Mutlak lebih penting</td><td class="text-center">1/9</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const n = <?= $n ?>;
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

    function getInput(i, j) {
        return document.getElementById('input_' + i + '_' + j);
    }

    function validateAndSyncPair(i, j, enforce = false) {
        const input = getInput(i, j);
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

            const pairInput = getInput(j, i);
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
            const pairInput = getInput(j, i);
            if (pairInput) {
                pairInput.dataset.updating = 'true';
                pairInput.value = formatDecimal(1 / useVal);
                setTimeout(() => pairInput.dataset.updating = '', 50);
            }
        }

        return useVal;
    }

    function enforceMatrixRules(enforce = false, sourceI = null, sourceJ = null) {
        for (let i = 0; i < n; i++) {
            const diagonal = getInput(i, i);
            if (diagonal) {
                diagonal.value = '1';
            }

            for (let j = 0; j < n; j++) {
                if (i < j) { // Only check each pair once
                    if ((sourceI === i && sourceJ === j) || (sourceI === j && sourceJ === i)) {
                        // If user interacted, use that cell
                        validateAndSyncPair(sourceI, sourceJ, enforce);
                        continue;
                    } else {
                        // Initialize: prioritize cell with value >= 1
                        let useI = i, useJ = j;
                        const cellIJ = getInput(i, j);
                        const cellJI = getInput(j, i);
                        
                        let valIJ = 1, valJI =1;
                        if (cellIJ) {
                            valIJ = parseFloat(cellIJ.value);
                            if (Number.isNaN(valIJ)) valIJ = 1;
                        }
                        if (cellJI) {
                            valJI = parseFloat(cellJI.value);
                            if (Number.isNaN(valJI)) valJI =1;
                        }

                        if (valJI >=1 && valJI !==1) {
                            useI = j;
                            useJ = i;
                        } else if (valIJ >=1 && valIJ !==1) {
                            useI = i;
                            useJ = j;
                        } else if (valJI !==1) {
                            useI = j;
                            useJ = i;
                        }

                        validateAndSyncPair(useI, useJ, enforce);
                    }
                }
            }
        }
    }

    function getMatrix() {
        const matrix = [];
        for (let i = 0; i < n; i++) {
            matrix[i] = [];
            for (let j = 0; j < n; j++) {
                const input = getInput(i, j);
                matrix[i][j] = input ? parseFloat(input.value) : 1;
                if (Number.isNaN(matrix[i][j])) {
                    matrix[i][j] = 1;
                }
            }
        }
        return matrix;
    }

    function calculateAll() {
        const matrix = getMatrix();
        const colSums = Array(n).fill(0);

        for (let j = 0; j < n; j++) {
            for (let i = 0; i < n; i++) {
                colSums[j] += matrix[i][j];
            }
        }

        const norm = [];
        for (let i = 0; i < n; i++) {
            norm[i] = [];
            for (let j = 0; j < n; j++) {
                norm[i][j] = colSums[j] === 0 ? 0 : matrix[i][j] / colSums[j];
            }
        }

        const rowSums = [];
        const priority = [];
        for (let i = 0; i < n; i++) {
            let rowSum = 0;
            for (let j = 0; j < n; j++) {
                rowSum += norm[i][j];
            }
            rowSums[i] = rowSum;
            priority[i] = rowSum / n;
        }

        let lambdaMax = 0;
        for (let j = 0; j < n; j++) {
            lambdaMax += colSums[j] * priority[j];
        }

        const ci = n > 1 ? (lambdaMax - n) / (n - 1) : 0;
        const ri = randomIndex[n] || 0;
        const cr = n > 2 && ri !== 0 ? ci / ri : 0;

        return { colSums, norm, rowSums, priority, lambdaMax, ci, cr };
    }

    function updateUI(result) {
        for (let j = 0; j < n; j++) {
            const el = document.getElementById('columnSum_' + j);
            if (el) {
                el.textContent = formatDecimal(result.colSums[j]);
            }
        }

        for (let i = 0; i < n; i++) {
            for (let j = 0; j < n; j++) {
                const el = document.getElementById('normalizedCell_' + i + '_' + j);
                if (el) {
                    el.textContent = formatDecimal(result.norm[i][j]);
                }
            }

            // Update row sum cell
            const rowSumEl = document.getElementById('rowSumCell_' + i);
            if (rowSumEl) {
                rowSumEl.textContent = formatDecimal(result.rowSums[i]);
            }

            const priorityEl = document.getElementById('priorityCell_' + i);
            if (priorityEl) {
                priorityEl.textContent = formatDecimal(result.priority[i]);
            }

            const weightEl = document.getElementById('weightCell_' + i);
            if (weightEl) {
                weightEl.innerHTML = formatDecimal(result.priority[i]) + ' (' + (result.priority[i] * 100).toFixed(2) + '%)';
            }
        }

        // Update total row sum
        const rowSumTotalEl = document.getElementById('rowSumTotal');
        if (rowSumTotalEl) {
            rowSumTotalEl.textContent = formatDecimal(result.rowSums.reduce((sum, value) => sum + value, 0));
        }

        const prioritySumEl = document.getElementById('prioritySum');
        if (prioritySumEl) {
            prioritySumEl.textContent = formatDecimal(result.priority.reduce((sum, value) => sum + value, 0));
        }

        const lambdaMaxEl = document.getElementById('lambdaMax');
        const ciValueEl = document.getElementById('ciValue');
        const crValueEl = document.getElementById('crValue');
        if (lambdaMaxEl) lambdaMaxEl.textContent = formatDecimal(result.lambdaMax);
        if (ciValueEl) ciValueEl.textContent = formatDecimal(result.ci);
        if (crValueEl) crValueEl.textContent = formatDecimal(result.cr);

        const consistent = result.cr <= 0.1;
        const crBorder = document.getElementById('crBorder');
        const consistencyMessage = document.getElementById('consistencyMessage');

        if (crBorder) {
            crBorder.classList.remove('border-success', 'border-danger');
            crBorder.classList.add(consistent ? 'border-success' : 'border-danger');
        }

        if (consistencyMessage) {
            consistencyMessage.innerHTML = consistent
                ? '<div class="alert alert-success small mb-0"><i class="fas fa-check-circle me-1"></i>Matriks konsisten dan dapat digunakan untuk proses perankingan.</div>'
                : '<div class="alert alert-danger small mb-0"><i class="fas fa-exclamation-triangle me-1"></i>Matriks belum konsisten. Silakan ubah nilai perbandingan.</div>';
        }
    }

    function recalculate(enforce = false, sourceI = null, sourceJ = null) {
        enforceMatrixRules(enforce, sourceI, sourceJ);
        updateUI(calculateAll());
    }

    for (let i = 0; i < n; i++) {
        for (let j = 0; j < n; j++) {
            if (i !== j) {
                const input = getInput(i, j);
                if (!input) {
                    continue;
                }

                input.addEventListener('input', function() { 
                    if (this.dataset.updating === 'true') return;
                    validateAndSyncPair(i, j, false);
                    recalculate(false, i, j); 
                });
                input.addEventListener('change', function() { 
                    if (this.dataset.updating === 'true') return;
                    validateAndSyncPair(i, j, true);
                    recalculate(true, i, j); 
                });
                input.addEventListener('blur', function() { 
                    if (this.dataset.updating === 'true') return;
                    validateAndSyncPair(i, j, true);
                    recalculate(true, i, j); 
                });
            }
        }
    }

    recalculate();
});
</script>
