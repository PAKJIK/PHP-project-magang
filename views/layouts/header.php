<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Dashboard') ?> — <?= e(APP_NAME) ?></title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= e(BASE_URL) ?>assets/css/style.css" rel="stylesheet">
</head>
<body>

    <!-- Top Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm fixed-top">
        <div class="container-fluid">
            <button class="btn btn-primary border-0 me-2 d-lg-none" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <a class="navbar-brand fw-bold" href="<?= e(url('dashboard/index')) ?>">
                <i class="fas fa-scale-balanced me-2"></i><?= e(APP_NAME) ?>
            </a>

            <!-- User dropdown -->
            <div class="dropdown ms-auto">
                <button class="btn btn-primary dropdown-toggle d-flex align-items-center gap-2" type="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="avatar-sm">
                        <i class="fas fa-user-circle fa-lg"></i>
                    </div>
                    <?php 
                        $currentUserHeader = Auth::user();
                        $isAdminHeader = false;
                        if ($currentUserHeader) {
                            if (isset($currentUserHeader['role']) && $currentUserHeader['role'] === 'admin') {
                                $isAdminHeader = true;
                            } elseif (isset($currentUserHeader['username']) && $currentUserHeader['username'] === 'admin') {
                                $isAdminHeader = true;
                            }
                        }
                        $roleBadgeText = $isAdminHeader ? 'ADMIN' : 'USER';
                        $roleBadgeClass = $isAdminHeader ? 'bg-danger text-white' : 'bg-light text-primary';
                    ?>
                    <span class="d-none d-md-inline">
                        <?= e(Auth::user()['nama_lengkap'] ?? 'Admin') ?>
                        <span class="badge ms-2 fw-semibold <?= $roleBadgeClass ?>">
                            <?= $roleBadgeText ?>
                        </span>
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li>
                        <span class="dropdown-item-text text-muted small">
                            <i class="fas fa-at me-1"></i><?= e(Auth::user()['username'] ?? '') ?>
                        </span>
                    </li>
                    <li>
                        <span class="dropdown-item-text text-muted small">
                            <i class="fas fa-shield-halved me-1"></i><?= e(ucfirst(Auth::user()['role'] ?? 'user')) ?>
                        </span>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-user me-2 text-primary"></i> Profil
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item text-danger" href="<?= e(url('auth/logout')) ?>"
                           onclick="return confirmLogout(event)">
                            <i class="fas fa-right-from-bracket me-2"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="wrapper">
