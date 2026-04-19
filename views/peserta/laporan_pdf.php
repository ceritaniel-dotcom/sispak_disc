<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">

<style>
@page {
    margin: 30px 40px;
}

body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 11px;
    color: #2c3e50;
}

.logo {
    width: 140px;
}

.date {
    text-align: right;
    font-size: 11px;
}

.title {
    text-align: center;
    font-weight: bold;
    font-size: 17px;
    margin: 15px 0 5px 0;
    letter-spacing: 1px;
}

.subtitle {
    text-align: center;
    font-size: 12px;
    margin-bottom: 20px;
    color: #555;
}

.content {
    line-height: 1.7;
    text-align: justify;
}

.section-title {
    font-weight: bold;
    margin-top: 15px;
    margin-bottom: 6px;
    border-bottom: 1px solid #000;
    padding-bottom: 3px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 8px;
    margin-bottom: 10px;
}

th {
    background-color: #f2f2f2;
    font-weight: bold;
}

th, td {
    border: 1px solid #000;
    padding: 6px;
}

.no-border td {
    border: none;
}

.ttd {
    margin-top: 40px;
    padding-bottom: 90px;
}

.footer {
    position: fixed;
    bottom: 10px;
    left: 40px;
    right: 40px;
    font-size: 9px;
    border-top: 1px solid #000;
    padding-top: 6px;
}
</style>
</head>

<body>

<?php
// ================= LOGO =================
$path = $_SERVER['DOCUMENT_ROOT'] . '/sispak_disc/public/images/logo.png';
$logoBase64 = '';

if (file_exists($path)) {
    $type = pathinfo($path, PATHINFO_EXTENSION);
    $data = file_get_contents($path);
    $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
}

// ================= STATUS REKOMENDASI =================
$nilai = round($hasil['nilai_akhir'],2);

if ($nilai >= 80) {
    $statusRekomendasi = "Sangat Direkomendasikan";
} elseif ($nilai >= 65) {
    $statusRekomendasi = "Direkomendasikan";
} elseif ($nilai >= 50) {
    $statusRekomendasi = "Cukup Direkomendasikan";
} else {
    $statusRekomendasi = "Tidak Direkomendasikan";
}
?>

<!-- ================= HEADER ================= -->
<table class="no-border">
<tr>
    <td width="60%">
        <?php if ($logoBase64): ?>
            <img src="<?= $logoBase64 ?>" class="logo">
        <?php endif; ?>
    </td>
    <td width="40%" class="date">
        Sleman, <?= date('d F Y') ?>
    </td>
</tr>
</table>

<div class="title">
    LAPORAN ANALISIS DAN REKOMENDASI PENEMPATAN
</div>

<div class="subtitle">
    Sistem Pakar Asesmen Psikologi Metode DISC
</div>

<div class="content">

<p>
Dokumen ini menerangkan bahwa:
</p>

<p>
<strong>Nama Peserta :</strong> <?= $_SESSION['user']['nama'] ?><br>
<strong>Email :</strong> <?= $_SESSION['user']['email'] ?>
</p>

<p>
Telah mengikuti asesmen psikologi berbasis metode DISC dan memperoleh hasil evaluasi sebagai berikut:
</p>

<!-- ================= HASIL DISC ================= -->
<div class="section-title">Profil Dimensi Kepribadian</div>

<table>
<tr>
    <th>Dominance (D)</th>
    <th>Influence (I)</th>
    <th>Steadiness (S)</th>
    <th>Compliance (C)</th>
</tr>
<tr>
    <td align="center"><?= number_format((float)$hasil['skor_d'],2) ?></td>
    <td align="center"><?= number_format((float)$hasil['skor_i'],2) ?></td>
    <td align="center"><?= number_format((float)$hasil['skor_s'],2) ?></td>
    <td align="center"><?= number_format((float)$hasil['skor_c'],2) ?></td>
</tr>
</table>

<!-- ================= RINGKASAN ================= -->
<div class="section-title">Ringkasan Rekomendasi</div>

<table>
<tr>
    <th width="40%">Rekomendasi Posisi</th>
    <td><?= $hasil['rekomendasi_posisi'] ?></td>
</tr>
<tr>
    <th>Tingkat Kesesuaian</th>
    <td>
<?= number_format((float)$hasil['nilai_akhir'],2) ?> (<?= $statusRekomendasi ?>)
</td>
</tr>
<tr>
    <th>Tanggal Asesmen</th>
    <td><?= $hasil['tanggal_hasil'] ?></td>
</tr>
</table>

<p>
Berdasarkan hasil perhitungan sistem pakar menggunakan metode Forward Chaining,
peserta direkomendasikan untuk menempati posisi
<strong><?= $hasil['rekomendasi_posisi'] ?></strong>
dengan tingkat kesesuaian sebesar
<strong><?= number_format($hasil['nilai_akhir'],2) ?>%</strong>
</p>

<!-- ================= ANALISIS POSISI ================= -->
<div class="section-title">Analisis Kesesuaian Posisi</div>

<table>
<tr>
    <th width="40%">Posisi Saat Ini</th>
    <td><?= $peserta['jabatan_sekarang'] ?></td>
</tr>
<tr>
    <th>Rekomendasi Sistem</th>
    <td><?= $hasil['rekomendasi_posisi'] ?></td>
</tr>
</table>

<p>
Peserta saat ini menjabat sebagai
<strong><?= $peserta['jabatan_sekarang'] ?></strong>.
Hasil evaluasi menunjukkan bahwa sistem merekomendasikan posisi
<strong><?= $hasil['rekomendasi_posisi'] ?></strong>
berdasarkan analisis kesesuaian karakteristik kepribadian.
</p>

<?php if ($peserta['jabatan_sekarang'] != $hasil['rekomendasi_posisi']) : ?>
<p>
Dengan mempertimbangkan hasil tersebut, sistem menyarankan adanya
<strong>penyesuaian atau mutasi jabatan</strong>
guna meningkatkan efektivitas kinerja serta optimalisasi potensi individu.Hasil asesmen menunjukkan bahwa posisi yang dijalankan saat ini
telah selaras dengan profil kepribadian peserta.
</p>
<?php else: ?>
<p>

</p>
<?php endif; ?>

<p>
Demikian laporan ini disusun sebagai bahan pertimbangan manajerial
dan dapat digunakan sebagaimana mestinya sesuai kebijakan perusahaan.
</p>

</div>

<!-- ================= TTD ================= -->
<div class="ttd">
<table class="no-border">
<tr>
    <td width="50%" align="center">
        Disetujui oleh,<br>
        <strong>Human Resources</strong><br>
        PT Digitama Sinergi Indonesia
        <br><br><br><br>
        (<?= htmlspecialchars($nama_hr) ?>)
    </td>
    <td width="50%" align="center">
        Mengetahui,<br>
        <strong>Direksi</strong><br>
        PT Digitama Sinergi Indonesia
        <br><br><br><br>
        (<?= htmlspecialchars($nama_direksi) ?>)
    </td>
</tr>
</table>
</div>

<!-- ================= FOOTER ================= -->
<div class="footer">
<strong>PT. DIGITAMA SINERGI INDONESIA</strong><br>
DTA Square (Downtown Area) – Jl. Seturan Raya No.94, Kledokan, Caturtunggal,<br>
Depok, Sleman, Daerah Istimewa Yogyakarta 55281
</div>

</body>
</html>