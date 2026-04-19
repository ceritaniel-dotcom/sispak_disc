<h2 class="mb-4">Edit Jadwal Ujian</h2>

<form method="POST" action="index.php?url=hr/jadwal_update">

    <input type="hidden" name="id" value="<?= $jadwal['id_jadwal'] ?>">

    <div class="mb-3">
        <label>Nama Jadwal</label>
        <input type="text" name="nama_jadwal" 
               value="<?= $jadwal['nama_jadwal'] ?>" 
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Tanggal</label>
        <input type="date" name="tanggal" 
               value="<?= $jadwal['tanggal'] ?>" 
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Jam Mulai</label>
        <input type="time" name="jam_mulai" 
               value="<?= $jadwal['jam_mulai'] ?>" 
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Jam Selesai</label>
        <input type="time" name="jam_selesai" 
               value="<?= $jadwal['jam_selesai'] ?>" 
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Lokasi</label>
        <input type="text" name="lokasi" 
               value="<?= $jadwal['lokasi'] ?>" 
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="Aktif" <?= $jadwal['status']=='Aktif'?'selected':'' ?>>Aktif</option>
            <option value="Nonaktif" <?= $jadwal['status']=='Nonaktif'?'selected':'' ?>>Nonaktif</option>
        </select>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="index.php?url=hr/jadwal_index" class="btn btn-secondary">Kembali</a>

</form>
