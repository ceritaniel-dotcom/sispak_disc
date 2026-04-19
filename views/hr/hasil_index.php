<div>

    <h2 class="fw-bold mb-4">Data Hasil DISC</h2>

    <div class="card shadow border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Jabatan</th>
                            <th class="text-center">D</th>
                            <th class="text-center">I</th>
                            <th class="text-center">S</th>
                            <th class="text-center">C</th>
                            <th>Rekomendasi</th>
                            <th class="text-center">Nilai Akhir</th>
                            <th class="text-center">Tanggal</th>
                            <th class="text-center" width="100">Aksi</th>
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

                                    <td class="text-center">
                                        <a href="index.php?url=hr/hasil_detail&id=<?= $h['id_hasil'] ?>"
                                           class="btn btn-info btn-sm">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        <?php else : ?>

                            <tr>
                                <td colspan="11" class="text-center text-muted py-4">
                                    Belum ada hasil ujian
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>