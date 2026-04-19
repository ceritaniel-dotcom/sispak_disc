<div class="container-fluid px-3 py-3">

<style>
/* ================= UI STYLE ================= */
body{
    background:#f4f6f9;
}
.card-clean{
    border:none;
    border-radius:20px;
    box-shadow:0 15px 40px rgba(0,0,0,0.06);
}
.section-title{
    font-weight:600;
    color:#1f2d3d;
    letter-spacing:.5px;
}
.badge-soft{
    padding:8px 18px;
    border-radius:50px;
    font-weight:500;
    font-size:13px;
}
.info-label{
    font-size:13px;
    color:#6c757d;
}
.info-value{
    font-weight:600;
    color:#1f2d3d;
}
.progress{
    height:10px;
    border-radius:20px;
    background:#edf2f7;
}
.progress-bar{
    border-radius:20px;
}
.score-box{
    background:#f8fafc;
    padding:15px;
    border-radius:15px;
    font-weight:600;
}
.interpretasi-box{
    background:#f8fbff;
    padding:20px;
    border-radius:15px;
    font-size:14px;
    line-height:1.6;
}
</style>

<!-- ================= HEADER ================= -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Detail Hasil DISC</h4>

    <a href="index.php?url=hr/hasil_index"
       class="btn btn-outline-secondary btn-sm rounded-pill px-4">
        Kembali
    </a>
</div>

<div class="row g-4">

    <!-- ================= LEFT PANEL ================= -->
    <div class="col-lg-5">
        <div class="card card-clean">
            <div class="card-body p-4">

                <h6 class="section-title mb-4">Informasi Peserta</h6>

                <!-- Data Peserta -->
                <div class="mb-3">
                    <div class="info-label">Nama</div>
                    <div class="info-value">
                        <?= htmlspecialchars($detail['nama'] ?? '-') ?>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="info-label">Email</div>
                    <div class="info-value">
                        <?= htmlspecialchars($detail['email'] ?? '-') ?>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="info-label">Posisi Sebelumnya</div>
                    <div class="info-value">
                        <?= htmlspecialchars($detail['jabatan_sekarang'] ?? '-') ?>
                    </div>
                </div>

                <hr>

                <!-- Rekomendasi -->
                <div class="mb-3">
                    <div class="info-label mb-1">Rekomendasi Sistem</div>
                    <span class="badge bg-primary badge-soft">
                        <?= htmlspecialchars($detail['rekomendasi_posisi'] ?? '-') ?>
                    </span>
                </div>

                <div class="mb-3">
                    <div class="info-label">Nilai Kesesuaian</div>
                    <div class="info-value">
                        <?= number_format((float)($detail['nilai_akhir'] ?? 0), 2) ?>%
                    </div>
                </div>

                <div class="mb-3">
                    <div class="info-label">Tipe DISC</div>
                    <span class="badge bg-dark badge-soft">
                        <?= htmlspecialchars($detail['tipe_kepribadian'] ?? '-') ?>
                    </span>
                </div>

                <div class="mb-4">
                    <div class="info-label">Tanggal Tes</div>
                    <div class="info-value">
                        <?= htmlspecialchars($detail['tanggal_hasil'] ?? '-') ?>
                    </div>
                </div>

                <hr>

                <!-- ================= TOP 3 ================= -->
                <h6 class="section-title mb-3">Top 3 Rekomendasi Posisi</h6>

                <?php if (!empty($top3)): ?>
                    <?php foreach ($top3 as $index => $item): ?>
                        <?php $persen = round((float)($item['nilai'] ?? 0), 2); ?>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between">
                                <small class="fw-semibold">
                                    <?= ($index + 1) ?>.
                                    <?= htmlspecialchars($item['nama_posisi'] ?? '-') ?>
                                </small>
                                <small class="text-muted"><?= $persen ?>%</small>
                            </div>

                            <div class="progress mt-2">
                                <div class="progress-bar 
                                    <?= $index==0 ? 'bg-primary' : ($index==1 ? 'bg-success' : 'bg-warning') ?>"
                                    style="width: <?= $persen ?>%">
                                </div>
                            </div>
                        </div>

                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted">Data rekomendasi belum tersedia.</p>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <!-- ================= RIGHT PANEL ================= -->
    <div class="col-lg-7">
        <div class="card card-clean">
            <div class="card-body p-4">

                <h6 class="section-title text-center mb-4">
                    Grafik Profil DISC
                </h6>

                <div style="height:380px;">
                    <canvas id="discRadar"></canvas>
                </div>

                <hr class="my-4">

                <!-- ================= SKOR DISC ================= -->
                <div class="row text-center g-3">
                    <div class="col-3">
                        <div class="score-box text-danger">
                            D<br><?= number_format((float)($detail['skor_d'] ?? 0), 2) ?>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="score-box text-warning">
                            I<br><?= number_format((float)($detail['skor_i'] ?? 0), 2) ?>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="score-box text-success">
                            S<br><?= number_format((float)($detail['skor_s'] ?? 0), 2) ?>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="score-box text-primary">
                            C<br><?= number_format((float)($detail['skor_c'] ?? 0), 2) ?>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <?php
                // ================= DOMINANT DISC =================
                $skor = [
                    'Dominance (D)' => (float)($detail['skor_d'] ?? 0),
                    'Influence (I)' => (float)($detail['skor_i'] ?? 0),
                    'Steadiness (S)' => (float)($detail['skor_s'] ?? 0),
                    'Compliance (C)' => (float)($detail['skor_c'] ?? 0),
                ];

                $dominant = array_keys($skor, max($skor))[0];
                ?>

                <!-- ================= INTERPRETASI ================= -->
                <div class="interpretasi-box">
                    <strong>Interpretasi Profil:</strong><br><br>

                    Profil menunjukkan kecenderungan dominan pada
                    <strong><?= $dominant ?></strong>.

                    Berdasarkan analisis sistem pakar metode forward chaining,
                    kandidat direkomendasikan untuk posisi
                    <strong><?= htmlspecialchars($detail['rekomendasi_posisi'] ?? '-') ?></strong>
                    dengan tingkat kesesuaian kompetensi sebesar
                    <strong><?= number_format((float)($detail['nilai_akhir'] ?? 0), 2) ?>%</strong>.
                </div>

            </div>
        </div>
    </div>

