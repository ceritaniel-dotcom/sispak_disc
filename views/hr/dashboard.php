<h1 class="mb-4 fw-bold">
    Selamat Datang, <?= $_SESSION['user']['nama']; ?>
</h1>

<h4 class="mb-4 fw-bold"> Dashboard HR</h4>

<div class="row g-3">

    <div class="col-md-3">
        <div class="card shadow border-0 bg-primary text-white">
            <div class="card-body">
                <h6>Total Peserta</h6>
                <h3><?= $total_peserta ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0 bg-success text-white">
            <div class="card-body">
                <h6>Sudah Ujian</h6>
                <h3><?= $sudah_ujian ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0 bg-warning text-dark">
            <div class="card-body">
                <h6>Belum Ujian</h6>
                <h3><?= $belum_ujian ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0 bg-dark text-white">
            <div class="card-body">
                <h6>Total Hasil DISC</h6>
                <h3><?= $total_hasil ?></h3>
            </div>
        </div>
    </div>

</div>

<hr class="my-4">

<div class="card shadow border-0">
    <div class="card-header bg-light fw-bold">
        Distribusi Rekomendasi Posisi
    </div>
    <div class="card-body">
        <canvas id="chartPosisi"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById('chartPosisi'), {
    type: 'bar',
    data: {
        labels: [
            <?php foreach($grafik_posisi as $g): ?>
                "<?= $g['posisi'] ?>",
            <?php endforeach; ?>
        ],
        datasets: [{
            label: 'Jumlah',
            data: [
                <?php foreach($grafik_posisi as $g): ?>
                    <?= $g['total'] ?>,
                <?php endforeach; ?>
            ],
            backgroundColor: ['#0d6efd','#198754','#ffc107','#dc3545']
        }]
    }
});
</script>
