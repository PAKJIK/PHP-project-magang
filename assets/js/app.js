/**
 * Custom JavaScript — SPK AHP Dukcapil Agam
 */

// Jalankan ketika DOM dan semua script selesai dimuat
document.addEventListener('DOMContentLoaded', function () {

    // Toggle sidebar di mobile
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('show');
        });

        // Tutup sidebar saat klik di luar (mobile)
        document.addEventListener('click', function (e) {
            if (window.innerWidth < 992) {
                if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });
    }

    // Inisialisasi DataTables (jika ada tabel dengan class .datatable dan jQuery tersedia)
    if (typeof window.$ !== 'undefined' && typeof $.fn.DataTable !== 'undefined') {
        $('.datatable').DataTable({
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/id.json'
            },
            responsive: true,
            pageLength: 10
        });
    }
});

/**
 * Konfirmasi logout dengan SweetAlert2
 */
function confirmLogout(event) {
    event.preventDefault();
    const href = event.currentTarget.href;

    if (typeof window.Swal !== 'undefined') {
        Swal.fire({
            title: 'Keluar dari sistem?',
            text: 'Session Anda akan dihapus.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Logout',
            cancelButtonText: 'Batal'
        }).then(function (result) {
            if (result.isConfirmed) {
                window.location.href = href;
            }
        });
    } else {
        if (confirm('Keluar dari sistem?')) {
            window.location.href = href;
        }
    }

    return false;
}