</div>
</div>

<!-- ================= CHART JS ================= -->
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-zoom@2.0.1/dist/chartjs-plugin-zoom.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const ctx = document.getElementById("discRadar");
    if (!ctx) return;

    // ================= DATA =================
    const mostData = [
        <?= (float)($detail['most_d'] ?? 0) ?>,
        <?= (float)($detail['most_i'] ?? 0) ?>,
        <?= (float)($detail['most_s'] ?? 0) ?>,
        <?= (float)($detail['most_c'] ?? 0) ?>
    ];

    const leastData = [
        <?= (float)($detail['least_d'] ?? 0) ?>,
        <?= (float)($detail['least_i'] ?? 0) ?>,
        <?= (float)($detail['least_s'] ?? 0) ?>,
        <?= (float)($detail['least_c'] ?? 0) ?>
    ];

    const changeData = [
        <?= (float)($detail['change_d'] ?? $detail['skor_d'] ?? 0) ?>,
        <?= (float)($detail['change_i'] ?? $detail['skor_i'] ?? 0) ?>,
        <?= (float)($detail['change_s'] ?? $detail['skor_s'] ?? 0) ?>,
        <?= (float)($detail['change_c'] ?? $detail['skor_c'] ?? 0) ?>
    ];

    // ================= RENDER CHART =================
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['D','I','S','C'],
            datasets: [
                {
                    label: 'Mask Public Self (MOST)',
                    data: mostData,
                    borderColor: '#0d6efd',
                    borderWidth: 2,
                    tension: 0.3
                },
                {
                    label: 'Core Private Self (LEAST)',
                    data: leastData,
                    borderColor: '#dc3545',
                    borderWidth: 2,
                    tension: 0.3
                },
                {
                    label: 'Mirror Perceived Self',
                    data: changeData,
                    borderColor: '#6f42c1',
                    borderWidth: 3,
                    tension: 0.3
                }
            ]
        },
        options: {
    responsive: true,
    maintainAspectRatio: false,

    plugins: {
        legend: { display: true },

        // ZOOM CONFIG
        zoom: {
            pan: {
                enabled: true,
                mode: 'xy'
            },
            zoom: {
                wheel: {
                    enabled: true // scroll mouse
                },
                pinch: {
                    enabled: true // touch screen
                },
                mode: 'xy'
            }
        }
    },

    scales: {
        y: {
            min: -10,
            max: 10,
            ticks: { stepSize: 1 },
            grid: { color: '#e9ecef' }
        },
        x: {
            grid: { display: false }
        }
    }
}
    });

});
</script>