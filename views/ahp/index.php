<?php
/**
 * @var array $perhitunganList
 * @var string $pageTitle
 */
?><!-- Page Header -->
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="fas fa-table-cells me-2 text-primary"></i>Daftar Perhitungan AHP</h4>
        <p class="text-muted mb-0 small">Kelola sesi perhitungan Analytical Hierarchy Process</p>
    </div>
    <a href="<?= e(url('ahp/create')) ?>" class="btn btn-primary shadow-sm">
        <i class="fas fa-plus me-2"></i>Buat Perhitungan Baru
    </a>
</div>

<!-- Card Data -->
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table id="tablePerhitungan" class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">No</th>
                        <th>Judul</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>CR Kriteria</th>
                        <th>Konsisten?</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($perhitunganList as $index => $p): ?>
                        <tr>
                            <td class="ps-3"><?= $index + 1 ?></td>
                            <td>
                                <span class="fw-semibold"><?= e($p['judul']) ?></span>
                                <br>
                                <small class="text-muted">Oleh: <?= e($p['nama_user']) ?></small>
                            </td>
                            <td><?= formatTanggal($p['tanggal']) ?></td>
                            <td><?= statusBadge($p['status']) ?></td>
                            <td>
                                <?php if ($p['cr_kriteria'] !== null): ?>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                        <?= formatDecimal($p['cr_kriteria'], 4) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($p['is_konsisten'] !== null): ?>
                                    <?php if ($p['is_konsisten'] == 1): ?>
                                        <span class="badge bg-success">Ya</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Tidak</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-3">
                <?php if ($p['status'] == 'draft'): ?>
                    <a href="<?= e(url('ahp/edit/' . $p['id'])) ?>"
                       class="btn btn-sm btn-primary me-1" title="Lanjut Perhitungan Kriteria">
                        <i class="fas fa-play"></i> Mulai
                    </a>
                <?php elseif ($p['status'] == 'kriteria_selesai'): ?>
                    <a href="<?= e(url('ahp/alternatif/' . $p['id'])) ?>"
                       class="btn btn-sm btn-info me-1 text-white" title="Lanjut Perbandingan Alternatif">
                        <i class="fas fa-arrow-right"></i> Alternatif
                    </a>
                <?php elseif ($p['status'] == 'selesai'): ?>
                    <a href="<?= e(url('ahp/hasil/' . $p['id'])) ?>"
                       class="btn btn-sm btn-warning me-1 text-dark" title="Lihat Hasil">
                        <i class="fas fa-trophy"></i> Hasil
                    </a>
                    <a href="<?= e(url('ahp/laporan/' . $p['id'])) ?>"
                       class="btn btn-sm btn-success me-1" title="Lihat Laporan">
                        <i class="fas fa-file-alt"></i> Laporan
                    </a>
                <?php endif; ?>
                <a href="<?= e(url('ahp/edit/' . $p['id'])) ?>"
                   class="btn btn-sm btn-outline-primary me-1" title="Edit Kriteria">
                    <i class="fas fa-edit"></i>
                </a>
                <button class="btn btn-sm btn-outline-danger btn-delete"
                        data-id="<?= $p['id'] ?>"
                        data-judul="<?= e($p['judul']) ?>" title="Hapus">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- DataTables & SweetAlert (CSS only) -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Wait for jQuery to be available
    const checkjQuery = setInterval(function() {
        if (typeof jQuery !== 'undefined') {
            clearInterval(checkjQuery);
            $(document).ready(function() {
                // Inisialisasi DataTables
                $('#tablePerhitungan').DataTable({
                    language: {
                        url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
                    },
                    pageLength: 10,
                    order: [[2, 'desc']]
                });

                // SweetAlert untuk delete
                $(document).on('click', '.btn-delete', function() {
                    const id = $(this).data('id');
                    const judul = $(this).data('judul');

                    Swal.fire({
                        title: 'Konfirmasi Hapus',
                        text: 'Anda yakin ingin menghapus perhitungan "' + judul + '"?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Hapus',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '<?= e(url('ahp/delete/')) ?>' + id;
                        }
                    });
                });
            });
        }
    }, 50);
});
</script>
