<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Kelola Rule Pakar</h2>

        <a href="index.php?url=hr/rule_create" class="btn btn-primary">
            <i class="bi bi-file-earmark-plus"></i>
            Tambah Rule
        </a>
    </div>

    <!-- Style warna grouping -->
    <style>
        .group-1 { background-color: #f8f9fa; }
        .group-2 { background-color: #e3f2fd; }
        .group-3 { background-color: #e8f5e9; }
        .group-4 { background-color: #fff3e0; }
        .group-5 { background-color: #fce4ec; }
    </style>

    <table class="table table-bordered table-hover align-middle text-center">
        <thead class="table-primary">
            <tr>
                <th>Kode</th>
                <th>Posisi Pekerjaan</th>
                <th>D</th>
                <th>I</th>
                <th>S</th>
                <th>C</th>
                <th width="100">Aksi</th>
            </tr>
        </thead>

        <tbody>

        <?php if(!empty($rules)): ?>
            <?php 
                $no = 0;
                foreach($rules as $r): 
                    $no++;
                    $colorClass = 'group-' . (($no % 5) + 1);
            ?>

                <tr class="<?= $colorClass ?>">
                    <td><?= htmlspecialchars($r['kode_posisi']) ?></td>
                    <td class="text-start"><?= htmlspecialchars($r['nama_posisi']) ?></td>
                    <td><?= htmlspecialchars($r['bobot_d']) ?></td>
                    <td><?= htmlspecialchars($r['bobot_i']) ?></td>
                    <td><?= htmlspecialchars($r['bobot_s']) ?></td>
                    <td><?= htmlspecialchars($r['bobot_c']) ?></td>
                    <td>
                        <a href="index.php?url=hr/rule_edit&id=<?= $r['id_rule'] ?>" 
                           class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        <a href="index.php?url=hr/rule_delete&id=<?= $r['id_rule'] ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin menghapus rule ini?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>

            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7">Belum ada rule</td>
            </tr>
        <?php endif; ?>

        </tbody>
    </table>

</div>