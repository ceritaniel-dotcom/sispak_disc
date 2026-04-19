<div class="container-fluid">

    <h2 class="fw-bold mb-4">Data Peserta Ujian DISC</h2>

    <a href="index.php?url=hr/peserta_create" 
       class="btn btn-primary mb-3">
        <i class="bi bi-plus-circle"></i> Tambah Peserta
    </a>

    <div class="card shadow border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    
                    <thead class="table-light">
                        <tr>
                            <th>Nama Peserta</th>
                            <th>Email</th>
                             <th>NIK</th>
                             <th>Posisi Sekarang</th>
                            <th class="text-center" width="150">Status Ujian</th>
                            <th class="text-center" width="140">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($peserta)) : ?>
                            <?php foreach ($peserta as $p) : ?>

                                <tr>
                                    <td><?= htmlspecialchars($p['nama']) ?></td>
                                    <td><?= htmlspecialchars($p['email']) ?></td>
                                     <td><?= htmlspecialchars($p['nik']) ?></td>
                                    <td><?= htmlspecialchars($p['jabatan_sekarang']) ?></td>

                                    <td class="text-center">
                                        <?php if ($p['status'] === 'Sudah Ujian') : ?>
                                            <span class="badge bg-success px-3 py-2">
                                                Sudah Ujian
                                            </span>
                                        <?php else : ?>
                                            <span class="badge bg-secondary px-3 py-2">
                                                Belum Ujian
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="text-center">
                                        <a href="index.php?url=hr/peserta_edit&id=<?= $p['id_peserta'] ?>"
                                           class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <a href="index.php?url=hr/peserta_delete&id=<?= $p['id_peserta'] ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Yakin ingin menghapus peserta ini?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada peserta
                                </td>
                            </tr>
                        <?php endif; ?>

                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>