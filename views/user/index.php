<?php
/**
 * @var array $users
 * @var string $pageTitle
 */
?><!-- Page Header -->
<div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="fas fa-users me-2 text-primary"></i>Manajemen User</h4>
        <p class="text-muted mb-0 small">Kelola akun pengguna sistem</p>
    </div>
    <a href="<?= e(url('user/create')) ?>" class="btn btn-primary shadow-sm">
        <i class="fas fa-plus me-2"></i>Tambah User
    </a>
</div>

<!-- Card Data -->
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table id="tableUser" class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">No</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $index => $user): ?>
                        <tr>
                            <td class="ps-3"><?= $index + 1 ?></td>
                            <td>
                                <span class="fw-semibold"><?= e($user['username']) ?></span>
                            </td>
                            <td>
                                <span><?= e($user['nama_lengkap']) ?></span>
                            </td>
                            <td class="text-muted small">
                                <?= e($user['email'] ?? '-') ?>
                            </td>
                            <td>
                                <?= $user['role'] === 'admin'
                                    ? '<span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-semibold">Admin</span>'
                                    : '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle fw-semibold">User</span>' ?>
                            </td>
                            <td>
                                <?= (int) $user['is_active'] === 1
                                    ? '<span class="badge bg-success">Aktif</span>'
                                    : '<span class="badge bg-danger">Nonaktif</span>' ?>
                            </td>
                            <td class="text-end pe-3">
                                <a href="<?= e(url('user/edit/' . $user['id'])) ?>"
                                   class="btn btn-sm btn-outline-primary me-1">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button class="btn btn-sm btn-outline-danger btn-delete"
                                        data-id="<?= $user['id'] ?>"
                                        data-nama="<?= e($user['nama_lengkap']) ?>"
                                        data-username="<?= e($user['username']) ?>">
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
                $('#tableUser').DataTable({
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
                    const username = $(this).data('username');

                    Swal.fire({
                        title: 'Konfirmasi Hapus',
                        text: `Anda yakin ingin menghapus user "${nama}" (${username})?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Hapus',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '<?= e(url('user/delete/')) ?>' + id;
                        }
                    });
                });
            });
        }
    }, 50);
});
</script>
