<?php
$path = $_SERVER['DOCUMENT_ROOT'] . '/sispak_disc/public/images/logo.png';

$logoBase64 = '';
if (file_exists($path)) {
    $type = pathinfo($path, PATHINFO_EXTENSION);
    $data = file_get_contents($path);
    $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
}

$totalUser = count($users);

$jumlahAdmin = 0;
$jumlahHR = 0;
$jumlahDireksi = 0;
$jumlahPeserta = 0;

foreach ($users as $u) {
    switch ($u['role']) {
        case 'admin': $jumlahAdmin++; break;
        case 'hr': $jumlahHR++; break;
        case 'direksi': $jumlahDireksi++; break;
        case 'peserta': $jumlahPeserta++; break;
    }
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
        padding: 0;
    }

    .container {
        padding: 40px 50px;
    }

    /* HEADER */
    .header-table {
        width: 100%;
        border-collapse: collapse;
    }

    .header-table td {
        vertical-align: top;
    }

    .header-logo img {
        width: 180px;
    }

    .company-info {
        text-align: right;
        font-size: 11px;
        line-height: 1.5;
    }

    .company-info strong {
        font-size: 13px;
    }

    .divider {
        border-bottom: 3px solid #0f766e;
        margin: 20px 0 25px 0;
    }

    /* TITLE */
    .title {
        text-align: center;
        font-size: 17px;
        font-weight: bold;
        letter-spacing: 1px;
        margin-bottom: 5px;
    }

    .subtitle {
        text-align: center;
        font-size: 11px;
        color: #555;
        margin-bottom: 25px;
    }

    /* TEXT */
    .text {
        text-align: justify;
        line-height: 1.7;
        margin-bottom: 15px;
    }

    .summary-box {
        background-color: #f8fafc;
        padding: 12px 15px;
        border-left: 4px solid #0f766e;
        margin-bottom: 20px;
        font-size: 12px;
    }

    /* TABLE */
    table.data {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
        font-size: 11px;
    }

    table.data th {
        background-color: #0f766e;
        color: #ffffff;
        padding: 8px;
        border: 1px solid #ddd;
        text-align: center;
    }

    table.data td {
        border: 1px solid #ddd;
        padding: 6px;
    }

    table.data tbody tr:nth-child(even) {
        background-color: #f9fafb;
    }

    /* FOOTER NOTE */
    .footer-note {
        margin-top: 20px;
        font-style: italic;
        font-size: 11px;
        color: #555;
    }

    /* SIGNATURE */
    .signature {
        margin-top: 60px;
        text-align: right;
        font-size: 12px;
    }

</style>
</head>
<body>

<div class="container">

    <!-- HEADER -->
    <table class="header-table">
        <tr>
            <td class="header-logo">
                <?php if (!empty($logoBase64)): ?>
                    <img src="<?= $logoBase64 ?>">
                <?php endif; ?>
            </td>
            <td class="company-info">
                <strong>PT DIGITAMA SINERGI INDONESIA</strong><br>
                DTA Square (Downtown Area)<br>
                Jl. Seturan Raya No.94, Sleman, Yogyakarta<br>
                Sistem Pakar Asesmen Psikologi DISC
            </td>
        </tr>
    </table>

    <div class="divider"></div>

    <!-- TITLE -->
    <div class="title">
        LAPORAN REKAPITULASI DATA PENGGUNA
    </div>

    <div class="subtitle">
        Sleman, <?= date('d F Y') ?>
    </div>

    <!-- INTRO -->
    <div class="text">
        Dokumen ini merupakan laporan resmi rekapitulasi data pengguna yang terdaftar 
        dalam Sistem Pakar Asesmen Psikologi DISC PT Digitama Sinergi Indonesia. 
        Berdasarkan data sistem per tanggal <?= date('d F Y') ?>, 
        total pengguna aktif yang tercatat adalah 
        <strong><?= $totalUser ?> (<?= $totalUser ?>) orang</strong>.
    </div>

    <!-- SUMMARY -->
    <div class="summary-box">
        <strong>Ringkasan Komposisi Pengguna:</strong><br><br>
        • Administrator : <?= $jumlahAdmin ?> orang<br>
        • Human Resources : <?= $jumlahHR ?> orang<br>
        • Direksi : <?= $jumlahDireksi ?> orang<br>
        • Peserta Asesmen : <?= $jumlahPeserta ?> orang
    </div>

    <!-- TABLE -->
    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>ID User</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>Peran</th>
                <th>Status</th>
                <th>Tanggal Registrasi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($users as $u): ?>
            <tr>
                <td align="center"><?= $no++ ?></td>
                <td align="center"><?= $u['id_user'] ?></td>
                <td><?= htmlspecialchars($u['nama']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td align="center"><?= ucfirst($u['role']) ?></td>
                <td align="center"><?= ucfirst($u['status']) ?></td>
                <td align="center"><?= $u['created_at'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- FOOTER -->
    <div class="footer-note">
        Dokumen ini bersifat internal dan digunakan sebagai arsip administrasi 
        serta bahan evaluasi manajemen. Dilarang mendistribusikan dokumen ini 
        tanpa persetujuan resmi perusahaan.
    </div>

    <!-- SIGNATURE -->
    <div class="signature">
        Disahkan oleh,<br><br><br><br>
        <strong>Administrator Sistem</strong><br>
        PT Digitama Sinergi Indonesia
    </div>

</div>

</body>
</html>