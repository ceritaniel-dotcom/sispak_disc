<?php
$namaUser = $_SESSION['user']['nama'] ?? 'Peserta';
$error    = $_SESSION['error'] ?? null;
if ($error) unset($_SESSION['error']);
?>

<!-- ================= HERO SECTION ================= -->
<section class="hero-wrapper">

    <video autoplay muted loop class="hero-video">
        <source src="public/assets/video/edukasi.mp4" type="video/mp4">
    </video>

    <div class="hero-overlay"></div>

    <div class="hero-content">
        <div class="hero-text">
            <h1 class="hero-title">
                Insight Psikologi Korporat Berbasis DISC
            </h1>
            <p class="hero-subtitle">
                Bangun keputusan SDM yang presisi melalui pemahaman perilaku, 
                gaya komunikasi, dan karakter kerja berbasis pendekatan ilmiah.
            </p>
        </div>
    </div>

</section>

<div class="container-fluid px-5 mt-5">

<?php if ($error): ?>
<div class="alert alert-danger rounded-4 shadow-sm">
    <?= htmlspecialchars($error); ?>
</div>
<?php endif; ?>

<!-- ================= SECTION TITLE ================= -->
<div class="section-header mb-4">
    <h4 class="fw-bold">Knowledge & Strategic Insight</h4>
    <small class="text-muted">
        Referensi ilmiah dan pengembangan karier berbasis pendekatan DISC
    </small>
</div>

<div class="row g-4">

    <!-- ARTIKEL CARD 1 -->
    <div class="col-md-4">
        <div class="card insight-card h-100">
            <div class="badge-insight">Fundamental</div>
                <div class="image-wrapper">
                    <img src="/sispak_disc/public/images/disc.jpg" alt="Gambar DISC">
                </div>
                    <div class="card-body p-4">

                <h6 class="fw-bold mb-2">Apa Itu Tes DISC?</h6>
                <p class="text-muted small mb-3">
                    Pemahaman menyeluruh tentang konsep, dimensi perilaku,
                    serta manfaat asesmen DISC dalam organisasi modern.
                </p>

                <a href="https://akupintar.id/info-pintar/-/blogs/pengertian-disc-tes-kepribadian-guna-pahami-karakter-diri"
                   target="_blank"
                   class="btn btn-dark btn-sm rounded-pill px-3">
                    Baca Artikel
                </a>

            </div>
        </div>
    </div>

    <!-- ARTIKEL CARD 2 -->
    <div class="col-md-4">
        <div class="card insight-card h-100">
            <div class="badge-insight">History</div>
            <div class="image-wrapper">
                    <img src="/sispak_disc/public/images/history.jpg" alt="Gambar DISC">
                </div>
            <div class="card-body p-4">

                <h6 class="fw-bold mb-2">Sejarah Perkembangan DISC</h6>
                <p class="text-muted small mb-3">
                    Timeline perkembangan teori DISC dari pendekatan psikologi klasik
                    hingga implementasi korporat modern.
                </p>

                <a href="https://internalchange.com/timeline-of-disc/"
                   target="_blank"
                   class="btn btn-dark btn-sm rounded-pill px-3">
                    Baca Artikel
                </a>

            </div>
        </div>
    </div>

    <!-- ARTIKEL CARD 3 -->
    <div class="col-md-4">
        <div class="card insight-card h-100">
            <div class="badge-insight">Interpretasi</div>
            <div class="image-wrapper">
                    <img src="/sispak_disc/public/images/disc_reading.jpg" alt="Gambar DISC">
                </div>
            <div class="card-body p-4">

                <h6 class="fw-bold mb-2">Cara Membaca Hasil DISC</h6>
                <p class="text-muted small mb-3">
                    Panduan memahami grafik, skor, dan kecenderungan perilaku
                    agar interpretasi lebih akurat dan profesional.
                </p>

                <a href="https://asesme.com/articles/cara-membaca-hasil-disc#cara-membaca-hasil-disc"
                   target="_blank"
                   class="btn btn-dark btn-sm rounded-pill px-3">
                    Baca Artikel
                </a>

            </div>
        </div>
    </div>

    <!-- ARTIKEL CARD 4 -->
    <div class="col-md-4">
        <div class="card insight-card h-100">
            <div class="badge-insight">Career Mapping</div>
            <div class="image-wrapper">
                    <img src="/sispak_disc/public/images/career.jpg" alt="Gambar DISC">
                </div>
            <div class="card-body p-4">

                <h6 class="fw-bold mb-2">
                    Karier Berdasarkan Tipe DISC
                </h6>
                <p class="text-muted small mb-3">
                    Kesesuaian tipe kepribadian dengan jalur karier
                    untuk meningkatkan performa dan kepuasan kerja.
                </p>

                <a href="https://www.liputan6.com/citizen6/read/6055734/pilihan-karier-terbaik-berdasarkan-tipe-kepribadian-disc-anda-cocok-kerja-sebagai-apa"
                   target="_blank"
                   class="btn btn-dark btn-sm rounded-pill px-3">
                    Baca Artikel
                </a>

            </div>
        </div>
    </div>

    <!-- ARTIKEL CARD 5 -->
    <div class="col-md-4">
        <div class="card insight-card h-100">
            <div class="badge-insight">Research</div>
            <div class="image-wrapper">
                    <img src="/sispak_disc/public/images/sukses.jpg" alt="Gambar DISC">
                </div>
            <div class="card-body p-4">

                <h6 class="fw-bold mb-2">
                    Studi Kasus Peminatan Siswa
                </h6>
                <p class="text-muted small mb-3">
                    Integrasi tes IST dan DISC dalam menentukan peminatan siswa
                    sebagai pendekatan berbasis data dan psikometri.
                </p>

                <a href="https://www.jurnal.umsb.ac.id/index.php/menarailmu/article/view/4125/pdf"
                   target="_blank"
                   class="btn btn-dark btn-sm rounded-pill px-3">
                    Baca Artikel
                </a>

            </div>
        </div>
    </div>

        <!-- ARTIKEL CARD 6 -->
    <div class="col-md-4">
        <div class="card insight-card h-100">
            <div class="badge-insight">Articles</div>
            <div class="image-wrapper">
                    <img src="/sispak_disc/public/images/sosial.jpg" alt="Gambar DISC">
                </div>
            <div class="card-body p-4">

                <h6 class="fw-bold mb-2">
                    Karakter Manusia Secara DISC
                </h6>
                <p class="text-muted small mb-3">
                    Artikel dari BINUS yang mengulas seputar DISC
                </p>

                <a href="https://bbs.binus.ac.id/bbslab/2019/12/karakter-manusia-secara-disc/"
                   target="_blank"
                   class="btn btn-dark btn-sm rounded-pill px-3">
                    Baca Artikel
                </a>

            </div>
        </div>
    </div>

