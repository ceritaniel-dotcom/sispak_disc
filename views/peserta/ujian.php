<?php
$current   = (int) $current;
$totalSoal = (int) $totalSoal;
$progress  = ($totalSoal > 0) ? ($current / $totalSoal) * 100 : 0;
?>

<style>
/* ===== GLOBAL ===== */
body {
    background: #f4f7fb;
    font-family: "Inter", "Segoe UI", sans-serif;
}

/* ===== CONTAINER ===== */
.exam-container {
    max-width: 1100px;
    margin: auto;
}

/* ===== HEADER ===== */
.exam-header-box {
    background: #0d6efd;
    color: #fff;
    padding: 20px 24px;
    border-radius: 14px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
}

.exam-header-box h4 {
    font-weight: 600;
    letter-spacing: .3px;
}

/* ===== TIMER ===== */
.timer-box {
    background: rgba(255,255,255,.15);
    padding: 6px 16px;
    border-radius: 40px;
    font-weight: 600;
    font-size: 0.95rem;
}

/* ===== INFO BOX ===== */
.alert-info {
    background: #eef4ff;
    border: none;
    color: #1e3a8a;
    border-radius: 14px;
}

/* ===== PROGRESS ===== */
.progress {
    height: 18px;
    border-radius: 20px;
    background: #e5e7eb;
}

.progress-bar {
    font-weight: 600;
    transition: width .4s ease;
}

/* ===== SOAL CARD ===== */
.exam-card {
    border-radius: 18px;
    border: none;
    background: #ffffff;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
}

/* ===== TABLE ===== */
.table th {
    font-weight: 500;
    color: #374151;
}

.table td {
    vertical-align: middle;
}

/* ===== RADIO BUTTON ===== */
input[type="radio"] {
    transform: scale(1.2);
    cursor: pointer;
}

/* ===== NAV BUTTON ===== */
#prevBtn, #nextBtn {
    min-width: 140px;
}

/* ===== FINISH BUTTON ===== */
button[type="submit"] {
    border-radius: 14px;
    font-weight: 600;
    letter-spacing: .5px;
}
</style>

