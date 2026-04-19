<div>

    <h2 class="fw-bold mb-4">Tambah Peserta</h2>

    <div class="card shadow border-0">
        <div class="card-body">

            <form method="POST">

                <!-- Pilih Pegawai -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Pilih Pegawai</label>

                    <select name="id_user" id="user_select" class="form-select" required>
                        <option value="">-- Pilih Pegawai --</option>

                        <?php foreach($users as $u): ?>
                           <option value="<?= $u['id_user'] ?>"
                                data-nik="<?= htmlspecialchars($u['nik']) ?>">
                            <?= htmlspecialchars($u['nama']) ?> - 
                            <?= htmlspecialchars($u['email']) ?>
                         </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Jabatan -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Posisi Pekerjaan Sekarang
                    </label>

                    <input type="text"
                           name="jabatan_sekarang"
                           class="form-control"
                           required>
                </div>

                <!-- Nik Peserta -->
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    NIK Peserta Ujian
                </label>
               <input type="text"
                name="nik"
                id="nik_field"
                class="form-control"
                readonly>

            </div>

                <!-- Button -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-check-circle"></i> Simpan
                    </button>

                    <a href="index.php?url=hr/peserta_index"
                       class="btn btn-outline-secondary px-4">
                        <i class="bi bi-arrow-left"></i> Batal
                    </a>
                </div>

            </form>

        </div>
    </div>
<script>
document.addEventListener("DOMContentLoaded", function() {

    const selectUser = document.getElementById("user_select");
    const nikField = document.getElementById("nik_field");

    if(selectUser){
        selectUser.addEventListener("change", function() {

            const selectedOption = this.options[this.selectedIndex];
            const nik = selectedOption.dataset.nik || '';

            nikField.value = nik;

        });
    }

});
</script>
</div>