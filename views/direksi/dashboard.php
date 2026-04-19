<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">
            Halo Pak Direksi, <?= $_SESSION['user']['nama']; ?>
        </h2>
        <p class="text-muted">
            Dashboard Direksi Monitoring Hasil DISC
        </p>
    </div>

    <!-- SUMMARY -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <i class="bi bi-people-fill fs-3"></i>
                    <h6 class="mt-2">Total Peserta</h6>
                    <h3><?= $totalPeserta ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    <i class="bi bi-clipboard-check fs-3"></i>
                    <h6 class="mt-2">Sudah Ujian</h6>
                    <h3><?= $sudahUjian ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-danger text-white shadow">
                <div class="card-body">
                    <i class="bi bi-clock-history fs-3"></i>
                    <h6 class="mt-2">Belum Ujian</h6>
                    <h3><?= $belumUjian ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- CHART ROW 1 -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-light">
                    Status Ujian Peserta
                </div>
                <div class="card-body">
                    <canvas id="donutStatus"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-light">
                    Total Skor DISC
                </div>
                <div class="card-body">
                    <canvas id="barDISC"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- CHART ROW 2 -->
    <div class="row g-4 mt-3">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header bg-light">
                    Distribusi Rekomendasi Posisi
                </div>
                <div class="card-body">
                    <canvas id="barPosisi"></canvas>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // Donut Status
    new Chart(document.getElementById('donutStatus'), {
        type: 'doughnut',
        data: {
            labels: ['Sudah Ujian', 'Belum Ujian'],
            datasets: [{
                data: [<?= $sudahUjian ?>, <?= $belumUjian ?>],
                backgroundColor: ['#198754', '#dc3545']
            }]
        }
    });

    // Total DISC
    const levelData = <?= json_encode($grafikLevel) ?>;

    new Chart(document.getElementById('barDISC'), {
        type: 'bar',
        data: {
            labels: ['D', 'I', 'S', 'C'],
            datasets: [{
                label: 'Total Skor',
                data: [
                    levelData.total_d ?? 0,
                    levelData.total_i ?? 0,
                    levelData.total_s ?? 0,
                    levelData.total_c ?? 0
                ],
                backgroundColor: ['#0d6efd', '#20c997', '#ffc107', '#6f42c1']
            }]
        }
    });

    // Distribusi Posisi
    const posisiData = <?= json_encode($grafikPosisi) ?>;

    new Chart(document.getElementById('barPosisi'), {
        type: 'bar',
        data: {
            labels: posisiData.map(p => p.posisi),
            datasets: [{
                label: 'Jumlah Peserta',
                data: posisiData.map(p => p.total),
                backgroundColor: '#0d6efd'
            }]
        }
    });

});
</script>