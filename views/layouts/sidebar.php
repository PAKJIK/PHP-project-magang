        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <nav class="sidebar-nav">
                <ul class="nav flex-column">

                    <!-- Dashboard -->
                    <li class="nav-item">
                        <a class="nav-link <?= ($pageTitle ?? '') === 'Dashboard' ? 'active' : '' ?>"
                           href="<?= e(url('dashboard/index')) ?>">
                            <i class="fas fa-gauge-high"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <?php 
                        $currentUser = Auth::user();
                        $isAdmin = false;
                        if ($currentUser) {
                            if (isset($currentUser['role']) && $currentUser['role'] === 'admin') {
                                $isAdmin = true;
                            } elseif (isset($currentUser['username']) && $currentUser['username'] === 'admin') {
                                $isAdmin = true;
                            }
                        }
                    ?>
                    <?php if ($isAdmin): ?>
                    <li class="nav-section">Master Data</li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($pageTitle ?? '') === 'Kriteria' ? 'active' : '' ?>"
                           href="<?= e(url('kriteria/index')) ?>">
                            <i class="fas fa-list-check"></i>
                            <span>Kriteria</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($pageTitle ?? '') === 'Alternatif' ? 'active' : '' ?>"
                           href="<?= e(url('alternatif/index')) ?>">
                            <i class="fas fa-layer-group"></i>
                            <span>Alternatif</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($pageTitle ?? '') === 'Manajemen User' ? 'active' : '' ?>"
                           href="<?= e(url('user/index')) ?>">
                            <i class="fas fa-users"></i>
                            <span>User</span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <li class="nav-section">Proses AHP</li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($pageTitle ?? '') === 'Perhitungan AHP' ? 'active' : '' ?>"
                           href="<?= e(url('ahp/index')) ?>">
                            <i class="fas fa-table-cells"></i>
                            <span>Perhitungan AHP</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($pageTitle ?? '') === 'Hasil Ranking' ? 'active' : '' ?>"
                           href="<?= e(url('ahp/hasil')) ?>">
                            <i class="fas fa-ranking-star"></i>
                            <span>Hasil Ranking</span>
                        </a>
                    </li>

                    <li class="nav-section">Laporan</li>

                    <li class="nav-item">
                        <a class="nav-link <?= in_array(($pageTitle ?? ''), ['Laporan', 'Laporan Lengkap AHP', 'Laporan Ranking'], true) ? 'active' : '' ?>"
                           href="<?= e(url('ahp/laporan_list')) ?>">
                            <i class="fas fa-file-lines"></i>
                            <span>Laporan</span>
                        </a>
                    </li>

                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
