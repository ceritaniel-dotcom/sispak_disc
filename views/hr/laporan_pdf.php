<?php
$logoPath = realpath(__DIR__ . '/../../public/images/logo.png');

$logoBase64 = '';
if ($logoPath && file_exists($logoPath)) {
    $type = pathinfo($logoPath, PATHINFO_EXTENSION);
    $data = file_get_contents($logoPath);
    $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
}
function tanggal_indonesia($tanggal)
{
    $hari = [
        'Sunday' => 'Minggu',
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
        'Saturday' => 'Sabtu'
    ];

    $bulan = [
        '01' => 'Januari',
        '02' => 'Februari',
        '03' => 'Maret',
        '04' => 'April',
        '05' => 'Mei',
        '06' => 'Juni',
        '07' => 'Juli',
        '08' => 'Agustus',
        '09' => 'September',
        '10' => 'Oktober',
        '11' => 'November',
        '12' => 'Desember'
    ];

    $hari_en = date('l', strtotime($tanggal));
    $tanggal_num = date('d', strtotime($tanggal));
    $bulan_num = date('m', strtotime($tanggal));
    $tahun = date('Y', strtotime($tanggal));

    return $hari[$hari_en] . ", tanggal " . $tanggal_num . " " . $bulan[$bulan_num] . " " . $tahun;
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
    padding: 6px;
    border: 1px solid #ddd;
    word-wrap: break-word;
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

</style>
</head>
<body>
<!-- =======================================
LAPORAN BAP
======================================= -->

<div style="padding:50px 60px 50px 80px; font-family:DejaVu Sans, sans-serif; font-size:11px; color:#2c3e50;">

    <!-- HEADER -->
    <div style="border-bottom:2px solid #0f766e; padding-bottom:8px; margin-bottom:20px;">
        <div style="float:left; width:50%;">
            <?php if($logoBase64): ?>
                <img src="<?= $logoBase64 ?>" style="width:130px;">
            <?php endif; ?>
        </div>
        <div style="float:right; width:50%; text-align:right; font-size:10px; color:#555;">
            <strong>PT Digitama Consulting Indonesia</strong><br>
            Dokumen Resmi Internal Perusahaan
        </div>
        <div style="clear:both;"></div>
    </div>

    <!-- TITLE -->
    <h2 style="text-align:center; margin:10px 0 5px 0; font-size:14px; text-transform:uppercase;">
        BERITA ACARA PELAKSANAAN ASESMEN DISC
    </h2>

    <p style="text-align:center; margin:0 0 15px 0; font-size:10px;">
        Nomor: 001/BAP-DISC/HR/<?= date('Y') ?>
    </p>

    <!-- PARAGRAF -->
    <p style="text-align:justify; line-height:1.6; margin-bottom:15px;">
        Pada hari <?= tanggal_indonesia($laporan_gelombang[0]['tanggal']) ?>, Divisi Human Resources 
        PT Digitama Consulting Indonesia telah menyelenggarakan kegiatan asesmen 
        psikologi berbasis metode DISC dengan pendekatan forward chaining kepada 
        peserta yang terdaftar dalam sistem perusahaan. Kegiatan ini dilaksanakan 
        sebagai bagian dari proses evaluasi potensi individu, pertimbangan penempatan 
        jabatan, serta perencanaan pengembangan kompetensi karyawan secara terstruktur dan objektif.
    </p>

    <!-- DETAIL -->
    <h3 style="margin:10px 0 5px 0; font-size:12px;">Detail Pelaksanaan:</h3>

    <ul style="margin:0 0 15px 15px; padding:0;">
        <li>Total Gelombang: <?= count($laporan_gelombang ?? []) ?></li>
        <li>Total Peserta: <?= count($laporan_peserta ?? []) ?></li>
    </ul>

    <!-- TABEL -->
    <h3 style="margin:10px 0 5px 0; font-size:12px;">Daftar Peserta:</h3>

    <table width="100%" border="1" cellpadding="4" cellspacing="0" style="border-collapse:collapse; font-size:10px;">
        <thead>
            <tr style="background:#0f766e; color:white;">
                <th>No</th>
                <th>Nama</th>
                <th>NIK</th>
                <th>Gelombang</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($laporan_peserta)): ?>
                <?php $no = 1; ?>
                <?php foreach ($laporan_peserta as $p): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($p['nama']) ?></td>
                        <td><?= htmlspecialchars($p['nik']) ?></td>
                        <td><?= htmlspecialchars($p['nama_jadwal']) ?></td>
                        <td><?= htmlspecialchars($p['status_ujian']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" align="center">Data peserta tidak tersedia</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- PENUTUP -->
    <p style="margin-top:15px; text-align:justify;">
        Demikian berita acara ini dibuat dengan sebenar-benarnya untuk dipergunakan sebagaimana mestinya.
    </p>

    <!-- TTD -->
    <div style="margin-top:40px; text-align:right;">
        Sleman, <?= date('d F Y') ?><br>
        <b>Divisi Human Resources</b><br>
        <br>
        <br>
        <br>
        PT Digitama Consulting Indonesia
    </div>

</div>

<div style="page-break-after: always;"></div>
<div class="left-bar"></div>


<!-- LAPORAN HASIL ASESMEN -->
<div class="container">

    <!-- HEADER -->
    <div class="header">
        <div class="header-left">
            <?php if (!empty($logoBase64)): ?>
                <img src="<?= $logoBase64 ?>" alt="Logo">
            <?php endif; ?>
        </div>

        <div class="header-right">
            <strong>PT Digitama Consulting Indonesia</strong><br>
            DTA Square Jl. Seturan Raya No.9A, Kledokan, Caturtunggal, 
            Kec. Depok, Kabupaten Sleman, Daerah Istimewa Yogyakarta
        </div>

        <div class="clear"></div>
    </div>

    <!-- TITLE -->
    <div class="title">
        LAPORAN HASIL ASESMEN DAN MUTASI KARYAWAN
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
                <th width="12%">Nama</th>
                <th width="15%">Email</th>
                <th width="10%">Posisi Sebelumnya</th>
                <th width="6%">D</th>
                <th width="6%">I</th>
                <th width="6%">S</th>
                <th width="6%">C</th>
                <th width="8%">Nilai</th>
                <th width="16%">Rekomendasi</th>
                <th width="12%">Tanggal</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($hasil)): ?>
                <?php foreach ($hasil as $h): ?>
                    <tr>
                        <td><?= htmlspecialchars($h['nama']) ?></td>
                        <td><?= htmlspecialchars($h['email']) ?></td>
                        <td><?= htmlspecialchars($h['jabatan_sekarang']) ?></td>

                        <td><?= number_format((float)$h['skor_d'], 2) ?></td>
                        <td><?= number_format((float)$h['skor_i'], 2) ?></td>
                        <td><?= number_format((float)$h['skor_s'], 2) ?></td>
                        <td><?= number_format((float)$h['skor_c'], 2) ?></td>

                        <td><?= number_format((float)$h['nilai_akhir'], 2) ?></td>
                        <td><?= htmlspecialchars($h['rekomendasi_posisi']) ?></td>
                        <td><?= date('d-m-Y', strtotime($h['tanggal_hasil'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="10" style="text-align:center;">
                        Data tidak tersedia
                    </td>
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
        Sleman, <?= date('d F Y') ?><br>
        Hormat kami,<br><br><br><br>

        <b>Divisi Human Resources</b><br>
        PT Digitama Consulting Indonesia
    </div>

</div>
    <div style="page-break-after: always;"></div>

    <!-- ============================= -->
    <!-- HALAMAN 2: LAPORAN GELOMBANG -->
    <!-- ============================= -->

<div style="padding:20px 20px 20px 20px; font-family:DejaVu Sans, sans-serif; font-size:11px; color:#2c3e50;">

    <!-- HEADER -->
 <div class="header">
        <div class="header-left">
            <?php if($logoBase64): ?>
                <img src="<?= $logoBase64 ?>">
            <?php endif; ?>
        </div>

        <div class="header-right">
            <strong>PT Digitama Consulting Indonesia</strong><br>
            DTA Square Jl. Seturan Raya No.9A, Kledokan, Caturtunggal, Kec. Depok, Kabupaten Sleman, Daerah Istimewa Yogyakarta
        </div>

        <div class="clear"></div>
    </div>

    <!-- TITLE -->
    <h2 style="text-align:center; margin-top:10px; font-size:15px; letter-spacing:1px;">
        LAPORAN GELOMBANG TES ASESMEN DISC
    </h2>

    <p style="text-align:center; margin-bottom:25px; font-size:10px; color:#777;">
        Rekapitulasi Jadwal dan Pelaksanaan Kegiatan Asesmen
    </p>

    <!-- INTRO TEXT -->
    <p style="text-align:justify; line-height:1.7; margin-bottom:20px;">
        Laporan ini disusun sebagai dokumentasi resmi pelaksanaan kegiatan asesmen 
        psikologi berbasis metode DISC yang diselenggarakan oleh Divisi Human Resources 
        PT Digitama Consulting Indonesia. Informasi yang tercantum mencakup rincian 
        jadwal pelaksanaan, lokasi kegiatan, status pelaksanaan, serta penanggung jawab 
        administratif pada setiap gelombang asesmen.
    </p>

    <p style="text-align:justify; line-height:1.7; margin-bottom:25px;">
        Data ini digunakan sebagai bagian dari proses pengendalian mutu internal, 
        monitoring efektivitas pelaksanaan tes, serta arsip perusahaan untuk kebutuhan 
        audit dan evaluasi manajerial di masa mendatang.
    </p>

    <!-- TABLE -->
    <table width="100%" border="1" cellpadding="6" cellspacing="0" style="border-collapse:collapse;">
        <thead>
            <tr style="background:#0f766e; color:white; font-size:10px;">
                <th>Nama Gelombang</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Lokasi</th>
                <th>Status</th>
                <th>Dibuat Oleh</th>
            </tr>
        </thead>
        <tbody style="font-size:10px;">
            <?php if(!empty($laporan_gelombang)): ?>
                <?php foreach($laporan_gelombang as $j): ?>
                    <tr>
                        <td><?= htmlspecialchars($j['nama_jadwal']) ?></td>
                        <td><?= date('d-m-Y', strtotime($j['tanggal'])) ?></td>
                        <td><?= $j['jam_mulai'] ?> - <?= $j['jam_selesai'] ?></td>
                        <td><?= htmlspecialchars($j['lokasi']) ?></td>
                        <?php
                            $now = time();
                            $mulai = strtotime($j['tanggal'].' '.$j['jam_mulai']);
                            $selesai = strtotime($j['tanggal'].' '.$j['jam_selesai']);

                            if ($now < $mulai) {
                                $status = "belum_mulai";
                            }
                            elseif ($now >= $mulai && $now <= $selesai) {
                                $status = "sedang_ujian";
                            }
                            else {
                                $status = "selesai";
                            }

                            ?>

                            <td><?= $status ?></td>
                        <td><?= htmlspecialchars($j['nama_hr']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" align="center">Tidak ada data gelombang</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- FOOTER NOTE -->
    <p style="margin-top:30px; font-size:10px; font-style:italic; color:#555;">
        Dokumen ini bersifat rahasia dan hanya digunakan untuk kepentingan internal perusahaan. 
        Segala bentuk distribusi tanpa persetujuan manajemen tidak diperkenankan.
    </p>

</div>
 <!-- SIGNATURE -->
    <div class="signature" style="margin-top:10px;">
        Hormat kami,<br><br><br><br>
        <b>Divisi Human Resources</b><br>
        PT Digitama Consulting Indonesia
    </div>
</div>

<!-- =========================
LAPORAN PESERTA UJIAN
========================= -->
<div style="page-break-after: always;"></div>

<div style="padding:60px 60px 60px 80px; font-family:DejaVu Sans, sans-serif; font-size:11px; color:#2c3e50;">

    <!-- HEADER -->
    <div style="border-bottom:2px solid #0f766e; padding-bottom:10px; margin-bottom:25px;">
        <div style="float:left; width:50%;">
            <?php if($logoBase64): ?>
                <img src="<?= $logoBase64 ?>" style="width:140px;">
            <?php endif; ?>
        </div>

        <div style="float:right; width:50%; text-align:right; font-size:10px; color:#555;">
            <strong>PT Digitama Consulting Indonesia</strong><br>
            Sleman, <?= date('d F Y') ?><br>
            Dokumen Resmi Internal Perusahaan
        </div>
        <div style="clear:both;"></div>
    </div>

    <!-- TITLE -->
    <h2 style="text-align:center; font-size:15px; letter-spacing:1px; margin-top:10px;">
        LAPORAN PESERTA UJIAN PER GELOMBANG
    </h2>

    <p style="text-align:center; margin-bottom:20px; font-size:10px; color:#777;">
        Dokumentasi Daftar Peserta dan Status Pelaksanaan Tes DISC
    </p>

    <!-- INTRO -->
    <p style="text-align:justify; line-height:1.7; margin-bottom:25px;">
        Halaman ini memuat daftar peserta yang terdaftar pada setiap gelombang
        pelaksanaan asesmen DISC. Informasi yang ditampilkan meliputi identitas
        peserta, nomor induk kependudukan, status pelaksanaan ujian, serta waktu
        mulai pengerjaan sebagai bagian dari proses monitoring dan validasi data internal.
    </p>

<?php
$grouped = [];

if (!empty($laporan_peserta)) {
    foreach ($laporan_peserta as $row) {
        $grouped[$row['nama_jadwal']][] = $row;
    }
}
?>

<?php if (!empty($grouped)): ?>

    <?php foreach ($grouped as $nama_jadwal => $pesertaList): ?>

        <h3 style="margin-top:25px; color:#0f766e;">
            Gelombang: <?= htmlspecialchars($nama_jadwal) ?>
        </h3>

        <table width="100%" border="1" cellpadding="6" cellspacing="0" 
               style="border-collapse:collapse; margin-bottom:20px;">
            <thead>
                <tr style="background:#0f766e; color:white; font-size:10px;">
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>NIK</th>
                    <th>Status Ujian</th>
                    <th>Waktu Mulai</th>
                </tr>
            </thead>
            <tbody style="font-size:10px;">

                <?php $no = 1; ?>
                <?php foreach ($pesertaList as $p): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($p['nama']) ?></td>
                        <td><?= htmlspecialchars($p['email']) ?></td>
                        <td><?= htmlspecialchars($p['nik']) ?></td>
                        <td><?= htmlspecialchars($p['status_ujian']) ?></td>
                        <td>
                            <?= $p['waktu_mulai'] 
                                ? date('d-m-Y H:i', strtotime($p['waktu_mulai'])) 
                                : '-' ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

            </tbody>
        </table>

    <?php endforeach; ?>

<?php else: ?>

    <p style="text-align:center;">Data peserta tidak tersedia.</p>

<?php endif; ?>

    <!-- FOOTER NOTE -->
    <p style="margin-top:30px; font-size:10px; font-style:italic; color:#555;">
        Dokumen ini merupakan arsip resmi perusahaan dan digunakan sebagai
        bagian dari pengendalian mutu serta evaluasi pelaksanaan asesmen.
    </p>
    </div>
    <!-- SIGNATURE -->
    <div class="signature" style="margin-top:10px;">
        Hormat kami,<br><br><br><br>
        <b>Divisi Human Resources</b><br>
        PT Digitama Consulting Indonesia
    </div>

</div>

<div style="page-break-after: always;"></div>

<!-- LAPORAN SOAL -->

<div class="container">
    <h2 style="text-align:center; margin-top:40px;">
    LAPORAN BANK SOAL ASESMEN DISC
</h2>

<p style="text-align:center; margin-bottom:30px;">
    Daftar Pernyataan Soal Berdasarkan Dimensi Kepribadian
</p>
<?php
$groupSoal = [];

if (!empty($laporan_soal)) {
    foreach ($laporan_soal as $row) {
        $groupSoal[$row['nomor']][$row['tipe']] = $row['pernyataan'];
    }
}
?>

<table width="100%" border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr style="background:#0f766e; color:white;">
            <th>No</th>
            <th>Dimensi D</th>
            <th>Dimensi I</th>
            <th>Dimensi S</th>
            <th>Dimensi C</th>
        </tr>
    </thead>
    <tbody>

        <?php if (!empty($groupSoal)): ?>
            <?php foreach ($groupSoal as $nomor => $dimensi): ?>
                <tr>
                    <td><?= $nomor ?></td>
                    <td><?= htmlspecialchars($dimensi['D'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($dimensi['I'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($dimensi['S'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($dimensi['C'] ?? '-') ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" align="center">Data soal tidak tersedia</td>
            </tr>
        <?php endif; ?>

    </tbody>
</table>
</div>

</body>
</html>