<?php
// ================= LOGO =================
$logoPath = $_SERVER['DOCUMENT_ROOT'] . '/sispak_disc/public/images/logo.png';
$logoBase64 = '';

if (file_exists($logoPath)) {
    $type = pathinfo($logoPath, PATHINFO_EXTENSION);
    $dataLogo = file_get_contents($logoPath);
    $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($dataLogo);
}
?>

<?php
// ==========================
// KATEGORI LEVEL REKOMENDASI
// ==========================
$nilai = round($data['nilai_akhir'],2);

if ($nilai >= 80) {
    $kategori = "SANGAT DIREKOMENDASIKAN";
} elseif ($nilai >= 65) {
    $kategori = "DIREKOMENDASIKAN";
} elseif ($nilai >= 50) {
    $kategori = "CUKUP DIREKOMENDASIKAN";
} else {
    $kategori = "TIDAK DIREKOMENDASIKAN";
}

// ==========================
// ANALISIS KEKUATAN & RISIKO
// ==========================
$kekuatan = [];
$risiko   = [];

if ($data['skor_d'] >= 70) {
    $kekuatan[] = "Memiliki orientasi kuat terhadap pencapaian target dan pengambilan keputusan strategis.";
} elseif ($data['skor_d'] <= 40) {
    $risiko[] = "Cenderung menghindari pengambilan keputusan cepat dalam situasi tekanan.";
}

if ($data['skor_i'] >= 70) {
    $kekuatan[] = "Memiliki kemampuan komunikasi persuasif dan membangun relasi yang efektif.";
} elseif ($data['skor_i'] <= 40) {
    $risiko[] = "Kurang ekspresif dalam menyampaikan gagasan secara persuasif.";
}

if ($data['skor_s'] >= 70) {
    $kekuatan[] = "Stabil, konsisten, dan mampu menjaga keharmonisan tim kerja.";
} elseif ($data['skor_s'] <= 40) {
    $risiko[] = "Berpotensi kurang sabar dalam proses kerja yang membutuhkan konsistensi tinggi.";
}

if ($data['skor_c'] >= 70) {
    $kekuatan[] = "Memiliki ketelitian tinggi serta kepatuhan terhadap standar dan prosedur.";
} elseif ($data['skor_c'] <= 40) {
    $risiko[] = "Berpotensi kurang detail dalam pekerjaan yang membutuhkan akurasi administratif.";
}

if (empty($kekuatan)) {
    $kekuatan[] = "Profil kepribadian menunjukkan keseimbangan pada seluruh dimensi DISC.";
}

if (empty($risiko)) {
    $risiko[] = "Tidak ditemukan potensi risiko signifikan berdasarkan parameter asesmen.";
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>

body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 12px;
    color: #2c3e50;
    margin: 0;
    padding: 40px;
}

.header-table {
    width: 100%;
}

.title {
    text-align: center;
    font-size: 20px;
    font-weight: bold;
    letter-spacing: 1px;
    margin-top: 25px;
}

.subtitle {
    text-align: center;
    font-size: 13px;
    color: #555;
    margin-bottom: 30px;
}

.section-title {
    font-weight: bold;
    margin-top: 25px;
    margin-bottom: 10px;
    font-size: 13px;
    border-bottom: 2px solid #0f766e;
    padding-bottom: 4px;
}

.info-table {
    width: 100%;
    margin-bottom: 10px;
}

.info-table td {
    padding: 4px;
}

.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

.table th {
    background-color: #0f766e;
    color: #ffffff;
    padding: 7px;
    border: 1px solid #ddd;
}

.table td {
    border: 1px solid #ddd;
    padding: 7px;
    text-align: center;
}

.analysis-box {
    background: #f8fafc;
    padding: 12px;
    border-left: 4px solid #0f766e;
    margin-top: 10px;
}

.signature {
    margin-top: 70px;
    text-align: right;
}

</style>
</head>

<body>

