<div class="container mt-4">

    <h3 class="mb-4 fw-bold">
        Penyusunan dan Input Butir DISC 
        <small class="text-muted">(HR Expert Panel)</small>
    </h3>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php unset($_SESSION['error']); endif; ?>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php unset($_SESSION['success']); endif; ?>

    <div class="card shadow border-0">
        <div class="card-body p-4">

            <form method="POST" action="index.php?url=hr/soal_store">

                <!-- Nomor Soal -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nomor Soal</label>
                    <input 
                        type="number" 
                        name="nomor" 
                        class="form-control" 
                        min="1"
                        required
                    >
                    <small class="text-muted">
                        1 nomor berisi 4 pernyataan (D, I, S, C)
                    </small>
                </div>

                <hr>

                <!-- Pernyataan D -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Pernyataan D (Dominance)
                    </label>
                    <textarea 
                        name="d" 
                        class="form-control" 
                        rows="3"
                        maxlength="255"
                        required
                    ></textarea>
                </div>

                <!-- Pernyataan I -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Pernyataan I (Influence)
                    </label>
                    <textarea 
                        name="i" 
                        class="form-control" 
                        rows="3"
                        maxlength="255"
                        required
                    ></textarea>
                </div>

                <!-- Pernyataan S -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Pernyataan S (Steadiness)
                    </label>
                    <textarea 
                        name="s" 
                        class="form-control" 
                        rows="3"
                        maxlength="255"
                        required
                    ></textarea>
                </div>

                <!-- Pernyataan C -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Pernyataan C (Compliance)
                    </label>
                    <textarea 
                        name="c" 
                        class="form-control" 
                        rows="3"
                        maxlength="255"
                        required
                    ></textarea>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Simpan
                    </button>

                    <a href="index.php?url=hr/soal_index" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>