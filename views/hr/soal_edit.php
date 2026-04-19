<div class="container mt-4">

    <h2 class="fw-bold mb-4">Edit Soal DISC</h2>

    <div class="card shadow border-0">
        <div class="card-body">

            <form method="POST" action="index.php?url=hr/soal_update">

                <input type="hidden" name="id" value="<?= $soal['id_soal'] ?>">

                <div class="mb-3">
                    <label class="form-label">Nomor Soal</label>
                    <input type="number" 
                           name="nomor" 
                           class="form-control"
                           value="<?= $soal['nomor'] ?>" 
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pernyataan</label>
                    <textarea name="pertanyaan" 
                              class="form-control" 
                              rows="3"
                              required><?= htmlspecialchars($soal['pertanyaan']) ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tipe DISC</label>
                    <select name="tipe" class="form-select" required>
                        <option value="D" <?= $soal['tipe']=='D'?'selected':'' ?>>D (Dominance)</option>
                        <option value="I" <?= $soal['tipe']=='I'?'selected':'' ?>>I (Influence)</option>
                        <option value="S" <?= $soal['tipe']=='S'?'selected':'' ?>>S (Steadiness)</option>
                        <option value="C" <?= $soal['tipe']=='C'?'selected':'' ?>>C (Compliance)</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save"></i> Update
                </button>

                <a href="index.php?url=hr/soal_index" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>
