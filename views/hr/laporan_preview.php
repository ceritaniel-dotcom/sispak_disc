<?php
$logoPath = realpath(__DIR__ . '/../../public/images/logo.png');

$logoBase64 = '';
if ($logoPath && file_exists($logoPath)) {
    $type = pathinfo($logoPath, PATHINFO_EXTENSION);
    $data = file_get_contents($logoPath);
    $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>

    body {
        font-family: DejaVu Sans, sans-serif;
        margin: 0;
        padding: 0;
        font-size: 12px;
        color: #2c3e50;
    }

    /* Decorative Left Bar */
    .left-bar {
        position: fixed;
        left: 0;
        top: 0;
        width: 18px;
        height: 100%;
        background-color: #0f766e;
    }

    /* Container */
    .container {
        padding: 60px 60px 60px 80px;
    }

    /* Header Section */
    .header {
        width: 100%;
        margin-bottom: 25px;
    }

    .header-left {
        float: left;
        width: 50%;
    }

    .header-right {
        float: right;
        width: 50%;
        text-align: right;
        font-size: 11px;
        color: #555;
    }

    .header img {
        width: 150px;
    }

    .clear {
        clear: both;
    }

    /* Title */
    .title {
        text-align: center;
        font-weight: bold;
        font-size: 16px;
        letter-spacing: 1px;
        margin: 30px 0 10px 0;
    }

    .subtitle {
        text-align: center;
        font-size: 11px;
        color: #777;
        margin-bottom: 20px;
    }

    /* Description */
    .content-text {
        margin-top: 20px;
        text-align: justify;
        line-height: 1.7;
        font-size: 12px;
    }

    /* Table Styling */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        font-size: 11px;
    }

    th {
        background-color: #0f766e;
        color: #ffffff;
        padding: 8px;
        border: 1px solid #ddd;
    }

    td {
        padding: 7px;
        border: 1px solid #ddd;
    }

    tbody tr:nth-child(even) {
        background-color: #f9fafb;
    }

    /* Footer Note */
    .confidential {
        margin-top: 30px;
        font-size: 11px;
        font-style: italic;
        color: #555;
    }

    /* Signature */
    .signature {
        margin-top: 90px;
        text-align: right;
        font-size: 12px;
    }
body {
    background: #e2e8f0;
}

.container {
    width: 794px;        /* Lebar A4 portrait */
    min-height: 1123px;  /* Tinggi A4 portrait */
    margin: 40px auto;
    background: white;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    padding: 60px;
}

@media print {
    body {
        background: white;
    }

    .container {
        box-shadow: none;
        margin: 0;
        width: 100%;
    }

    .btn {
        display: none;
    }
}

</style>
</head>
<body>

<div class="left-bar"></div>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        <div class="header-left">
            <?php if($logoBase64): ?>
                <img src="<?= $logoBase64 ?>">
            <?php endif; ?>
        </div>

        <div class="header-right">
            Sleman, <?= date('d F Y') ?><br>
            Dokumen Resmi Internal Perusahaan
        </div>

        <div class="clear"></div>
    </div>

    <!-- TITLE -->
    <div class="title">
        LAPORAN HASIL ASESMEN PSIKOLOGI DISC
    </div>

    <div class="subtitle">
        PT Digitama Consulting Indonesia
    </div>

    <!-- INTRO TEXT -->
    <div class="content-text">
        Dokumen ini merupakan laporan resmi hasil asesmen psikologi berbasis metode DISC 
        yang dilaksanakan oleh Divisi Human Resources PT Digitama Consulting Indonesia. 
        Hasil asesmen ini digunakan sebagai dasar pertimbangan manajemen dalam proses 
        penempatan posisi, pengembangan kompetensi, serta evaluasi potensi dan karakter 
        individu dalam lingkungan kerja profesional.
    </div>

    <!-- TABLE -->
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Posisi Saat Ini</th>
                <th>D</th>
                <th>I</th>
                <th>S</th>
                <th>C</th>
                <th>Rekomendasi Posisi</th>
                <th>Nilai Akhir</th>
                <th>Tanggal Asesmen</th>
            </tr>
        </thead>
        <tbody>
        <?php if(!empty($hasil)): ?>
            <?php foreach($hasil as $h): ?>
                <tr>
                    <td><?= htmlspecialchars($h['nama']) ?></td>
                    <td><?= htmlspecialchars($h['email']) ?></td>
                    <td><?= htmlspecialchars($h['jabatan_sekarang']) ?></td>
                    <td><?= $h['skor_d'] ?></td>
                    <td><?= $h['skor_i'] ?></td>
                    <td><?= $h['skor_s'] ?></td>
                    <td><?= $h['skor_c'] ?></td>
                    <td><?= htmlspecialchars($h['rekomendasi_posisi']) ?></td>
                    <td><?= $h['nilai_akhir'] ?></td>
                    <td><?= date('d-m-Y', strtotime($h['tanggal_hasil'])) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="10">Data tidak tersedia</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

    <!-- CONFIDENTIAL NOTE -->
    <div class="confidential">
        Dokumen ini bersifat rahasia dan hanya diperuntukkan bagi kepentingan internal perusahaan. 
        Dilarang mendistribusikan atau menggandakan dokumen ini tanpa persetujuan resmi manajemen.
    </div>

    <!-- SIGNATURE -->
    <div class="signature">
        Hormat kami,<br><br><br><br>
        <b>Divisi Human Resources</b><br>
        PT Digitama Consulting Indonesia
    </div>

    <div style="margin-top:20px; text-align:center;">
   <a href="index.php?url=hr/cetak_laporan&tanggal_mulai=<?= $_GET['tanggal_mulai'] ?? '' ?>&tanggal_selesai=<?= $_GET['tanggal_selesai'] ?? '' ?>&jabatan=<?= $_GET['jabatan'] ?? '' ?>"
    class="btn btn-danger"
    style="padding:10px 20px; background:#dc2626; color:#fff; text-decoration:none;">
        Download PDF
    </a>
</div>
</div>

</body>
</html>