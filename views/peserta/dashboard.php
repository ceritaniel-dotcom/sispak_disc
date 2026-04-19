<?php
// =========================
// DATA USER & SESSION
// =========================
$namaUser = $_SESSION['user']['nama'] ?? 'Peserta';
$error    = $_SESSION['error'] ?? null;

// Hapus error setelah ditampilkan (flash message)
if ($error) {
    unset($_SESSION['error']);
}

// Ambil jabatan peserta
$jabatan = $peserta['jabatan_sekarang'] ?? '-';
?>


<!-- ================= ALERT BELUM TERDAFTAR ================= -->
<?php if (!empty($belumTerdaftar)) : ?>
<div id="alert-belum-terdaftar" class="alert alert-warning text-center rounded-4 shadow-sm mt-4">
    <i class="bi bi-exclamation-circle-fill me-2"></i>
    Anda belum terdaftar sebagai peserta. Silakan hubungi HR untuk mengikuti asesmen.
</div>
<?php endif; ?>


<!-- ================= HERO SECTION ================= -->
<section class="hero-wrapper">

    <!-- Background Video -->
    <video autoplay muted loop class="hero-video">
        <source src="public/assets/video/karir.mp4" type="video/mp4">
    </video>

    <!-- Overlay Gradient -->
    <div class="hero-overlay"></div>

    <!-- Content -->
    <div class="hero-content">
        <div>
            <h1 class="fw-bold mb-100">Beranda Peserta Ujian</h1>
            <h5 class="fw-bold mb-2"><?= htmlspecialchars($namaUser); ?></h5>

            <div class="opacity-75">
                Posisi Sekarang: <?= htmlspecialchars($jabatan); ?>
            </div>

            <small class="opacity-75">
                Asesmen DISC membantu peserta memahami profil perilaku alami dan
                adaptif dalam lingkungan kerja. Melalui sistem pakar berbasis Forward Chaining,
                setiap respons dianalisis secara sistematis untuk menghasilkan rekomendasi profil
                yang akurat dan mendukung pengembangan diri secara profesional.
            </small>
        </div>
    </div>

</section>


<div class="container-fluid px-4 mt-5">

    <!-- ================= ALERT ERROR ================= -->
    <?php if ($error): ?>
    <div class="alert alert-danger rounded-4 shadow-sm">
        <?= htmlspecialchars($error); ?>
    </div>
    <?php endif; ?>


    <div class="row g-4">

        <!-- ================= STATUS CARD ================= -->
        <div class="col-md-6">
            <div class="card dashboard-card h-100">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Status Asesmen</h5>
                        <i class="bi bi-clipboard-check fs-4 opacity-75"></i>
                    </div>

                    <?php if ($sudahUjian): ?>

                        <!-- Jika sudah ujian -->
                        <div class="status-badge success mb-3">
                            Asesmen Selesai
                        </div>

                        <a href="index.php?url=peserta/hasil"
                           class="btn btn-light rounded-pill px-4">
                            Lihat Hasil
                        </a>

                    <?php else: ?>

                        <!-- Jika belum ujian -->
                        <div class="status-badge warning mb-3">
                            Belum Mengikuti Asesmen
                        </div>

                        <?php if (!empty($jadwalAktif)): ?>
                            <!-- Jika ada jadwal -->
                            <a href="index.php?url=peserta/mulai_ujian"
                               class="btn btn-dark rounded-pill px-4">
                                <i class="bi bi-play-circle me-1"></i>
                                Mulai Sekarang
                            </a>
                        <?php else: ?>
                            <!-- Jika belum ada jadwal -->
                            <button class="btn btn-secondary rounded-pill px-4" disabled>
                                Menunggu Jadwal
                            </button>
                        <?php endif; ?>

                    <?php endif; ?>

                </div>
            </div>
        </div>


        <!-- ================= JADWAL CARD ================= -->
        <div class="col-md-6">
            <div class="card dashboard-card h-100">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Jadwal Aktif</h5>
                        <i class="bi bi-calendar-event fs-4 opacity-75"></i>
                    </div>

                    <?php if (!empty($jadwalAktif)): ?>

                        <!-- Jika ada jadwal aktif -->
                        <div class="jadwal-box">
                            <div class="small opacity-75">
                                <?= htmlspecialchars($jadwalAktif['tanggal']); ?>
                            </div>

                            <div class="fw-semibold mb-2">
                                <?= htmlspecialchars($jadwalAktif['nama_jadwal']); ?>
                            </div>

                            <div class="small opacity-75">
                                <?= htmlspecialchars($jadwalAktif['jam_mulai']); ?>
                                -
                                <?= htmlspecialchars($jadwalAktif['jam_selesai']); ?>
                            </div>
                        </div>

                    <?php else: ?>

                        <!-- Jika tidak ada jadwal -->
                        <div class="opacity-75">
                            Tidak ada jadwal aktif saat ini.
                        </div>

                    <?php endif; ?>

                </div>
            </div>
        </div>

    </div>

</div>


<!-- ================= STYLE ================= -->
<style>

/* Background */
body {
    background: #f4f6f9;
}

/* HERO */
.hero-wrapper {
    position: relative;
    height: 400px;
    overflow: hidden;
    border-radius: 0 0 30px 30px;
}

.hero-video {
    position: absolute;
    width: 100%;
    height: 140%;
    object-fit: cover;
    filter: brightness(0.4);
}

.hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to right,
        rgba(13, 109, 253, 0.33),
        rgba(15,23,42,0.9)
    );
}

.hero-content {
    position: relative;
    z-index: 2;
    height: 100%;
    display: flex;
    align-items: center;
    padding-left: 40px;
    color: white;
}

/* CARD */
.dashboard-card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.06);
    transition: .3s;
}

.dashboard-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 45px rgba(0,0,0,0.08);
}

/* STATUS BADGE */
.status-badge {
    display: inline-block;
    padding: 8px 18px;
    border-radius: 50px;
    font-size: 13px;
    font-weight: 500;
}

.status-badge.success {
    background: #d1e7dd;
    color: #0f5132;
}

.status-badge.warning {
    background: #fff3cd;
    color: #664d03;
}

/* JADWAL */
.jadwal-box {
    background: #f8fafc;
    padding: 18px;
    border-radius: 15px;
}

</style>


<!-- ================= SCRIPT AUTO HIDE ALERT ================= -->
<script>
// Script ini digunakan untuk:
// Menghilangkan alert "belum terdaftar" setelah 5 detik
document.addEventListener("DOMContentLoaded", function () {

    const alertBox = document.getElementById("alert-belum-terdaftar");

    // Jika alert ada di halaman
    if (alertBox) {

        // Tunggu 5 detik
        setTimeout(() => {

            // Tambahkan efek fade out
            alertBox.style.transition = "opacity 0.4s ease";
            alertBox.style.opacity = "0";

            // Hapus elemen setelah animasi selesai
            setTimeout(() => {
                alertBox.remove();
            }, 500);

        }, 5000);
    }
});
</script>