<!-- HEADER -->
<table class="header-table">
    <tr>
        <td width="50%">
            <?php if ($logoBase64): ?>
                <img src="<?= $logoBase64 ?>" width="150">
            <?php endif; ?>
        </td>
        <td width="50%" style="text-align:right;">
            Sleman, <?= date('d F Y') ?>
        </td>
    </tr>
</table>

<div class="title">
    LAPORAN ANALISIS DAN REKOMENDASI PENEMPATAN KARYAWAN
</div>

<div class="subtitle">
    Sistem Pakar Asesmen Psikologi – Metode DISC
</div>

<!-- IDENTITAS -->
<div class="section-title">Identitas Peserta</div>

<table class="info-table">
<tr>
<td width="30%"><strong>Nama</strong></td>
<td>: <?= htmlspecialchars($data['nama']) ?></td>
</tr>
<tr>
<td><strong>Email</strong></td>
<td>: <?= htmlspecialchars($data['email']) ?></td>
</tr>
<tr>
<td><strong>Posisi Saat Ini</strong></td>
<td>: <?= htmlspecialchars($data['jabatan_sekarang'] ?? '-') ?></td>
</tr>
<tr>
<td><strong>Tanggal Asesmen</strong></td>
<td>: <?= htmlspecialchars($data['tanggal_hasil']) ?></td>
</tr>
</table>

<!-- SKOR DISC -->
<div class="section-title">Profil Dimensi Kepribadian DISC</div>

<table class="table">
<tr>
<th>Dominance (D)</th>
<th>Influence (I)</th>
<th>Steadiness (S)</th>
<th>Compliance (C)</th>
</tr>
<tr>
<td><?= $data['skor_d'] ?></td>
<td><?= $data['skor_i'] ?></td>
<td><?= $data['skor_s'] ?></td>
<td><?= $data['skor_c'] ?></td>
</tr>
</table>

<!-- REKOMENDASI -->
<div class="section-title">Rekomendasi Sistem</div>

<table class="info-table">
<tr>
<td width="30%"><strong>Rekomendasi Posisi</strong></td>
<td>: <strong><?= htmlspecialchars($data['rekomendasi_posisi']) ?></strong></td>
</tr>
<tr>
<td><strong>Tingkat Kesesuaian</strong></td>
<td>: <?= $nilai ?>%</td>
</tr>
<tr>
<td><strong>Kategori</strong></td>
<td>: <strong><?= $kategori ?></strong></td>
</tr>
</table>

<!-- ANALISIS -->
<div class="section-title">Analisis Kekuatan dan Area Pengembangan</div>

<table class="table">
<tr>
<th width="50%">Kekuatan Utama</th>
<th width="50%">Area Pengembangan</th>
</tr>
<tr>
<td style="text-align:left;">
<ul>
<?php foreach ($kekuatan as $k): ?>
<li><?= $k ?></li>
<?php endforeach; ?>
</ul>
</td>
<td style="text-align:left;">
<ul>
<?php foreach ($risiko as $r): ?>
<li><?= $r ?></li>
<?php endforeach; ?>
</ul>
</td>
</tr>
</table>

<!-- KESIMPULAN -->
<div class="section-title">Kesimpulan Manajerial</div>

<div class="analysis-box">
Berdasarkan hasil asesmen psikologi berbasis metode DISC dan proses 
inferensi menggunakan metode forward chaining, sistem merekomendasikan 
penempatan karyawan pada posisi 
<strong><?= htmlspecialchars($data['rekomendasi_posisi']) ?></strong> 
dengan tingkat kesesuaian sebesar <strong><?= $nilai ?>%</strong>.

Rekomendasi ini dapat dijadikan sebagai salah satu dasar pertimbangan 
manajemen dalam proses penempatan, promosi, mutasi, maupun 
perencanaan pengembangan karier karyawan secara berkelanjutan.
</div>

<!-- SIGNATURE -->
<div class="signature">
Hormat kami,<br><br><br><br>
<strong>Divisi Human Resources</strong><br>
PT Digitama Sinergi Indonesia
</div>

</body>
</html>