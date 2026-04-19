<div>

    <!-- Judul -->
    <h2 class="fw-bold mb-4">Laporan Hasil DISC</h2>

    <!-- Tombol Download PDF -->
    <div class="mb-3">
        <a href="index.php?url=hr/cetak_laporan"
           class="btn btn-danger">
            <i class="bi bi-file-earmark-pdf"></i> Download Laporan PDF
        </a>
        <a href="index.php?url=hr/preview_laporan&tanggal_mulai=<?= $_GET['tanggal_mulai'] ?? '' ?>&tanggal_selesai=<?= $_GET['tanggal_selesai'] ?? '' ?>&jabatan=<?= $_GET['jabatan'] ?? '' ?>" 
        class="btn btn-warning">
            Preview
        </a>
    </div>

    <!-- Form Filter -->
    <form method="GET" action="index.php" class="mb-4">
        <input type="hidden" name="url" value="hr/laporan">

        <div class="row g-3">

            <div class="col-md-3">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date"
                       name="tanggal_mulai"
                       value="<?= htmlspecialchars($_GET['tanggal_mulai'] ?? '') ?>"
                       class="form-control">
            </div>

            <div class="col-md-3">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date"
                       name="tanggal_selesai"
                       value="<?= htmlspecialchars($_GET['tanggal_selesai'] ?? '') ?>"
                       class="form-control">
            </div>

            <div class="col-md-3">
                <label class="form-label">Posisi Sebelum Mutasi</label>
                <input type="text"
                       name="jabatan"
                       placeholder="Tulus Nama Posisi"
                       value="<?= htmlspecialchars($_GET['jabatan'] ?? '') ?>"
                       class="form-control">
            </div>

            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel"></i> Filter
                </button>
            </div>

        </div>
    </form>

    <!-- Tabel -->
    <div class="card shadow border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Posisi Sebelumnya</th>
                            <th class="text-center">D</th>
                            <th class="text-center">I</th>
                            <th class="text-center">S</th>
                            <th class="text-center">C</th>
                            <th>Hasil Mutasi</th>
                            <th class="text-center">Nilai Akhir</th>
                            <th class="text-center">Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($hasil)) : ?>
                            <?php foreach ($hasil as $h) : ?>
                                <tr>
                                    <td><?= htmlspecialchars($h['nama']) ?></td>
                                    <td><?= htmlspecialchars($h['email']) ?></td>
                                    <td><?= htmlspecialchars($h['jabatan_sekarang']) ?></td>

                                    <td class="text-center fw-bold"><?= $h['skor_d'] ?></td>
                                    <td class="text-center fw-bold"><?= $h['skor_i'] ?></td>
                                    <td class="text-center fw-bold"><?= $h['skor_s'] ?></td>
                                    <td class="text-center fw-bold"><?= $h['skor_c'] ?></td>

                                    <td>
                                        <span class="badge bg-primary px-3 py-2">
                                            <?= htmlspecialchars($h['rekomendasi_posisi']) ?>
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <?= number_format($h['nilai_akhir'], 3) ?>
                                    </td>

                                    <td class="text-center">
                                        <?= htmlspecialchars($h['tanggal_hasil']) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else : ?>

                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    Belum ada data hasil DISC
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>