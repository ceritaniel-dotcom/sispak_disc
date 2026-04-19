<?php
// Ambil nama user dari session, default "Peserta" jika tidak ada
$namaUser = $_SESSION['user']['nama'] ?? 'Peserta';
?>

<style>
/* ================= UI STYLE ================= */
.page-header {
    background: linear-gradient(135deg,#0d6efd,#1e3c72);
    color: white;
    padding: 30px;
    border-radius: 16px;
}

.schedule-card {
    border: none;
    border-radius: 14px;
    transition: 0.3s ease;
}

.schedule-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

.table-modern thead {
    background: #1e293b;
    color: white;
}

.badge-soft-success {
    background: rgba(25,135,84,0.15);
    color: #198754;
    padding: 6px 12px;
    border-radius: 50px;
    font-weight: 500;
}

.badge-soft-warning {
    background: rgba(255,193,7,0.2);
    color: #856404;
    padding: 6px 12px;
    border-radius: 50px;
    font-weight: 500;
}
</style>

<!-- ================= HEADER ================= -->
<div class="page-header mb-4 shadow-sm">
    <h4 class="fw-bold mb-1">Jadwal Ujian Saya</h4>
    <p class="mb-0 opacity-75">
        Kelola dan pantau jadwal asesmen DISC Anda secara profesional.
    </p>
</div>

<?php
// ================= CEK DATA KOSONG =================
$isKosong = false;

if (is_array($jadwal)) {
    $isKosong = count($jadwal) === 0;
} else {
    $isKosong = ($jadwal->num_rows == 0);
}
?>

<?php if ($isKosong): ?>

    <!-- ================= DATA KOSONG ================= -->
    <div class="card schedule-card shadow-sm">
        <div class="card-body text-center p-5">
            <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
            <h5 class="mt-3 fw-semibold">Belum Ada Jadwal Ujian</h5>
            <p class="text-muted">
                Silakan hubungi HR untuk mendapatkan jadwal asesmen DISC.
            </p>
        </div>
    </div>

<?php else: ?>

    <!-- ================= DATA ADA ================= -->
    <div class="card schedule-card shadow-sm">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 table-modern">

                    <!-- HEADER TABLE -->
                    <thead>
                        <tr>
                            <th class="ps-4">Nama Jadwal</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Lokasi</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
                        // ================= LOOP DATA =================
                        if (!is_array($jadwal)):
                            while ($row = $jadwal->fetch_assoc()):
                        ?>

                            <tr>
                                <!-- Nama Jadwal -->
                                <td class="ps-4 fw-semibold">
                                    <?= htmlspecialchars($row['nama_jadwal']); ?>
                                </td>

                                <!-- Tanggal -->
                                <td>
                                    <?= htmlspecialchars($row['tanggal']); ?>
                                </td>

                                <!-- Waktu -->
                                <td>
                                    <?= htmlspecialchars($row['jam_mulai']); ?>
                                    -
                                    <?= htmlspecialchars($row['jam_selesai']); ?>
                                </td>

                                <!-- Lokasi -->
                                <td>
                                    <?= htmlspecialchars($row['lokasi']); ?>
                                </td>

                                <!-- Status -->
                                <td class="text-center">
                                    <?php if ($row['status_peserta'] == 'sudah_ujian'): ?>
                                        <span class="badge-soft-success">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Sudah Ujian
                                        </span>
                                    <?php else: ?>
                                        <span class="badge-soft-warning">
                                            <i class="bi bi-clock me-1"></i>
                                            Belum Ujian
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>

                        <?php
                            endwhile;
                        endif;
                        ?>

                    </tbody>

                </table>
            </div>

        </div>
    </div>

<?php endif; ?>