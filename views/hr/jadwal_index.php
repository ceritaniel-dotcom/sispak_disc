<?php require "views/layout/header.php"; ?>

<div class="container-fluid px-4 mt-4">

    <!-- ================= TITLE ================= -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Data Jadwal Ujian</h3>

        <a href="index.php?url=hr/jadwal_create" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle"></i> Tambah Jadwal
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">

                    <!-- ===== HEADER ===== -->
                    <thead class="header-colored text-white">
                        <tr>
                            <th>Nama Jadwal</th>
                            <th width="150">Tanggal</th>
                            <th width="170">Jam</th>
                            <th>Lokasi</th>
                            <th width="120">Status</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if(!empty($jadwal)): ?>
                            <?php foreach($jadwal as $j): ?>
                                <tr>
                                    <td><?= $j['nama_jadwal'] ?></td>
                                    <td><?= $j['tanggal'] ?></td>
                                    <td><?= $j['jam_mulai'] ?> - <?= $j['jam_selesai'] ?></td>
                                    <td><?= $j['lokasi'] ?></td>

                                    <!-- STATUS BADGE -->
                              <td>
                                    <?php

                                        $now = time();

                                        $mulai   = strtotime($j['tanggal'].' '.$j['jam_mulai']);
                                        $selesai = strtotime($j['tanggal'].' '.$j['jam_selesai']);

                                        if ($now < $mulai) {
                                            $status = "Belum Ujian";
                                            $statusClass = "bg-secondary";
                                        }
                                        elseif ($now >= $mulai && $now <= $selesai) {
                                            $status = "Sedang Ujian";
                                            $statusClass = "bg-primary";
                                        }
                                        else {
                                            $status = "Selesai";
                                            $statusClass = "bg-success";
                                        }

                                        ?>
                                        <span class="badge <?= $statusClass ?> rounded-pill">
                                            <?= $status ?>
                                        </span>

                                    </td>

                                    <!-- AKSI -->
                                    <td class="text-center">
                                        <a href="index.php?url=hr/jadwal_edit&id=<?= $j['id_jadwal'] ?>" 
                                           class="btn btn-sm btn-warning me-1 shadow-sm">
                                           <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <a href="index.php?url=hr/jadwal_delete&id=<?= $j['id_jadwal'] ?>" 
                                           class="btn btn-sm btn-danger shadow-sm"
                                           onclick="return confirm('Yakin hapus jadwal ini?')">
                                           <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>
                            <!-- TETAP 6 KOLOM -->
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Belum ada jadwal ujian
                                </td>
                            </tr>
                        <?php endif; ?>

                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>


<!-- ===== STYLE ===== -->
<style>
.header-colored {
    background: linear-gradient(to right, #0b6bca, #094a8f);
}

.table-hover tbody tr:hover {
    background-color: #f3f8ff;
}
</style>