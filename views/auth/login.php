<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — <?= e(APP_NAME) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= e(BASE_URL) ?>assets/css/style.css" rel="stylesheet">
</head>
<body class="login-page" data-bs-spy="scroll" data-bs-target="#navbarLandingNav" data-bs-offset="110" tabindex="0">
    <nav id="navbarLandingNav" class="navbar navbar-expand-lg navbar-light bg-white fixed-top landing-navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#beranda">
                <span class="brand-icon">
                    <img class="brand-logo" src="<?= e(BASE_URL) ?>assets/img/logo-agam.png" alt="Logo Kabupaten Agam">
                </span>
                <span class="d-flex flex-column">
                    <span class="fw-bold text-dark"><?= e(APP_NAME) ?></span>
                    <span class="small text-muted">Sistem Pendukung Keputusan Prioritas Layanan</span>
                </span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarLanding" aria-controls="navbarLanding" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarLanding">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="#beranda">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#layanan">Layanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#metode">Metode AHP</a></li>
                    <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
                </ul>
                <a class="btn btn-primary px-4 fw-semibold" href="#masuk">
                    <i class="fas fa-right-to-bracket me-2"></i>Masuk
                </a>
            </div>
        </div>
    </nav>

    <main class="landing-main">
        <section id="beranda" class="landing-hero">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <h1 class="display-5 fw-bold text-dark mb-3 landing-title">
                            Sistem Pendukung Keputusan<br>
                            Prioritas Layanan Administrasi<br>
                            <span class="text-primary">Kependudukan</span>
                        </h1>
                        <p class="text-muted mb-4 landing-subtitle">
                            <?= e(APP_NAME) ?> membantu menentukan prioritas layanan administrasi kependudukan secara objektif, transparan, dan akurat menggunakan metode Analytical Hierarchy Process (AHP).
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="#masuk" class="btn btn-primary btn-lg px-4 fw-semibold">
                                <i class="fas fa-chart-line me-2"></i>Lihat Hasil Ranking
                            </a>
                            <a href="#metode" class="btn btn-outline-primary btn-lg px-4 fw-semibold">
                                <i class="fas fa-book-open me-2"></i>Pelajari Metode AHP
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="dashboard-mock">
                            <div class="dashboard-sidebar">
                                <div class="d-flex align-items-center gap-2 mb-3">
                                    <span class="dashboard-badge">
                                        <i class="fas fa-scale-balanced"></i>
                                    </span>
                                    <div class="lh-1">
                                        <div class="fw-bold text-white small">SPK AHP</div>
                                        <div class="text-white-50 small">Dashboard</div>
                                    </div>
                                </div>
                                <div class="dashboard-menu">
                                    <div class="dashboard-menu-item active"><i class="fas fa-gauge-high"></i><span>Dashboard</span></div>
                                    <div class="dashboard-menu-item"><i class="fas fa-list-check"></i><span>Kriteria</span></div>
                                    <div class="dashboard-menu-item"><i class="fas fa-layer-group"></i><span>Alternatif</span></div>
                                    <div class="dashboard-menu-item"><i class="fas fa-calculator"></i><span>Perhitungan</span></div>
                                    <div class="dashboard-menu-item"><i class="fas fa-chart-pie"></i><span>Hasil Ranking</span></div>
                                </div>
                            </div>
                            <div class="dashboard-content">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="fw-bold text-dark">Dashboard</div>
                                    <div class="text-muted small"><i class="fas fa-circle-info me-1"></i>Ringkasan</div>
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col-6">
                                        <div class="dashboard-stat">
                                            <div class="dashboard-stat-label">Kriteria</div>
                                            <div class="dashboard-stat-value">4</div>
                                            <div class="dashboard-stat-sub">Data</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="dashboard-stat">
                                            <div class="dashboard-stat-label">Alternatif</div>
                                            <div class="dashboard-stat-value">5</div>
                                            <div class="dashboard-stat-sub">Data</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="dashboard-stat">
                                            <div class="dashboard-stat-label">Perbandingan</div>
                                            <div class="dashboard-stat-value">12</div>
                                            <div class="dashboard-stat-sub">Data</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="dashboard-stat">
                                            <div class="dashboard-stat-label">Perhitungan</div>
                                            <div class="dashboard-stat-value">3</div>
                                            <div class="dashboard-stat-sub">Selesai</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-7">
                                        <div class="dashboard-panel">
                                            <div class="dashboard-panel-title">Bobot Kriteria</div>
                                            <div class="mock-bars">
                                                <div class="mock-bar h-80"></div>
                                                <div class="mock-bar h-55"></div>
                                                <div class="mock-bar h-70"></div>
                                                <div class="mock-bar h-45"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="dashboard-panel">
                                            <div class="dashboard-panel-title">Komposisi Bobot</div>
                                            <div class="mock-pie"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="tentang" class="landing-section">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-6">
                        <h2 class="fw-bold text-dark mb-2">Tentang Sistem</h2>
                        <p class="text-muted mb-0">
                            Sistem ini dirancang untuk membantu pengambilan keputusan prioritas layanan administrasi kependudukan di lingkungan Dukcapil Kabupaten Agam. Penilaian dilakukan secara terstruktur sehingga hasilnya dapat dipertanggungjawabkan.
                        </p>
                    </div>
                    <div class="col-lg-6">
                        <div class="info-card">
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="info-metric">
                                        <div class="info-metric-icon"><i class="fas fa-bullseye"></i></div>
                                        <div class="fw-semibold">Objektif</div>
                                        <div class="text-muted small">Berbasis kriteria</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="info-metric">
                                        <div class="info-metric-icon"><i class="fas fa-eye"></i></div>
                                        <div class="fw-semibold">Transparan</div>
                                        <div class="text-muted small">Tahapan jelas</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="info-metric">
                                        <div class="info-metric-icon"><i class="fas fa-shield-halved"></i></div>
                                        <div class="fw-semibold">Terkendali</div>
                                        <div class="text-muted small">Akses admin</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="info-metric">
                                        <div class="info-metric-icon"><i class="fas fa-bolt"></i></div>
                                        <div class="fw-semibold">Efisien</div>
                                        <div class="text-muted small">Proses cepat</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="layanan" class="landing-section bg-soft">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-4">
                        <h2 class="fw-bold text-dark mb-2">Ruang Lingkup Layanan</h2>
                        <p class="text-muted mb-0">
                            Penentuan prioritas dapat disesuaikan dengan layanan administrasi kependudukan yang ada, mulai dari perekaman, dokumen kependudukan, hingga layanan lainnya.
                        </p>
                    </div>
                    <div class="col-lg-8">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="mini-card">
                                    <i class="fas fa-id-card text-primary mb-2"></i>
                                    <div class="fw-semibold">Dokumen</div>
                                    <div class="text-muted small">KTP, KK, Akta</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mini-card">
                                    <i class="fas fa-users text-primary mb-2"></i>
                                    <div class="fw-semibold">Pemohon</div>
                                    <div class="text-muted small">Kebutuhan layanan</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mini-card">
                                    <i class="fas fa-clock text-primary mb-2"></i>
                                    <div class="fw-semibold">Waktu</div>
                                    <div class="text-muted small">Durasi proses</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="metode" class="landing-section">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-6">
                        <h2 class="fw-bold text-dark mb-2">Metode AHP</h2>
                        <p class="text-muted mb-3">
                            Analytical Hierarchy Process (AHP) membantu menyusun prioritas melalui perbandingan berpasangan antar kriteria, menghitung bobot, dan menghasilkan ranking alternatif secara konsisten.
                        </p>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="step-card">
                                    <div class="step-badge">1</div>
                                    <div class="fw-semibold">Kriteria</div>
                                    <div class="text-muted small">Tentukan kriteria penilaian</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="step-card">
                                    <div class="step-badge">2</div>
                                    <div class="fw-semibold">Perbandingan</div>
                                    <div class="text-muted small">Bandingkan tingkat kepentingan</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="step-card">
                                    <div class="step-badge">3</div>
                                    <div class="fw-semibold">Bobot</div>
                                    <div class="text-muted small">Hitung bobot & konsistensi</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="step-card">
                                    <div class="step-badge">4</div>
                                    <div class="fw-semibold">Ranking</div>
                                    <div class="text-muted small">Dapatkan prioritas layanan</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="method-card">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="fas fa-diagram-project text-primary"></i>
                                <div class="fw-bold">Struktur Hierarki</div>
                            </div>
                            <div class="text-muted small mb-3">Tujuan → Kriteria → Alternatif</div>
                            <div class="method-lines">
                                <div class="method-line"></div>
                                <div class="method-line"></div>
                                <div class="method-line"></div>
                            </div>
                            <div class="text-muted small mt-3 mb-0">
                                Sistem menghitung bobot kriteria dan menampilkan hasil ranking untuk membantu penentuan prioritas layanan.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="fitur" class="landing-features">
            <div class="container">
                <div class="text-center mb-4">
                    <div class="text-primary fw-bold small mb-1">FITUR UTAMA</div>
                    <h2 class="fw-bold text-dark mb-2">Solusi Cerdas untuk Pengambilan Keputusan</h2>
                    <p class="text-muted mb-0">Fitur lengkap untuk mendukung penentuan prioritas layanan yang efektif dan efisien.</p>
                </div>
                <div class="row g-3">
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card">
                            <div class="feature-icon"><i class="fas fa-list-check"></i></div>
                            <div class="fw-semibold mb-1">Kelola Kriteria</div>
                            <div class="text-muted small">Kelola daftar kriteria yang menjadi dasar penilaian prioritas layanan.</div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card">
                            <div class="feature-icon"><i class="fas fa-layer-group"></i></div>
                            <div class="fw-semibold mb-1">Kelola Alternatif</div>
                            <div class="text-muted small">Kelola alternatif layanan administrasi kependudukan yang akan dinilai.</div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card">
                            <div class="feature-icon"><i class="fas fa-scale-balanced"></i></div>
                            <div class="fw-semibold mb-1">Perhitungan AHP</div>
                            <div class="text-muted small">Lakukan perbandingan berpasangan dan hitung bobot dengan metode AHP.</div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card">
                            <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                            <div class="fw-semibold mb-1">Hasil Ranking</div>
                            <div class="text-muted small">Lihat hasil perankingan prioritas layanan secara cepat dan akurat.</div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card">
                            <div class="feature-icon"><i class="fas fa-file-lines"></i></div>
                            <div class="fw-semibold mb-1">Laporan Lengkap</div>
                            <div class="text-muted small">Cetak dan unduh laporan hasil perhitungan dalam format PDF.</div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="feature-card">
                            <div class="feature-icon"><i class="fas fa-shield-halved"></i></div>
                            <div class="fw-semibold mb-1">Aman & Terpercaya</div>
                            <div class="text-muted small">Sistem aman dengan manajemen user dan hak akses yang terkontrol.</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="masuk" class="login-section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-6 col-xl-5">
                        <div class="login-card">
                            <div class="login-header text-center mb-4">
                                <div class="login-icon">
                                    <i class="fas fa-scale-balanced"></i>
                                </div>
                                <h4 class="fw-bold text-primary mb-1"><?= e(APP_NAME) ?></h4>
                                <p class="text-muted small mb-0">
                                    Sistem Pendukung Keputusan — Metode AHP<br>
                                    <span class="fw-semibold">Dukcapil Kabupaten Agam</span>
                                </p>
                            </div>

                            <?php if (!empty($errors['general'])): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fas fa-circle-exclamation me-2"></i><?= e($errors['general']) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>

                            <form action="<?= e(url('auth/login')) ?>" method="POST" id="formLogin" novalidate>
                                <div class="mb-3">
                                    <label for="username" class="form-label fw-semibold">
                                        <i class="fas fa-user me-1 text-primary"></i> Username
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control form-control-lg <?= isset($errors['username']) ? 'is-invalid' : '' ?>"
                                        id="username"
                                        name="username"
                                        value="<?= e($old['username']) ?>"
                                        placeholder="Masukkan username"
                                        autocomplete="username"
                                        autofocus
                                    >
                                    <?php if (!empty($errors['username'])): ?>
                                        <div class="invalid-feedback"><?= e($errors['username']) ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-4">
                                    <label for="password" class="form-label fw-semibold">
                                        <i class="fas fa-lock me-1 text-primary"></i> Password
                                    </label>
                                    <div class="input-group input-group-lg">
                                        <input
                                            type="password"
                                            class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                                            id="password"
                                            name="password"
                                            placeholder="Masukkan password"
                                            autocomplete="current-password"
                                        >
                                        <button class="btn btn-outline-secondary" type="button" id="togglePassword" tabindex="-1">
                                            <i class="fas fa-eye" id="eyeIcon"></i>
                                        </button>
                                        <?php if (!empty($errors['password'])): ?>
                                            <div class="invalid-feedback d-block"><?= e($errors['password']) ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold" id="btnLogin">
                                    <i class="fas fa-right-to-bracket me-2"></i> Masuk
                                </button>
                            </form>

                            <div class="text-center mt-4">
                                <small class="text-muted">
                                    <i class="fas fa-shield-halved me-1"></i>
                                    Hanya untuk Administrator Dukcapil
                                </small>
                            </div>
                        </div>

                        <p class="text-center text-white-50 mt-3 small mb-0">
                            &copy; <?= date('Y') ?> Dinas Kependudukan dan Pencatatan Sipil Kabupaten Agam
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer id="kontak" class="landing-footer">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="brand-icon brand-icon-sm">
                            <img class="brand-logo" src="<?= e(BASE_URL) ?>assets/img/logo-agam.png" alt="Logo Kabupaten Agam">
                        </span>
                        <div class="fw-bold">SPK AHP Dukcapil Agam</div>
                    </div>
                    <div class="text-white-75 small">
                        Sistem Pendukung Keputusan Penentuan Prioritas Layanan Administrasi Kependudukan di Agam.
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <div class="fw-semibold mb-2">Tautan Cepat</div>
                    <div class="footer-links">
                        <a href="#tentang">Tentang</a>
                        <a href="#metode">Metode AHP</a>
                        <a href="#layanan">Layanan</a>
                        <a href="#masuk">Masuk</a>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="fw-semibold mb-2">Kontak</div>
                    <div class="footer-contact small">
                        <div><i class="fas fa-location-dot me-2"></i>Dukcapil Kabupaten Agam, Sumatera Barat</div>
                        <div><i class="fas fa-envelope me-2"></i>dukcapilagam@gmail.com</div>
                        <div><i class="fas fa-phone me-2"></i>(0752) 123456</div>
                    </div>
                </div>
                <div class="col-lg-2 d-none d-lg-flex justify-content-end">
                    <img class="footer-logo" src="<?= e(BASE_URL) ?>assets/img/logo-agam.png" alt="Logo Kabupaten Agam">
                </div>
            </div>
            <div class="footer-bottom small text-center text-white-75">
                &copy; <?= date('Y') ?> <?= e(APP_NAME) ?>. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Custom JS -->
    <script src="<?= e(BASE_URL) ?>assets/js/app.js"></script>

    <script>
        // Toggle show/hide password
        document.getElementById('togglePassword').addEventListener('click', function () {
            const input = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            icon.classList.toggle('fa-eye', !isPassword);
            icon.classList.toggle('fa-eye-slash', isPassword);
        });

        // Validasi client-side
        document.getElementById('formLogin').addEventListener('submit', function (e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value;

            if (!username || !password) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Validasi Gagal',
                    text: 'Username dan password wajib diisi.',
                    confirmButtonColor: '#0d6efd'
                });
            }
        });

        <?php if (!empty($errors)): ?>
        if (!window.location.hash) {
            window.location.hash = '#masuk';
        }
        <?php endif; ?>

        <?php
        $flash = Flash::get();
        if ($flash):
        ?>
        Swal.fire({
            icon: <?= json_encode($flash['type']) ?>,
            title: <?= json_encode($flash['title'] ?: ucfirst($flash['type'])) ?>,
            text: <?= json_encode($flash['message']) ?>,
            confirmButtonColor: '#0d6efd'
        });
        <?php endif; ?>
    </script>
</body>
</html>
