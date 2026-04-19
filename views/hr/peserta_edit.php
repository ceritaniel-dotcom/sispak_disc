<div class="container-fluid px-3 py-3">


        <h3 class="mb-4">Edit Peserta</h3>

        <div class="card shadow-sm">
            <div class="card-body">

                <form method="POST" action="index.php?url=hr/peserta_update">

                    <input type="hidden" name="id" value="<?= $peserta['id_peserta']; ?>">

                    <div class="form-group mb-3">
                        <label>Nama</label>
                        <input type="text" class="form-control"
                               value="<?= htmlspecialchars($peserta['nama']); ?>"
                               readonly>
                    </div>

                    <div class="form-group mb-3">
                        <label>Email</label>
                        <input type="text" class="form-control"
                               value="<?= htmlspecialchars($peserta['email']); ?>"
                               readonly>
                    </div>

                    <div class="form-group mb-3">
                        <label>Jabatan Sekarang</label>
                        <input type="text" name="jabatan_sekarang"
                               class="form-control"
                               value="<?= htmlspecialchars($peserta['jabatan_sekarang']); ?>"
                               required>
                    </div>

                    <div class="form-group mb-3">
                        <label>Status Ujian</label>

                        <?php
                        // hitung status otomatis
                        $status = $peserta['status'] ?? 'Belum Ujian';
                        ?>

                        <?php if ($status == 'Sudah Ujian'): ?>
                            <input type="text" class="form-control bg-success text-white"
                                   value="Sudah Ujian" readonly>
                        <?php else: ?>
                            <input type="text" class="form-control bg-secondary text-white"
                                   value="Belum Ujian" readonly>
                        <?php endif; ?>

                    </div>

                    <button type="submit" class="btn btn-success">
                        Update
                    </button>

                    <a href="index.php?url=hr/peserta_index"
                       class="btn btn-secondary">
                        Batal
                    </a>

                </form>

            </div>
        </div>

    </div>
</div>
