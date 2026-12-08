<?php
/**
 * @var array $user
 * @var array $statistik
 * @var array|null $perhitunganTerakhir
 * @var array $rankingTerbaru
 * @var array $bobotKriteria
 * @var array $perhitunganTerbaru
 * @var array $penilaianPerBulan
 * @var array $distribusiStatus
 * @var array $chartData
 * @var string $pageTitle
 */
?>
<!-- Page Header -->
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="fas fa-gauge-high me-2 text-primary"></i>Dashboard</h4>
        <p class="text-muted mb-0 small">Selamat datang, <?= e($user['nama_lengkap']) ?>!</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <?php 
            $isAdmin = false;
            if (isset($user['role']) && $user['role'] === 'admin') {
                $isAdmin = true;
            } elseif (isset($user['username']) && $user['username'] === 'admin') {
                $isAdmin = true;
            }
        ?>
        <?php if ($isAdmin): ?>
            <a href="<?= e(url('user/index')) ?>" class="btn btn-primary btn-sm shadow-sm">
                <i class="fas fa-users me-1"></i>Manajemen User
            </a>
        <?php endif; ?>
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2">
            <i class="fas fa-calendar-day me-1"></i><?= formatTanggal(date('Y-m-d')) ?>
        </span>
    </div>
</div>

<!-- Statistik Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-primary">
            <div class="stat-icon"><i class="fas fa-list-check"></i></div>
            <div class="stat-body">
                <p class="stat-label">Kriteria</p>
                <h3 class="stat-value"><?= e((string) $statistik['kriteria']) ?></h3>
                <small class="stat-desc">Kriteria aktif</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-success">
            <div class="stat-icon"><i class="fas fa-layer-group"></i></div>
            <div class="stat-body">
                <p class="stat-label">Alternatif</p>
                <h3 class="stat-value"><?= e((string) $statistik['alternatif']) ?></h3>
                <small class="stat-desc">Alternatif layanan aktif</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-warning">
            <div class="stat-icon"><i class="fas fa-calculator"></i></div>
            <div class="stat-body">
                <p class="stat-label">Penilaian</p>
                <h3 class="stat-value"><?= e((string) $statistik['penilaian']) ?></h3>
                <small class="stat-desc"><?= e((string) $statistik['penilaian_selesai']) ?> selesai</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-info">
            <div class="stat-icon"><i class="fas fa-ranking-star"></i></div>
            <div class="stat-body">
                <p class="stat-label">Ranking</p>
                <h3 class="stat-value"><?= e((string) count($rankingTerbaru)) ?></h3>
                <small class="stat-desc">Alternatif terakhir dihitung</small>
            </div>
        </div>
    </div>
</div>

<!-- Grafik -->
<div class="row g-4 mb-4">
    <!-- Grafik Ranking -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0">
                    <i class="fas fa-chart-bar me-2 text-primary"></i>Skor Ranking Alternatif
                </h6>
                <?php if ($perhitunganTerakhir): ?>
                    <small class="text-muted"><?= e($perhitunganTerakhir['judul']) ?> — <?= formatTanggal($perhitunganTerakhir['tanggal']) ?></small>
                <?php else: ?>
                    <small class="text-muted">Belum ada perhitungan selesai</small>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if (!empty($rankingTerbaru)): ?>
                    <canvas id="chartRanking" height="120"></canvas>
                <?php else: ?>
                    <div class="empty-state py-4">
                        <i class="fas fa-chart-bar fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">Grafik ranking akan muncul setelah perhitungan AHP selesai.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Grafik Bobot Kriteria -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0">
                    <i class="fas fa-chart-pie me-2 text-primary"></i>Bobot Kriteria
                </h6>
                <small class="text-muted">Distribusi priority vector kriteria</small>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <?php if (!empty($bobotKriteria)): ?>
                    <canvas id="chartBobotKriteria" height="180"></canvas>
                <?php else: ?>
                    <div class="empty-state py-4 text-center">
                        <i class="fas fa-chart-pie fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">Grafik bobot kriteria belum tersedia.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Grafik Penilaian per Bulan -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0">
                    <i class="fas fa-chart-line me-2 text-primary"></i>Penilaian per Bulan
                </h6>
                <small class="text-muted">6 bulan terakhir</small>
            </div>
            <div class="card-body">
                <canvas id="chartPenilaianBulan" height="140"></canvas>
            </div>
        </div>
    </div>

    <!-- Distribusi Status -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0">
                    <i class="fas fa-chart-simple me-2 text-primary"></i>Status Penilaian
                </h6>
                <small class="text-muted">Draft, kriteria selesai, selesai</small>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <?php if (!empty($distribusiStatus)): ?>
                    <canvas id="chartStatus" height="140"></canvas>
                <?php else: ?>
                    <div class="empty-state py-4 text-center">
                        <i class="fas fa-chart-simple fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">Belum ada data penilaian.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Ranking & Penilaian Terbaru -->
