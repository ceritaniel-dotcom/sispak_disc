<div class="container-fluid">

    <!-- HEADER -->
    <div class="mb-4">
        <h4 class="fw-bold mb-0">Konfirmasi Akun</h4>
        <small class="text-muted">Persetujuan akun user baru</small>
    </div>

    <div class="card shadow-sm border-0">

        <div class="card-header bg-primary text-white fw-semibold">
            <i class="bi bi-person-check me-2"></i>
            Daftar User Menunggu Persetujuan
        </div>

        <div class="card-body">

            <?php if ($pendingUsers && $pendingUsers->num_rows > 0): ?>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th width="12%">Role</th>
                                <th width="12%">Status</th>
                                <th width="15%" class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php $no = 1; while ($user = $pendingUsers->fetch_assoc()): ?>
                                <tr>

                                    <td><?= $no++ ?></td>

                                    <td><?= htmlspecialchars($user['nama']) ?></td>

                                    <td><?= htmlspecialchars($user['email']) ?></td>

                                    <td>
                                        <span class="badge bg-secondary text-uppercase">
                                            <?= htmlspecialchars($user['role']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="badge bg-warning text-dark">
                                            <?= htmlspecialchars($user['status']) ?>
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">

                                            <a href="index.php?url=admin/approve&id=<?= (int)$user['id_user'] ?>"
                                               class="btn btn-success btn-sm"
                                               onclick="return confirm('Setujui user ini?')">
                                                <i class="bi bi-check-circle"></i> Approve
                                            </a>

                                            <a href="index.php?url=admin/delete&id=<?= (int)$user['id_user'] ?>"
                                               class="btn btn-outline-danger btn-sm"
                                               onclick="return confirm('Hapus user ini?')">
                                                <i class="bi bi-trash"></i>
                                            </a>

                                        </div>
                                    </td>

                                </tr>
                            <?php endwhile; ?>

                        </tbody>
                    </table>
                </div>

            <?php else: ?>

                <div class="alert alert-success text-center mb-0">
                    <i class="bi bi-check-circle fs-5"></i><br>
                    Tidak ada user yang menunggu persetujuan.
                </div>

            <?php endif; ?>

        </div>
    </div>

</div>