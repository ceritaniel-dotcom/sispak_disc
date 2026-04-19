
<div class="container mt-6">
<!-- <<div class="content-wrapper"> -->

    <h2 class="mb-4 fw-bold">Tambah Rule Pakar</h2>

    <div class="card shadow border-0">
        <div class="card-header bg-light fw-bold">
            Form Rule Pakar
        </div>
        <div class="card-body">

            <form method="POST" action="index.php?url=hr/rule_store">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Posisi</label>
                        <input type="text" name="kode_posisi" class="form-control" placeholder="Contoh: J001" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Posisi</label>
                        <input type="text" name="nama_posisi" class="form-control" placeholder="Contoh: Sales & Marketing" required>
                    </div>

                </div>

                <hr>

                <h6 class="fw-bold mb-3">Bobot DISC (0 - 1)</h6>

                <div class="row">

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Bobot D (Dominance)</label>
                        <input type="number" step="0.01" min="0" max="1" name="bobot_d" class="form-control"  placeholder="Contoh angka desimal 0,4"required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Bobot I (Influence)</label>
                        <input type="number" step="0.01" min="0" max="1" name="bobot_i" class="form-control"  placeholder="Contoh angka desimal 0,4" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Bobot S (Steadiness)</label>
                        <input type="number" step="0.01" min="0" max="1" name="bobot_s" class="form-control"  placeholder="Contoh angka desimal 0,4" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Bobot C (Compliance)</label>
                        <input type="number" step="0.01" min="0" max="1" name="bobot_c" class="form-control" placeholder="Contoh angka desimal 0,4" required>
                    </div>

                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi / Rasional</label>
                    <textarea name="deskripsi" class="form-control" rows="4" placeholder="Penjelasan kenapa posisi ini cocok dengan bobot tersebut..."></textarea>
                </div>

                <div class="d-flex justify-content-between">

                    <a href="index.php?url=hr/rule_index" class="btn btn-secondary">
                        <i class="bi bi-skip-backward-circle-fill"></i>
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-bookmark-check-fill"></i>
                        Simpan Rule
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>
