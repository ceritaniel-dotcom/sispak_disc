<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Kelola User</h3>
            <small class="text-muted">Manajemen akun sistem</small>
        </div>

        <a href="index.php?url=admin/create" class="btn btn-primary">
            <i class="bi bi-person-plus"></i> Tambah User
        </a>
    </div>

    <!-- SEARCH -->
    <div class="mb-3">
        <input type="text"
               id="searchInput"
               class="form-control"
               placeholder="Cari nama, email, role...">
    </div>

    <!-- TABLE -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama</th>
                            <th>NIK</th>
                            <th>Email</th>
                            <th width="12%">Role</th>
                            <th width="10%">Status</th>
                            <th width="8%" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($users)): ?>
                            <?php $no = 1; ?>
                            <?php foreach ($users as $u): ?>

                                <tr>
                                    <td><?= $no++ ?></td>

                                    <td>
                                        <?= htmlspecialchars($u['nama'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <span class="text-muted fw-semibold">
                                            <?= htmlspecialchars($u['nik'] ?? '-') ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($u['email'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <span class="badge bg-secondary text-uppercase">
                                            <?= htmlspecialchars($u['role'] ?? '-') ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php if (($u['status'] ?? '') === 'aktif'): ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-primary dropdown-toggle"
                                                    type="button"
                                                    data-bs-toggle="dropdown">
                                                <i class="bi bi-gear"></i>
                                            </button>

                                            <ul class="dropdown-menu dropdown-menu-end shadow">

                                                <li>
                                                    <a class="dropdown-item"
                                                       href="index.php?url=admin/edit&id=<?= (int)($u['id_user'] ?? 0) ?>">
                                                        <i class="bi bi-pencil-square text-warning"></i> Edit
                                                    </a>
                                                </li>

                                                <li>
                                                    <a class="dropdown-item text-danger"
                                                       href="index.php?url=admin/delete&id=<?= (int)($u['id_user'] ?? 0) ?>"
                                                       onclick="return confirm('Yakin ingin menghapus user ini?')">
                                                        <i class="bi bi-trash"></i> Hapus
                                                    </a>
                                                </li>

                                                <li><hr class="dropdown-divider"></li>

                                                <li>
                                                    <a class="dropdown-item"
                                                       href="index.php?url=admin/cetak_user_pdf&id=<?= (int)($u['id_user'] ?? 0) ?>&preview=1"
                                                       target="_blank">
                                                        <i class="bi bi-eye text-info"></i> Preview PDF
                                                    </a>
                                                </li>

                                                <li>
                                                    <a class="dropdown-item"
                                                       href="index.php?url=admin/cetak_user_pdf&id=<?= (int)($u['id_user'] ?? 0) ?>">
                                                        <i class="bi bi-download text-success"></i> Download PDF
                                                    </a>
                                                </li>

                                            </ul>
                                        </div>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="bi bi-database-x fs-4"></i><br>
                                    Tidak ada data user
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

<!-- ================= SEARCH SCRIPT ================= -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const searchInput = document.getElementById("searchInput");

    if (searchInput) {
        searchInput.addEventListener("keyup", function () {

            const keyword = this.value.toLowerCase().trim();
            const rows = document.querySelectorAll("table tbody tr");

            rows.forEach(function (row) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(keyword) ? "" : "none";
            });

        });
    }

});
</script>