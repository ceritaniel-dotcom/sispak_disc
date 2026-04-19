<?php
$path = $_SERVER['DOCUMENT_ROOT'] . '/sispak_disc/public/images/logo.png';

$logoBase64 = '';
if (file_exists($path)) {
    $type = pathinfo($path, PATHINFO_EXTENSION);
    $data = file_get_contents($path);
    $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
}
?>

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
    font-size: 12px;
    color: #2c3e50;
}

.header table {
    width: 100%;
}

.header img {
    width: 160px;
}

.company {
    text-align: right;
    font-size: 11px;
    line-height: 1.5;
}

.company strong {
    font-size: 13px;
}

.divider {
    border-bottom: 3px solid #0f766e;
    margin: 18px 0;
}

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

.text {
    margin-top: 15px;
    text-align: justify;
    line-height: 1.7;
}

table.data {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    font-size: 12px;
}

table.data td {
    border: 1px solid #ddd;
    padding: 8px;
}

.label {
    width: 35%;
    background-color: #f8fafc;
    font-weight: bold;
}

.footer-note {
    margin-top: 15px;
    font-size: 11px;
    font-style: italic;
    color: #555;
}

.ttd {
    margin-top: 60px;
    text-align: right;
}
</style>
</head>

<body>

<!-- ================= HEADER ================= -->
<div class="header">
    <table>
        <tr>
            <td width="50%">
                <?php if (!empty($logoBase64)): ?>
                    <img src="<?= $logoBase64 ?>">
                <?php endif; ?>
            </td>
            <td width="50%" class="company">
                <strong>PT DIGITAMA SINERGI INDONESIA</strong><br>
                DTA Square (Downtown Area)<br>
                Jl. Seturan Raya No.94, Sleman, Yogyakarta<br>
                Sistem Informasi Manajemen Pengguna
            </td>
        </tr>
    </table>
</div>

<div class="divider"></div>

<!-- ================= TITLE ================= -->
<div class="title">
    LAPORAN DETAIL DATA PENGGUNA
</div>

<div class="subtitle">
    Sleman, <?= date('d F Y') ?>
</div>

<!-- ================= DESKRIPSI ================= -->
<div class="text">
    Dokumen ini merupakan laporan administratif resmi yang memuat informasi 
    detail pengguna yang terdaftar dalam sistem. Laporan ini dihasilkan melalui 
    modul Manajemen Pengguna oleh Administrator sebagai bagian dari proses 
    pengelolaan dan pengawasan data internal perusahaan.
</div>

<!-- ================= DETAIL USER ================= -->
<table class="data">
    <tr>
        <td class="label">ID Pengguna</td>
        <td><?= htmlspecialchars($user['id_user']) ?></td>
    </tr>
    <tr>
        <td class="label">Nama Lengkap</td>
        <td><?= htmlspecialchars($user['nama']) ?></td>
    </tr>
    <tr>
        <td class="label">Alamat Email</td>
        <td><?= htmlspecialchars($user['email']) ?></td>
    </tr>
    <tr>
        <td class="label">Peran (Role)</td>
        <td><?= ucfirst($user['role']) ?></td>
    </tr>
    <tr>
        <td class="label">Status Akun</td>
        <td><?= ucfirst($user['status']) ?></td>
    </tr>
    <tr>
        <td class="label">Tanggal Registrasi</td>
        <td><?= $user['created_at'] ?></td>
    </tr>
</table>

<!-- ================= PENUTUP ================= -->
<div class="text">
    Data di atas diambil langsung dari basis data Sistem Pakar DISC dan dinyatakan 
    valid sesuai kondisi sistem pada saat laporan ini diterbitkan. 
    Dokumen ini digunakan sebagai arsip administrasi serta bahan pengawasan 
    internal perusahaan.
</div>

<div class="footer-note">
    Dokumen ini bersifat internal dan tidak diperkenankan untuk didistribusikan 
    tanpa persetujuan resmi manajemen.
</div>

<!-- ================= TANDA TANGAN ================= -->
<div class="ttd">
    Disahkan oleh,<br><br><br><br>
    <strong>Administrator Sistem</strong><br>
    PT Digitama Sinergi Indonesia
</div>

</body>
</html>