<div class="container-fluid px-4 pb-4">

    <!-- HEADER -->
    <div class="exam-header-box mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-1">Ujian DISC</h4>
            <small>Jawab dengan jujur dan objektif</small>
        </div>
        <div class="timer-box" id="timer">
            <i class="bi bi-alarm-fill"></i>00:00
        </div>
    </div>

    <!-- PETUNJUK -->
    <div class="alert alert-info shadow-sm">
        <strong>Petunjuk:</strong>
        <ul class="mb-0">
            <li>Pilih 1 pernyataan paling menggambarkan Anda (P).</li>
            <li>Pilih 1 pernyataan paling tidak menggambarkan Anda (K).</li>
            <li>P dan K tidak boleh dipilih sebagai satu pernyataan yang sama.</li>
            <li>Pilihlah pernyataan dengan bijak, sebab hal tersebut berdampak pada perjalanan karier Anda ke depan.</li>
        </ul>
    </div>

    <form method="POST"
          action="index.php?url=peserta/selesaiUjian"
          id="formUjian">

        <!-- COUNTER -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="badge bg-primary px-3 py-2 fs-6">
                Soal <span id="soalAktif"><?= $current ?></span> / <?= $totalSoal ?>
            </span>
            <small class="text-muted">
                Progress: <span id="progressPersen"><?= round($progress) ?></span>%
            </small>
        </div>

        <!-- PROGRESS -->
        <div class="progress mb-4">
            <div class="progress-bar bg-success"
                 role="progressbar"
                 style="width: <?= $progress ?>%">
                <?= round($progress) ?>%
            </div>
        </div>

        <?php $index = 1; ?>
        <?php foreach ($soal as $nomor => $list): ?>

            <div class="card exam-card mb-4 soal-item"
                 data-index="<?= $index ?>"
                 style="display:none;">

                <div class="card-body">
                    <h5 class="mb-3">Soal <?= $nomor ?></h5>

                    <table class="table table-bordered align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th width="70">P</th>
                                <th width="70">K</th>
                                <th>Pernyataan</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($list as $item): ?>
                            <tr>
                                <td class="text-center">
                                    <input type="radio"
                                           name="most[<?= $nomor ?>]"
                                           value="<?= htmlspecialchars($item['tipe']) ?>"
                                           class="most"
                                           data-nomor="<?= $nomor ?>"
                                           data-tipe="<?= htmlspecialchars($item['tipe']) ?>">
                                </td>

                                <td class="text-center">
                                    <input type="radio"
                                           name="least[<?= $nomor ?>]"
                                           value="<?= htmlspecialchars($item['tipe']) ?>"
                                           class="least"
                                           data-nomor="<?= $nomor ?>"
                                           data-tipe="<?= htmlspecialchars($item['tipe']) ?>">
                                </td>

                                <td><?= htmlspecialchars($item['pernyataan']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php $index++; ?>
        <?php endforeach; ?>

        <!-- NAVIGATION -->
        <div class="d-flex justify-content-between mb-4">
            <button type="button" class="btn btn-outline-secondary" id="prevBtn">
                Sebelumnya
            </button>
            <button type="button" class="btn btn-primary" id="nextBtn">
                Berikutnya
            </button>
        </div>

        <button type="submit" class="btn btn-success btn-lg w-100">
            Selesai Ujian
        </button>

    </form>
</div>


<script>
document.addEventListener("DOMContentLoaded", function(){

    let current = <?= $current ?>;
    const total = <?= $totalSoal ?>;

    const soalItems = document.querySelectorAll(".soal-item");
    const prevBtn   = document.getElementById("prevBtn");
    const nextBtn   = document.getElementById("nextBtn");
    const form      = document.getElementById("formUjian");

    const soalAktifText = document.getElementById("soalAktif");
    const progressText  = document.getElementById("progressPersen");
    const progressBar   = document.querySelector(".progress-bar");

    function updateButtons(){
        prevBtn.disabled = (current <= 1);
        nextBtn.disabled = (current >= total);
    }

    function showSoal(index){
        soalItems.forEach(item => item.style.display = "none");

        const aktif = document.querySelector(
            `.soal-item[data-index='${index}']`
        );

        if (aktif) aktif.style.display = "block";

        soalAktifText.innerText = index;

        const persen = Math.round((index / total) * 100);
        progressText.innerText = persen;
        progressBar.style.width = persen + "%";
        progressBar.innerText  = persen + "%";

        updateButtons();
    }

    showSoal(current);

    nextBtn.addEventListener("click", function(){
        if (current < total){
            current++;
            showSoal(current);
        }
    });

    prevBtn.addEventListener("click", function(){
        if (current > 1){
            current--;
            showSoal(current);
        }
    });

    // P & K tidak boleh sama
    document.querySelectorAll(".most").forEach(el => {
        el.addEventListener("change", function(){
            const nomor = this.dataset.nomor;
            const tipe  = this.dataset.tipe;

            document.querySelectorAll(`.least[data-nomor='${nomor}']`)
                .forEach(l => {
                    if (l.dataset.tipe === tipe) l.checked = false;
                });
        });
    });

    document.querySelectorAll(".least").forEach(el => {
        el.addEventListener("change", function(){
            const nomor = this.dataset.nomor;
            const tipe  = this.dataset.tipe;

            document.querySelectorAll(`.most[data-nomor='${nomor}']`)
                .forEach(m => {
                    if (m.dataset.tipe === tipe) m.checked = false;
                });
        });
    });

    // Validasi submit
    form.addEventListener("submit", function(e){
        for (let i = 1; i <= total; i++) {
            const most  = document.querySelector(`input[name="most[${i}]"]:checked`);
            const least = document.querySelector(`input[name="least[${i}]"]:checked`);

            if (!most || !least) {
                alert("Semua soal harus diisi P dan K!");
                showSoal(i);
                e.preventDefault();
                return false;
            }
        }
    });

    // TIMER
    const endTime = <?= $endTime ?> * 1000;
    const timerDisplay = document.getElementById("timer");
    const countdown = setInterval(function(){
        const now = new Date().getTime();
        const distance = endTime - now;

        if (distance <= 0){
            clearInterval(countdown);
            alert("Waktu habis! Ujian otomatis disubmit.");
            form.submit();
            return;
        }

        const minutes = Math.floor(distance / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        timerDisplay.innerHTML =
            '<i class="bi bi-clock-fill me-1"></i>' +
            String(minutes).padStart(2,'0') +
            ':' +
            String(seconds).padStart(2,'0');

    }, 1000);

});
</script>