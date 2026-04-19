<?php
// ==============================
// INISIALISASI DATA
// ==============================
$hasil = $hasil ?? null;
$belumUjian = empty($hasil);
?>

<style>
/* ================= UI STYLE ================= */
body { background: #f4f6f9; }

.disc-card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 12px 35px rgba(0,0,0,0.06);
    background: #ffffff;
}

.section-title {
    font-weight: 600;
    color: #1f2d3d;
}

.tipe-box {
    display: inline-block;
    padding: 12px 30px;
    border-radius: 50px;
    background: linear-gradient(135deg, #1f2937, #374151);
    color: #fff;
    font-weight: 600;
}

.disc-item {
    border-radius: 16px;
    padding: 25px 15px;
    background: #f9fafb;
}

.disc-letter { font-size: 30px; font-weight: 800; }
.disc-score  { font-size: 28px; font-weight: 700; }

.rekomendasi-box {
    border-radius: 18px;
    background: linear-gradient(135deg, #eef4ff, #f8fbff);
    padding: 30px;
    border-left: 6px solid #0d6efd;
}

.nilai-box {
    background: #fff;
    padding: 8px 16px;
    border-radius: 30px;
    display: inline-block;
}

.info-meta { font-size: 13px; color: #6c757d; }
</style>

<div class="container-fluid px-4 py-4">

    <!-- ================= HEADER ================= -->
    <h2 class="mb-4 fw-bold">Hasil Analisis DISC</h2>

    <?php if ($belumUjian): ?>

        <!-- ================= BELUM UJIAN ================= -->
        <div class="alert alert-warning rounded-4">
            Anda belum mengikuti asesmen DISC.
        </div>

    <?php else: ?>

        <?php
        // ================= FORMAT DATA =================
        $skorD = number_format((float)($hasil['skor_d'] ?? 0), 2);
        $skorI = number_format((float)($hasil['skor_i'] ?? 0), 2);
        $skorS = number_format((float)($hasil['skor_s'] ?? 0), 2);
        $skorC = number_format((float)($hasil['skor_c'] ?? 0), 2);

        $posisi  = htmlspecialchars($hasil['rekomendasi_posisi'] ?? '-');
        $nilai   = round((float)($hasil['nilai_akhir'] ?? 0), 2);
        $tanggal = htmlspecialchars($hasil['tanggal_hasil'] ?? '-');
        $tipe    = htmlspecialchars($hasil['tipe_kepribadian'] ?? '-');
        ?>

        <!-- ================= PROFIL DISC ================= -->
        <div class="card disc-card mb-4">
            <div class="card-body">

                <h5 class="section-title mb-4">Profil Kepribadian DISC</h5>

                <div class="text-center mb-4">
                    <div class="tipe-box">
                        PROFIL KEPRIBADIAN: <?= $tipe ?>
                    </div>
                </div>

                <!-- LIST DISC -->
                <div class="row text-center g-4">
                    <?php
                    $disc = [
                        ['D','Dominance',$skorD,'danger'],
                        ['I','Influence',$skorI,'warning'],
                        ['S','Steadiness',$skorS,'success'],
                        ['C','Compliance',$skorC,'primary']
                    ];
                    foreach ($disc as $d):
                    ?>
                        <div class="col-md-3">
                            <div class="disc-item">
                                <div class="disc-letter text-<?= $d[3] ?>">
                                    <?= $d[0] ?>
                                </div>
                                <div class="text-muted small">
                                    <?= $d[1] ?>
                                </div>
                                <div class="disc-score text-<?= $d[3] ?>">
                                    <?= $d[2] ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>

        <!-- ================= GRAFIK DISC ================= -->
        <div class="card disc-card mb-4">
            <div class="card-body">

                <h2 class="text-center fw-semibold mb-4">
                    Hasil Konsultasi Pakar
                </h2>

                <h5 class="section-title mb-4">
                    Grafik DISC: Mask, Core, Mirror
                </h5>

                <div class="row text-center">

                    <!-- MOST -->
                    <div class="col-md-4 mb-4">
                        <h5 class="fw-semibold mb-2">Mask Public Self (MOST)</h5>
                        <p class="text-muted small mb-3">
                            Gambaran perilaku saat beradaptasi di lingkungan sosial.
                        </p>
                        <canvas id="chartMost"></canvas>
                    </div>

                    <!-- LEAST -->
                    <div class="col-md-4 mb-4">
                        <h5 class="fw-semibold mb-2">Core Private Self (LEAST)</h5>
                        <p class="text-muted small mb-3">
                            Kepribadian asli saat tidak menyesuaikan diri.
                        </p>
                        <canvas id="chartLeast"></canvas>
                    </div>

                    <!-- CHANGE -->
                    <div class="col-md-4 mb-4">
                        <h5 class="fw-semibold mb-2">Mirror Perceived Self</h5>
                        <p class="text-muted small mb-3">
                            Persepsi orang lain terhadap diri Anda.
                        </p>
                        <canvas id="chartChange"></canvas>
                    </div>

                </div>

            </div>
        </div>

        <!-- ================= REKOMENDASI ================= -->
        <div class="card disc-card">
            <div class="card-body">

                <h5 class="section-title mb-4">
                    Rekomendasi Penempatan Posisi
                </h5>

                <div class="rekomendasi-box mb-3">
                    <h4 class="fw-bold text-primary">
                        <?= $posisi ?>
                    </h4>
                    <div class="nilai-box">
                        Tingkat Kesesuaian: <b><?= $nilai ?>%</b>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div class="info-meta">
                        Tanggal Asesmen: <?= $tanggal ?>
                    </div>

                    <!-- ACTION BUTTON -->
                    <div class="d-flex gap-2">
                        <a href="index.php?url=peserta/cetak_pdf&preview=1"
                           target="_blank"
                           class="btn btn-outline-primary btn-sm rounded-pill px-4">
                            Preview PDF
                        </a>

                        <a href="index.php?url=peserta/cetak_pdf"
                           class="btn btn-primary btn-sm rounded-pill px-4">
                            Unduh PDF
                        </a>
                    </div>
                </div>

            </div>
        </div>

        <!-- ================= CHART JS ================= -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
        const labels = ['D','I','S','C'];

        // Fungsi render chart
        function draw(id, data){
            new Chart(document.getElementById(id), {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        data: data,
                        borderColor: '#8b5cf6',
                        backgroundColor: 'rgba(139,92,246,.15)',
                        pointBackgroundColor: '#8b5cf6',
                        pointRadius: 5,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { min: -10, max: 10 }
                    }
                }
            });
        }

        // ================= DATA CHART =================
        draw('chartMost', [
            <?= (float)($hasil['most_d'] ?? 0) ?>,
            <?= (float)($hasil['most_i'] ?? 0) ?>,
            <?= (float)($hasil['most_s'] ?? 0) ?>,
            <?= (float)($hasil['most_c'] ?? 0) ?>
        ]);

        draw('chartLeast', [
            <?= (float)($hasil['least_d'] ?? 0) ?>,
            <?= (float)($hasil['least_i'] ?? 0) ?>,
            <?= (float)($hasil['least_s'] ?? 0) ?>,
            <?= (float)($hasil['least_c'] ?? 0) ?>
        ]);

        draw('chartChange', [
            <?= (float)($hasil['skor_d'] ?? 0) ?>,
            <?= (float)($hasil['skor_i'] ?? 0) ?>,
            <?= (float)($hasil['skor_s'] ?? 0) ?>,
            <?= (float)($hasil['skor_c'] ?? 0) ?>
        ]);
        </script>

    <?php endif; ?>

</div>