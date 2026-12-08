<?php
/**
 * @var array $perhitungan
 * @var array $ranking
 */
?><!-- Page Header -->
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="fas fa-trophy me-2 text-primary"></i>Detail Hasil Ranking</h4>
        <p class="text-muted mb-0 small">
            <?= e($perhitungan['judul']) ?> • <?= formatTanggal($perhitungan['tanggal']) ?>
        </p>
    </div>
    <a href="<?= e(url('ahp/hasil')) ?>" class="btn btn-secondary shadow-sm">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<!-- Informasi Umum -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="border rounded p-3">
                    <small class="text-muted d-block mb-1">Judul</small>
                    <span class="fw-semibold"><?= e($perhitungan['judul']) ?></span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="border rounded p-3">
                    <small class="text-muted d-block mb-1">Tanggal</small>
                    <span class="fw-semibold"><?= formatTanggal($perhitungan['tanggal']) ?></span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="border rounded p-3">
                    <small class="text-muted d-block mb-1">Dibuat Oleh</small>
                    <span class="fw-semibold"><?= e($perhitungan['nama_user']) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hasil Ranking -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0 pt-3 pb-0">
        <h6 class="fw-bold mb-0">
            <i class="fas fa-medal me-2 text-warning"></i>Peringkat Alternatif
        </h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 80px;">Peringkat</th>
                        <th class="text-center" style="width: 100px;">Kode</th>
                        <th>Nama Alternatif</th>
                        <th class="text-end" style="width: 180px;">Skor Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ranking as $item): ?>
                        <tr class="<?= $item['ranking'] == 1 ? 'table-warning' : ($item['ranking'] == 2 ? 'table-secondary' : ($item['ranking'] == 3 ? 'table-info' : '')) ?>">
                            <td class="text-center align-middle">
                                <span class="badge
                                    <?php if ($item['ranking'] == 1): ?>bg-warning text-dark
                                    <?php elseif ($item['ranking'] == 2): ?>bg-secondary
                                    <?php elseif ($item['ranking'] == 3): ?>bg-info text-dark
                                    <?php else: ?>bg-light text-dark
                                    <?php endif; ?> fs-5">
                                    <?php if ($item['ranking'] == 1): ?>🥇
                                    <?php elseif ($item['ranking'] == 2): ?>🥈
                                    <?php elseif ($item['ranking'] == 3): ?>🥉
                                    <?php endif; ?>
                                    #<?= e($item['ranking']) ?>
                                </span>
                            </td>
                            <td class="text-center align-middle fw-semibold">
                                <?= e($item['kode']) ?>
                            </td>
                            <td class="align-middle fw-semibold">
                                <?= e($item['nama']) ?>
                            </td>
                            <td class="text-end align-middle fw-semibold">
                                <?= formatDecimal($item['skor_akhir'], 6) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex gap-2">
    <a href="<?= e(url('ahp/download_pdf/' . $perhitungan['id'])) ?>" class="btn btn-danger shadow-sm">
        <i class="fas fa-file-pdf me-2"></i>Download PDF
    </a>
    <a href="<?= e(url('ahp/laporan/' . $perhitungan['id'])) ?>" class="btn btn-primary shadow-sm">
        <i class="fas fa-file-alt me-2"></i>Lihat Laporan Lengkap
    </a>
    <a href="<?= e(url('ahp/hasil')) ?>" class="btn btn-outline-secondary">
        Kembali ke Daftar Hasil
    </a>
</div>
