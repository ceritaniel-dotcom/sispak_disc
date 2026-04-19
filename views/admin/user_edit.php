<div class="container-fluid px-4 mt-4">
    <!-- HEADER -->
  <div class="mb-4 border-bottom pb-2">
    <h4 class="fw-bold mb-1">Edit Data Pengguna</h4>
    <p class="text-muted mb-0 small">Perbarui informasi akun pada sistem secara akurat dan terstruktur.</p>
</div>

    <div class="card shadow-sm border-2" style="max-width:1500px;">
        <div class="card-body">

            <form method="POST" action="index.php?url=admin/update">

                <input type="hidden" name="id" value="<?= (int)$user['id_user'] ?>">

                <!-- Nama -->
                <div class="mb-3 ">
                    <label class="form-label fw-semibold ">Nama</label>
                    <input type="text"
                           name="nama"
                           class="form-control"
                           value="<?= htmlspecialchars($user['nama']) ?>"
                           required>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="<?= htmlspecialchars($user['email']) ?>"
                           required>
                </div>

                <!-- Role -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Role</label>
                    <select name="role" class="form-select" required>

                        <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
                        <option value="hr" <?= $user['role']=='hr'?'selected':'' ?>>HR</option>
                        <option value="peserta" <?= $user['role']=='peserta'?'selected':'' ?>>Peserta</option>
                        <option value="direksi" <?= $user['role']=='direksi'?'selected':'' ?>>Direksi</option>

                    </select>
                </div>

                <!-- Status -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select" required>

                        <option value="aktif" <?= $user['status']=='aktif'?'selected':'' ?>>Aktif</option>
                        <option value="nonaktif" <?= $user['status']=='nonaktif'?'selected':'' ?>>Nonaktif</option>

                    </select>
                </div>

                <!-- Buttons -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-cloud-arrow-up"></i> Update
                    </button>

                    <a href="index.php?url=admin/users"
                       class="btn btn-outline-secondary px-4">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>