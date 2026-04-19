<div class="container mt-4">
    <h3 class="mb-4">Laporan Data Users</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <?php if (!empty($users)): ?>

                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <a href="index.php?url=direksi/cetak_users_pdf&preview=1"
                           target="_blank"
                           class="btn btn-warning me-2">
                            Preview PDF
                        </a>

                        <a href="index.php?url=direksi/cetak_users_pdf"
                           class="btn btn-danger">
                            Unduh PDF
                        </a>
                    </div>
                </div>

                <!-- Tabel -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th width="10%">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($user['nama']); ?></td>
                                    <td><?= htmlspecialchars($user['email']); ?></td>
                                    <td><?= htmlspecialchars($user['role']); ?></td>
                                    <td class="text-center">
                                        <?php
                                            $status = strtolower($user['status']);

                                            if ($status === 'aktif') {
                                                $badgeClass = 'bg-success';
                                                $statusText = 'Aktif';
                                            } elseif ($status === 'nonaktif') {
                                                $badgeClass = 'bg-danger';
                                                $statusText = 'Nonaktif';
                                            } else {
                                                $badgeClass = 'bg-secondary';
                                                $statusText = htmlspecialchars($user['status']);
                                            }
                                        ?>
                                        <span class="badge <?= $badgeClass ?>">
                                            <?= $statusText; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php else: ?>

                <div class="alert alert-warning text-center">
                    Tidak ada data user.
                </div>

            <?php endif; ?>

        </div>
    </div>
</div>