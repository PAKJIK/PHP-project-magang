/**
 * Dashboard Chart.js
 * SPK AHP — Dukcapil Kabupaten Agam
 */

document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined' || !window.dashboardChartData) {
        return;
    }

    const data = window.dashboardChartData;

    // Palet warna konsisten
    const colors = [
        '#0d6efd', '#198754', '#ffc107', '#dc3545', '#6f42c1',
        '#fd7e14', '#20c997', '#0dcaf0', '#6610f2', '#d63384'
    ];

    // Grafik Bar — Ranking Alternatif
    const elRanking = document.getElementById('chartRanking');
    if (elRanking && data.ranking.labels.length > 0) {
        new Chart(elRanking, {
            type: 'bar',
            data: {
                labels: data.ranking.labels,
                datasets: [{
                    label: 'Skor Akhir',
                    data: data.ranking.scores,
                    backgroundColor: colors.slice(0, data.ranking.labels.length),
                    borderRadius: 6,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                return ' Skor: ' + ctx.parsed.y.toFixed(4);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 1,
                        ticks: { stepSize: 0.1 }
                    }
                }
            }
        });
    }

    // Grafik Doughnut — Bobot Kriteria
    const elBobot = document.getElementById('chartBobotKriteria');
    if (elBobot && data.bobotKriteria.labels.length > 0) {
        new Chart(elBobot, {
            type: 'doughnut',
            data: {
                labels: data.bobotKriteria.labels,
                datasets: [{
                    data: data.bobotKriteria.values,
                    backgroundColor: colors.slice(0, data.bobotKriteria.labels.length),
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 12, padding: 10, font: { size: 11 } }
                    },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                const val = ctx.parsed;
                                const pct = (val * 100).toFixed(2);
                                return ' ' + ctx.label + ': ' + val.toFixed(4) + ' (' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    // Grafik Line — Penilaian per Bulan
    const elBulan = document.getElementById('chartPenilaianBulan');
    if (elBulan) {
        new Chart(elBulan, {
            type: 'line',
            data: {
                labels: data.penilaianBulan.labels.length > 0
                    ? data.penilaianBulan.labels
                    : ['Belum ada data'],
                datasets: [{
                    label: 'Jumlah Penilaian',
                    data: data.penilaianBulan.values.length > 0
                        ? data.penilaianBulan.values
                        : [0],
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: '#0d6efd'
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, precision: 0 }
                    }
                }
            }
        });
    }

    // Grafik Doughnut — Distribusi Status
    const elStatus = document.getElementById('chartStatus');
    if (elStatus && data.distribusiStatus.labels.length > 0) {
        new Chart(elStatus, {
            type: 'doughnut',
            data: {
                labels: data.distribusiStatus.labels,
                datasets: [{
                    data: data.distribusiStatus.values,
                    backgroundColor: ['#6c757d', '#ffc107', '#198754'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }
});