<div class="row g-4">
    <!-- Tabel Ranking Terbaru -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center pt-3">
                <div>
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-trophy me-2 text-warning"></i>Ranking Terbaru
                    </h6>
                    <?php if ($perhitunganTerakhir): ?>
                        <small class="text-muted">CR: <?= formatDecimal($perhitunganTerakhir['cr_kriteria']) ?>
                            <?= (int) $perhitunganTerakhir['is_konsisten'] === 1
                                ? '<span class="badge bg-success ms-1">Konsisten</span>'
                                : '<span class="badge bg-danger ms-1">Tidak Konsisten</span>' ?>
                        </small>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($rankingTerbaru)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3" width="60">Rank</th>
                                    <th>Alternatif</th>
                                    <th class="text-end pe-3">Skor</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rankingTerbaru as $item): ?>
                                    <tr>
                                        <td class="ps-3">
                                            <?php if ((int) $item['ranking'] <= 3): ?>
                                                <span class="rank-badge rank-<?= e((string) $item['ranking']) ?>">
                                                    <?= e((string) $item['ranking']) ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted fw-semibold"><?= e((string) $item['ranking']) ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="fw-semibold"><?= e($item['nama_alternatif']) ?></span>
                                            <br><small class="text-muted"><?= e($item['kode']) ?></small>
                                        </td>
                                        <td class="text-end pe-3">
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                                <?= formatDecimal($item['skor_akhir']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state py-5 text-center">
                        <i class="fas fa-trophy fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">Belum ada ranking. Jalankan perhitungan AHP terlebih dahulu.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Tabel Penilaian Terbaru -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="fw-bold mb-0">
                    <i class="fas fa-clock-rotate-left me-2 text-primary"></i>Penilaian Terbaru
                </h6>
                <small class="text-muted">5 sesi perhitungan terakhir</small>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($perhitunganTerbaru)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Judul</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th class="pe-3">CR</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($perhitunganTerbaru as $p): ?>
                                    <tr>
                                        <td class="ps-3">
                                            <span class="fw-semibold d-block text-truncate" style="max-width:180px">
                                                <?= e($p['judul']) ?>
                                            </span>
                                            <small class="text-muted"><?= e($p['nama_user']) ?></small>
                                        </td>
                                        <td><small><?= formatTanggal($p['tanggal']) ?></small></td>
                                        <td><?= statusBadge($p['status']) ?></td>
                                        <td class="pe-3">
                                            <?= $p['cr_kriteria'] !== null
                                                ? formatDecimal($p['cr_kriteria'])
                                                : '<span class="text-muted">-</span>' ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state py-5 text-center">
                        <i class="fas fa-calculator fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">Belum ada sesi penilaian.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Data Chart.js -->
<script>
    window.dashboardChartData = <?= json_encode($chartData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>
<script src="<?= e(BASE_URL) ?>assets/js/dashboard.js"></script>
