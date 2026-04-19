<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">
            <i class="bi bi-person-plus me-2"></i> Tambah User
        </h4>
        <a href="index.php?url=admin/users" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-15">

            <div class="card shadow border-1">
                <div class="card-body p-10">

                    <form method="POST" action="index.php?url=admin/store">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama</label>
                            <input type="text"
                                   name="nama"
                                   class="form-control"
                                   placeholder="Masukkan nama lengkap"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   placeholder="contoh@email.com"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">NIK</label>
                            <input type="text"
                                name="nik"
                                class="form-control"
                                placeholder="Masukkan NIK"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   placeholder="Minimal 6 karakter"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Role</label>
                            <select name="role" class="form-select" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="admin">Admin</option>
                                <option value="hr">HR</option>
                                <option value="direksi">Direksi</option>
                                <option value="peserta">Peserta</option>
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success px-4">
                                <i class="bi bi-check-circle"></i> Simpan
                            </button>

                            <a href="index.php?url=admin/users"
                               class="btn btn-outline-secondary px-4">
                                Batal
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>