<div class="container-fluid">

    <!-- HEADER -->
    <div class="mb-4">
        <h1 class="fw-bold">
            Selamat Datang, <?= htmlspecialchars($_SESSION['user']['nama']) ?>
        </h1>
        <h5 class="text-muted">Sebagai Admin</h5>
    </div>

    <!-- ================= CARD SUMMARY ================= -->
    <div class="row g-3">

        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-primary text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small>Total User</small>
                            <h3 class="mb-0"><?= (int)$total ?></h3>
                        </div>
                        <i class="bi bi-people fs-2"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small>User Aktif</small>
                            <h3 class="mb-0"><?= (int)$aktif ?></h3>
                        </div>
                        <i class="bi bi-person-check fs-2"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-danger text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small>User Nonaktif</small>
                            <h3 class="mb-0"><?= (int)$nonaktif ?></h3>
                        </div>
                        <i class="bi bi-person-x fs-2"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-dark text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small>Admin</small>
                            <h3 class="mb-0"><?= (int)($roleStats['admin'] ?? 0) ?></h3>
                        </div>
                        <i class="bi bi-gear fs-2"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <hr class="my-4">

    <!-- ================= CHART SECTION ================= -->
    <div class="row g-4">

        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light fw-semibold">
                    Statistik Status User
                </div>
                <div class="card-body">
                    <canvas id="chartStatus"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light fw-semibold">
                    Statistik Role User
                </div>
                <div class="card-body">
                    <canvas id="chartRole"></canvas>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- ================= CHART JS ================= -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // Doughnut - Status
    new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: {
            labels: ['Aktif','Nonaktif'],
            datasets: [{
                data: [<?= (int)$aktif ?>, <?= (int)$nonaktif ?>],
                backgroundColor: ['#198754','#dc3545']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // Bar - Role
    new Chart(document.getElementById('chartRole'), {
        type: 'bar',
        data: {
            labels: ['Admin','HR','Peserta','Direksi'],
            datasets: [{
                label: 'Jumlah User',
                data: [
                    <?= (int)($roleStats['admin'] ?? 0) ?>,
                    <?= (int)($roleStats['hr'] ?? 0) ?>,
                    <?= (int)($roleStats['peserta'] ?? 0) ?>,
                    <?= (int)($roleStats['direksi'] ?? 0) ?>
                ],
                backgroundColor: [
                    '#0d6efd',
                    '#20c997',
                    '#ffc107',
                    '#6f42c1'
                ]
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });

});
</script>