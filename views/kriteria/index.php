<?php
/**
 * @var array $kriteriaList
 * @var string $pageTitle
 */
?><!-- Page Header -->
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="fas fa-list-check me-2 text-primary"></i>Data Kriteria</h4>
        <p class="text-muted mb-0 small">Kelola master kriteria penilaian AHP</p>
    </div>
    <a href="<?= e(url('kriteria/create')) ?>" class="btn btn-primary shadow-sm">
        <i class="fas fa-plus me-2"></i>Tambah Kriteria
    </a>
</div>

<!-- Card Data -->
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table id="tableKriteria" class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">No</th>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($kriteriaList as $index => $kriteria): ?>
                        <tr>
                            <td class="ps-3"><?= $index + 1 ?></td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-semibold">
                                    <?= e($kriteria['kode']) ?>
                                </span>
                            </td>
                            <td>
                                <span class="fw-semibold"><?= e($kriteria['nama']) ?></span>
                            </td>
                            <td class="text-muted small">
                                <?= e($kriteria['deskripsi'] ?? '-') ?>
                            </td>
                            <td>
                                <?= (int) $kriteria['is_active'] === 1
                                    ? '<span class="badge bg-success">Aktif</span>'
                                    : '<span class="badge bg-danger">Nonaktif</span>' ?>
                            </td>
                            <td class="text-end pe-3">
                                <a href="<?= e(url('kriteria/edit/' . $kriteria['id'])) ?>"
                                   class="btn btn-sm btn-outline-primary me-1">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button class="btn btn-sm btn-outline-danger btn-delete"
                                        data-id="<?= $kriteria['id'] ?>"
                                        data-nama="<?= e($kriteria['nama']) ?>">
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
                $('#tableKriteria').DataTable({
                    language: {
                        url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
                    },
                    pageLength: 10,
                    order: [[0, 'asc']]
                });

                // SweetAlert untuk delete (event delegation)
                $(document).on('click', '.btn-delete', function() {
                    const id = $(this).data('id');
                    const nama = $(this).data('nama');

                    Swal.fire({
                        title: 'Konfirmasi Hapus',
                        text: `Anda yakin ingin menghapus kriteria "${nama}"?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Hapus',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '<?= e(url('kriteria/delete/')) ?>' + id;
                        }
                    });
                });
            });
        }
    }, 50);
});
</script>
