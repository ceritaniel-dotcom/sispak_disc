<div class="container-fluid">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold mb-0">Riwayat Aktivitas Login</h3>
        <small class="text-muted">Monitoring aktivitas pengguna sistem</small>
    </div>

    <!-- CARD -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">

            <div class="table-responsive table-scroll">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-dark sticky-top-header">
                        <tr>
                            <th>Nama</th>
                            <th width="220">Waktu Login</th>
                            <th width="150">IP Address</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if ($logs && $logs->num_rows > 0): ?>
                            <?php while($l = $logs->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($l['nama']) ?></td>
                                    <td><?= htmlspecialchars($l['waktu_login']) ?></td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            <?= htmlspecialchars($l['ip_address']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">
                                    <i class="bi bi-clock-history fs-4"></i><br>
                                    Belum ada aktivitas login
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

<style>
/* Scroll area */
.table-scroll {
    max-height: 65vh;
    overflow-y: auto;
}

/* Sticky header */
.sticky-top-header th {
    position: sticky;
    top: 0;
    z-index: 2;
}
</style>