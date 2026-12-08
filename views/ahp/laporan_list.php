<?php
/**
 * @var array $perhitunganList
 * @var string $pageTitle
 */
?><!-- Page Header -->
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="fas fa-file-lines me-2 text-primary"></i>Laporan</h4>
        <p class="text-muted mb-0 small">Daftar laporan perhitungan AHP yang telah selesai</p>
    </div>
</div>

<!-- Card Data -->
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <?php if (empty($perhitunganList)): ?>
            <div class="text-center py-5">
                <i class="fas fa-file-lines text-muted fa-5x mb-3"></i>
                <h5 class="text-muted">Belum ada laporan</h5>
                <p class="text-muted small mb-3">Selesaikan perhitungan AHP terlebih dahulu untuk melihat laporan</p>
                <a href="<?= e(url('ahp/index')) ?>" class="btn btn-primary shadow-sm">
                    <i class="fas fa-table-cells me-2"></i>Lihat Perhitungan AHP
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table id="tableLaporan" class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Judul</th>
                            <th>Tanggal</th>
                            <th>Oleh</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($perhitunganList as $index => $p): ?>
                            <tr>
                                <td class="ps-3"><?= $index + 1 ?></td>
                                <td>
                                    <span class="fw-semibold"><?= e($p['judul']) ?></span>
                                </td>
                                <td><?= formatTanggal($p['tanggal']) ?></td>
                                <td><?= e($p['nama_user']) ?></td>
                                <td class="text-end pe-3">
                                    <a href="<?= e(url('ahp/download_pdf/' . $p['id'])) ?>"
                                       class="btn btn-sm btn-outline-danger me-1" title="Download PDF">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                    <a href="<?= e(url('ahp/laporan/' . $p['id'])) ?>"
                                       class="btn btn-sm btn-outline-primary me-1" title="Lihat Laporan">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    <?php if (!empty($perhitunganList)): ?>
    // Inisialisasi DataTables
    $('#tableLaporan').DataTable({
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        },
        pageLength: 10,
        order: [[2, 'desc']]
    });
    <?php endif; ?>
});
</script>