</div>
</div>

<!-- ================= STYLE ================= -->
<style>

body{
    background:#f1f5f9;
    font-family: 'Inter', sans-serif;
}

/* HERO */
.hero-wrapper {
    position: relative;
    height: 420px;
    overflow: hidden;
    border-radius: 0 0 40px 40px;
}

.hero-video {
    position: absolute;
    width: 100%;
    height: 130%;
    object-fit: cover;
    filter: brightness(0.45);
}

.hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to right,
        rgba(16,185,129,0.25),
        rgba(15,23,42,0.95)
    );
}

.hero-content {
    position: relative;
    z-index: 2;
    height: 100%;
    display: flex;
    align-items: center;
    padding-left: 80px;
    color: white;
}

.hero-title{
    font-size: 3rem;
    font-weight: 700;
    letter-spacing: -1px;
}

.hero-subtitle{
    font-size: 1.1rem;
    opacity: .85;
    max-width: 550px;
}

/* SECTION HEADER */
.section-header h4{
    color:#0f172a;
}

.section-header small{
    font-size:.9rem;
}

/* BUTTON */
.btn-emerald{
    background:#10b981;
    color:white;
    border:none;
    transition:.3s;
}

.btn-emerald:hover{
    background:#059669;
    color:white;
}

/* CARD */
.insight-card{
    position:relative;
    border:none;
    border-radius:24px;
    background:white;
    box-shadow:0 20px 40px rgba(15,23,42,0.05);
    transition:.35s ease;
    overflow:hidden;
}

.insight-card:hover{
    transform:translateY(-8px);
    box-shadow:0 35px 60px rgba(15,23,42,0.1);
}

.insight-card img{
    margin-top:25px;
    opacity:.9;
}

.badge-insight{
    position:absolute;
    top:15px;
    right:15px;
    background:#10b981;
    color:white;
    padding:5px 12px;
    font-size:.7rem;
    border-radius:20px;
}

.btn-dark{
    background:#0f172a;
    border:none;
}

.btn-dark:hover{
    background:#1e293b;
}
.image-wrapper{
    width:100%;
    height:120px;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:20px;
}

.image-wrapper img{
    max-width:100%;
    max-height:100%;
    object-fit:contain;
    transition:.3s ease;
}

.insight-card:hover .image-wrapper img{
    transform:scale(1.05);
}

</style>