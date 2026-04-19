<div class="container mt-4">
    <h3 class="mb-4">Laporan Hasil DISC</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <?php if (!empty($hasil)): ?>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Posisi Sekarang</th>
                                <th>Rekomendasi Sistem</th>
                                <th>Tanggal Tes</th>
                                <th width="18%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($hasil as $row): ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>

                                    <td><?= htmlspecialchars($row['nama'] ?? '-'); ?></td>

                                    <td><?= htmlspecialchars($row['email'] ?? '-'); ?></td>

                                    <td><?= htmlspecialchars($row['jabatan_sekarang'] ?? '-'); ?></td>

                                    <td class="text-center">
                                        <span class="badge bg-info text-dark">
                                            <?= htmlspecialchars($row['rekomendasi_posisi'] ?? '-'); ?>
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <?= htmlspecialchars($row['tanggal_hasil'] ?? '-'); ?>
                                    </td>

                                    <td class="text-center">
                                        <a href="index.php?url=direksi/cetak_pdf&id=<?= $row['id_hasil']; ?>&preview=1"
                                           target="_blank"
                                           class="btn btn-sm btn-warning me-1">
                                           <i class="bi bi-eye"></i> Preview
                                        </a>

                                        <a href="index.php?url=direksi/cetak_pdf&id=<?= $row['id_hasil']; ?>"
                                           class="btn btn-sm btn-danger">
                                           <i class="bi bi-download"></i> Unduh
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php else: ?>

                <div class="alert alert-warning text-center">
                    Belum ada data hasil DISC.
                </div>

            <?php endif; ?>

        </div>
    </div>
</div>