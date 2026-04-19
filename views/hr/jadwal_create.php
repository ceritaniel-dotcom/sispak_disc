<div class="container mt-4">

    <!-- ================= HEADER ================= -->
    <h3>Tambah Jadwal Ujian</h3>

    <!-- ================= ALERT ERROR ================= -->
    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($_SESSION['error']); ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- ================= FORM ================= -->
    <form method="POST" action="index.php?url=hr/jadwal_store">

        <!-- Nama Jadwal -->
        <div class="mb-3">
            <label>Nama Jadwal</label>
            <input 
                type="text" 
                name="nama_jadwal" 
                class="form-control" 
                required>
        </div>

        <!-- Tanggal -->
        <div class="mb-3">
            <label>Tanggal</label>
            <input 
                type="date" 
                name="tanggal" 
                class="form-control"
                min="<?= date('Y-m-d'); ?>" 
                required>
        </div>

        <!-- Jam Mulai -->
        <div class="mb-3">
            <label>Jam Mulai</label>
            <input 
                type="time" 
                id="jam_mulai" 
                name="jam_mulai" 
                class="form-control" 
                required>
        </div>

        <!-- Jam Selesai -->
        <div class="mb-3">
            <label>Jam Selesai</label>
            <input 
                type="time" 
                id="jam_selesai" 
                name="jam_selesai" 
                class="form-control" 
                required>
        </div>

        <!-- Lokasi -->
        <div class="mb-3">
            <label>Lokasi</label>
            <input 
                type="text" 
                name="lokasi" 
                class="form-control"
                value="Kantor PT Digitama Sinergi Indonesia">
        </div>

        <!-- Status -->
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="Belum Ujian">Belum Ujian</option>
                <option value="Sedang Ujian">Sedang Ujian</option>
                <option value="Terlaksana">Terlaksana</option>
            </select>
        </div>

        <!-- ================= PILIH PESERTA ================= -->
        <div class="mb-3">
            <label class="form-label fw-bold">Pilih Peserta Ujian</label>

            <div class="row">
                <?php if (!empty($peserta)): ?>
                    <?php foreach ($peserta as $p): ?>
                        <div class="col-md-4">
                            <div class="form-check">

                                <input 
                                    class="form-check-input"
                                    type="checkbox"
                                    name="peserta[]"
                                    value="<?= (int) $p['id_peserta']; ?>">

                                <label class="form-check-label">
                                    <?= htmlspecialchars($p['nama']); ?>
                                </label>

                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted">Belum ada peserta tersedia.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- ================= BUTTON ================= -->
        <button type="submit" class="btn btn-success">
            Simpan
        </button>

        <a href="index.php?url=hr/jadwal_index" class="btn btn-secondary">
            Kembali
        </a>

    </form>

    <!-- ================= SCRIPT AUTO JAM SELESAI ================= -->
    <script>
    // Auto isi jam selesai +30 menit dari jam mulai
    document.getElementById('jam_mulai').addEventListener('change', function() {

        let jamMulai = this.value;
        if (!jamMulai) return;

        // Pecah jam & menit
        let [jam, menit] = jamMulai.split(':').map(Number);

        // Buat objek waktu
        let date = new Date();
        date.setHours(jam);
        date.setMinutes(menit + 30); // tambah 30 menit

        // Format HH:MM
        let jamSelesai = date.toTimeString().slice(0, 5);

        // Set ke input selesai
        document.getElementById('jam_selesai').value = jamSelesai;
    });
    </script>

</div>