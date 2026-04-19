<div class="container-fluid px-4 mt-6">

    <!-- ===================== TITLE & ACTION BUTTON ===================== -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Kelola Soal DISC</h2>

        <div>
            <a href="index.php?url=hr/soal_create" 
               class="btn btn-primary shadow-sm me-2">
                <i class="bi bi-folder-plus"></i> Tambahkan Soal Manual
            </a>
            <a href="index.php?url=hr/soal_import" 
                class="btn btn-success shadow-sm me-2">
                <i class="bi bi-file-earmark-excel"></i> Import Excel
            </a>
            <a href="index.php?url=hr/download_template_soal"
                class="btn btn-info shadow-sm me-2">
                <i class="bi bi-download"></i> Download Template
            </a>

            <form method="post" 
                  action="index.php?url=hr/soal_delete_all" 
                  class="d-inline">
                <button type="submit"
                        class="btn btn-danger shadow-sm"
                        onclick="return confirm('Anda akan menghapus semua soal DISC. Apakah Anda ingin melanjutkan?');">
                    <i class="bi bi-trash3"></i> Hapus Semua
                </button>
            </form>
        </div>
    </div>


    <div class="card shadow-sm border-0">
        <div class="card-body p-0">

            <?php if (!empty($soal)): ?>

                <!-- ===================== STICKY SEARCH & HEADER ===================== -->
                <div class="sticky-top bg-white p-3 border-bottom" style="z-index:1020;">

                    <div class="row">
                        <div class="col-md-4">
                            <input type="text" 
                                   id="searchInput" 
                                   class="form-control shadow-sm"
                                   placeholder="Cari pernyataan...">
                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="header-colored text-white">
                                <tr>
                                    <th class="text-center" width="80">Nomor</th>
                                    <th class="text-center" width="80">Sub</th>
                                    <th>Pernyataan</th>
                                    <th class="text-center" width="120">Tipe DISC</th>
                                    <th class="text-center" width="120">Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
                <!-- ===================== END STICKY ===================== -->


                <!-- ===================== TABLE BODY ===================== -->
                <div class="table-responsive table-body-scroll">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <tbody>

<?php

$currentNomor = null;

/* hitung jumlah soal per nomor */
$nomorCounts = [];
foreach ($soal as $item) {
    $nomor = $item['nomor'];
    $nomorCounts[$nomor] = ($nomorCounts[$nomor] ?? 0) + 1;
}

/* label sub */
$subLabels = ['a)', 'b)', 'c)', 'd)'];
$subIndex = 0;

foreach ($soal as $s):

?>

<tr class="<?= ($currentNomor !== $s['nomor']) ? 'nomor-separator' : '' ?>">

    <!-- NOMOR -->
    <?php if ($currentNomor !== $s['nomor']): ?>

        <td class="text-center align-middle fw-bold"
            rowspan="<?= $nomorCounts[$s['nomor']] ?>" width="100">
            <?= $s['nomor'] ?>
        </td>

        <?php
        $currentNomor = $s['nomor'];
        $subIndex = 0;
        ?>

    <?php endif; ?>


    <!-- SUB -->
    <td class="text-center fw-semibold" width="80">
        <?= $subLabels[$subIndex] ?>
    </td>


    <!-- PERNYATAAN -->
    <td>
        <?= htmlspecialchars($s['pernyataan']) ?>
    </td>


    <!-- TIPE DISC -->
    <td class="text-center" width="120">

        <?php
        $badgeClass = '';

        switch ($s['tipe']) {
            case 'D': $badgeClass = 'bg-info'; break;
            case 'I': $badgeClass = 'bg-warning text-dark'; break;
            case 'S': $badgeClass = 'bg-success'; break;
            case 'C': $badgeClass = 'bg-primary'; break;
            default:  $badgeClass = 'bg-secondary';
        }
        ?>

        <span class="badge <?= $badgeClass ?> rounded-pill px-3 py-2">
            <?= $s['tipe'] ?>
        </span>

    </td>


    <!-- AKSI -->
    <td class="text-center" width="120">

        <a href="index.php?url=hr/soal_edit&id=<?= $s['id_soal'] ?>"
           class="btn btn-warning btn-sm me-1 shadow-sm">
            <i class="bi bi-pencil-square"></i>
        </a>

        <a href="index.php?url=hr/soal_delete&id=<?= $s['id_soal'] ?>"
           class="btn btn-danger btn-sm shadow-sm"
           onclick="return confirm('Hapus soal ini?')">
            <i class="bi bi-trash"></i>
        </a>

    </td>

</tr>

<?php
$subIndex++;
endforeach;
?>

                        </tbody>
                    </table>
                </div>
                <!-- ===================== END TABLE BODY ===================== -->

            <?php else: ?>

                <div class="alert alert-info text-center m-3">
                    Belum ada soal DISC.
                </div>

            <?php endif; ?>

        </div>
    </div>

</div>


<!-- ===================== CSS ===================== -->
<style>

.header-colored th{
    background: linear-gradient(to right, #0b6bca, #094a8f);
    color:white !important;
    border-color:#094a8f !important;
}
.table-body-scroll {
    max-height: 65vh;
    overflow-y: auto;
}

.table-hover tbody tr:hover {
    background-color: #f3f8ff;
}

.table-body-scroll table {
    margin-top: -1px;
}

.nomor-separator td{
    border-top:5px solid #0976e3 !important;
    padding-top:20px;
}
</style>


<!-- ===================== SEARCH ===================== -->
<script>
document.getElementById("searchInput").addEventListener("keyup", function () {

    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll(".table-body-scroll tbody tr");

    let visibleNomors = new Set();

    rows.forEach(function(row) {

        let text = row.innerText.toLowerCase();

        if (text.includes(filter)) {

            let nomorCell = row.querySelector("td[rowspan]");

            if (nomorCell) {
                visibleNomors.add(nomorCell.innerText.trim());
            } else {

                let prevRow = row.previousElementSibling;

                while (prevRow && !prevRow.querySelector("td[rowspan]")) {
                    prevRow = prevRow.previousElementSibling;
                }

                if (prevRow) {
                    let nomor = prevRow.querySelector("td[rowspan]").innerText.trim();
                    visibleNomors.add(nomor);
                }

            }
        }

    });


    rows.forEach(function(row) {

        let nomorCell = row.querySelector("td[rowspan]");
        let nomor;

        if (nomorCell) {
            nomor = nomorCell.innerText.trim();
            row.dataset.group = nomor;
        } else {

            let prevRow = row.previousElementSibling;

            while (prevRow && !prevRow.querySelector("td[rowspan]")) {
                prevRow = prevRow.previousElementSibling;
            }

            if (prevRow) {
                nomor = prevRow.querySelector("td[rowspan]").innerText.trim();
                row.dataset.group = nomor;
            }

        }

        if (!filter || visibleNomors.has(row.dataset.group)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }

    });

});
</script>