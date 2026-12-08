        </main><!-- /.main-content -->
    </div><!-- /.wrapper -->

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery (required by DataTables) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Custom JS -->
    <script src="<?= e(BASE_URL) ?>assets/js/app.js"></script>

    <?php
    // Tampilkan flash message via SweetAlert
    $flash = Flash::get();
    if ($flash):
    ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: <?= json_encode($flash['type']) ?>,
                title: <?= json_encode($flash['title'] ?: ucfirst($flash['type'])) ?>,
                text: <?= json_encode($flash['message']) ?>,
                confirmButtonColor: '#0d6efd',
                timer: 3000,
                timerProgressBar: true
            });
        });
    </script>
    <?php endif; ?>

</body>
</html>
