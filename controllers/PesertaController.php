<?php

require_once 'models/HasilModel.php';
require_once 'models/JadwalModel.php';
require_once 'models/SoalModel.php';
require_once 'core/ForwardChaining.php';
require_once 'config/database.php';
require_once 'models/PesertaModel.php';

class PesertaController
{
    private $conn;


    public function __construct()
    {
        global $conn;
        $this->conn = $conn;

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /* =====================================================
       HELPER METHODS
    ===================================================== */

    private function checkLogin()
    {
        if (!isset($_SESSION['user']['id_user'])) {
            header("Location: index.php?url=auth/login");
            exit;
        }

        return $_SESSION['user']['id_user'];
    }

    private function getIdPeserta($id_user)
    {
        $stmt = $this->conn->prepare("SELECT id_peserta FROM peserta WHERE id_user = ?");
        $stmt->bind_param("i", $id_user);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return null; // jangan die
        }

        return $result->fetch_assoc()['id_peserta'];
    }

    private function validasiJamUjian($jadwal)
    {
        $now        = time();
        $jamMulai   = strtotime($jadwal['tanggal'] . " " . $jadwal['jam_mulai']);
        $jamSelesai = strtotime($jadwal['tanggal'] . " " . $jadwal['jam_selesai']);

        if ($now < $jamMulai) {
            return "Jadwal ujian belum tersedia.";
        }

        if ($now > $jamSelesai) {
            return "Waktu ujian sudah berakhir.";
        }

        return null;
    }
// ======================================================
// HITUNG SKOR DISC 
// =====================================================
    private function hitungSkorDISC($most, $least)
    {
        $skor = ['D'=>0,'I'=>0,'S'=>0,'C'=>0];

        foreach ($most as $tipe) {
            $skor[$tipe]++;
        }

        foreach ($least as $tipe) {
            $skor[$tipe]--;
        }

        return $skor; // ← HANYA SKOR MENTAH
    }


    // ==========================
    // HALAMAN JADWAL PESERTA
    // ==========================
    public function jadwal()
{
    if (!isset($_SESSION['user']['id_user'])) {
        header("Location: index.php?url=auth/login");
        exit;
    }

    $id_user = $_SESSION['user']['id_user'];

    // Ambil id_peserta
    $stmt = $this->conn->prepare("SELECT id_peserta FROM peserta WHERE id_user = ?");
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $result = $stmt->get_result();

    // =========================
    // JIKA BELUM TERDAFTAR
    // =========================
    if ($result->num_rows == 0) {
        $this->render('peserta/jadwal', [
            'jadwal' => [],
            'belumTerdaftar' => true
        ]);
        return;
    }

    $row = $result->fetch_assoc();
    $id_peserta = $row['id_peserta'];

    // Ambil semua jadwal peserta
    $stmt = $this->conn->prepare("
        SELECT j.*, pj.status as status_peserta
        FROM peserta_jadwal pj
        JOIN jadwal_ujian j ON pj.id_jadwal = j.id_jadwal
        WHERE pj.id_peserta = ?
        ORDER BY j.tanggal DESC
    ");
    $stmt->bind_param("i", $id_peserta);
    $stmt->execute();
    $jadwal = $stmt->get_result();

    $this->render('peserta/jadwal', [
        'jadwal' => $jadwal,
        'belumTerdaftar' => false
    ]);
}



    /* =====================================================
       DASHBOARD
    ===================================================== */
    public function dashboard()
{
    $id_user    = $this->checkLogin();
    $id_peserta = $this->getIdPeserta($id_user);

    $belumTerdaftar = false;

    // =========================
    // DEFAULT VALUE (ANTI ERROR)
    // =========================
    $peserta      = [];
    $sudahUjian   = false;
    $jadwalAktif  = null;

    // =========================
    // JIKA BELUM TERDAFTAR
    // =========================
    if (!$id_peserta) {
        $belumTerdaftar = true;

        $view = 'peserta/dashboard';
        require "views/layout/layout_peserta.php";
        return;
    }

    // =========================
    // AMBIL DATA PESERTA
    // =========================
    $stmt = $this->conn->prepare("
        SELECT *
        FROM peserta
        WHERE id_peserta = ?
        LIMIT 1
    ");
    $stmt->bind_param("i", $id_peserta);
    $stmt->execute();
    $peserta = $stmt->get_result()->fetch_assoc();

    $hasilModel  = new HasilModel($this->conn);
    $jadwalModel = new JadwalModel($this->conn);

    $sudahUjian  = $hasilModel->cekHasilByPeserta($id_peserta);
    $jadwalAktif = $jadwalModel->getJadwalAktifByPeserta($id_peserta);

    $view = 'peserta/dashboard';
    require "views/layout/layout_peserta.php";
}

    // ======================================
    // ARTIKEL
    // =====================================
        public function artikel()
        {
            $id_user = $this->checkLogin();
            $id_peserta = $this->getIdPeserta($id_user);

            $this->render('peserta/artikel', [
                'belumTerdaftar' => !$id_peserta
            ]);
        }
    /* =====================================================
       MULAI UJIAN
    ===================================================== */
     public function mulai_ujian()
{
    // Cek login & ambil ID peserta
    $id_user    = $this->checkLogin();
    $id_peserta = $this->getIdPeserta($id_user);

    // Validasi peserta
    if (!$id_peserta) {
        $_SESSION['error'] = "Anda belum terdaftar sebagai peserta.";
        header("Location: index.php?url=peserta/dashboard");
        exit;
    }

    // Ambil jadwal aktif
    $jadwalModel = new JadwalModel($this->conn);
    $jadwal      = $jadwalModel->getJadwalAktifByPeserta($id_peserta);

    // Update status jadwal jika masih belum mulai
    if ($jadwal['status'] === 'belum_mulai') {
        $updateJadwal = $this->conn->prepare("
            UPDATE jadwal_ujian
            SET status = 'sedang_ujian'
            WHERE id_jadwal = ?
        ");
        $updateJadwal->bind_param("i", $jadwal['id_jadwal']);
        $updateJadwal->execute();
    }

    // Validasi jadwal
    if (!$jadwal) {
        $_SESSION['error'] = "Tidak ada jadwal ujian aktif.";
        header("Location: index.php?url=peserta/dashboard");
        exit;
    }

    // Validasi waktu ujian
    $errorJam = $this->validasiJamUjian($jadwal);
    if ($errorJam) {
        $_SESSION['error'] = $errorJam;
        header("Location: index.php?url=peserta/dashboard");
        exit;
    }

    // Ambil data peserta_jadwal
    $stmt = $this->conn->prepare("
        SELECT status, waktu_mulai
        FROM peserta_jadwal
        WHERE id_peserta = ? AND id_jadwal = ?
        LIMIT 1
    ");
    $stmt->bind_param("ii", $id_peserta, $jadwal['id_jadwal']);
    $stmt->execute();

    $pj = $stmt->get_result()->fetch_assoc();

    // Cek apakah sudah ujian
    if ($pj && $pj['status'] === 'sudah_ujian') {
        $_SESSION['error'] = "Anda sudah mengikuti ujian ini.";
        header("Location: index.php?url=peserta/dashboard");
        exit;
    }

    // Simpan waktu mulai jika belum ada
    if ($pj && empty($pj['waktu_mulai'])) {
        $update = $this->conn->prepare("
            UPDATE peserta_jadwal
            SET waktu_mulai = NOW()
            WHERE id_peserta = ? AND id_jadwal = ?
        ");
        $update->bind_param("ii", $id_peserta, $jadwal['id_jadwal']);
        $update->execute();
    }

    // Redirect ke halaman ujian
    header("Location: index.php?url=peserta/ujian");
    exit;
}

    

    /* =====================================================
       UJIAN
    ===================================================== */
    public function ujian()
{
    // Cek login & ambil ID peserta
    $id_user    = $this->checkLogin();
    $id_peserta = $this->getIdPeserta($id_user);

    // Validasi peserta
    if (!$id_peserta) {
        $_SESSION['error'] = "Anda belum terdaftar, tidak bisa mengikuti ujian.";
        header("Location: index.php?url=peserta/dashboard");
        exit;
    }

    // Ambil jadwal aktif
    $jadwalModel = new JadwalModel($this->conn);
    $jadwal      = $jadwalModel->getJadwalAktifByPeserta($id_peserta);

    if (!$jadwal) {
        die("Tidak ada jadwal ujian aktif.");
    }

    // Ambil data peserta_jadwal
    $stmt = $this->conn->prepare("
        SELECT status, waktu_mulai
        FROM peserta_jadwal
        WHERE id_peserta = ? AND id_jadwal = ?
        LIMIT 1
    ");
    $stmt->bind_param("ii", $id_peserta, $jadwal['id_jadwal']);
    $stmt->execute();

    $pj = $stmt->get_result()->fetch_assoc();

    // Validasi data peserta_jadwal
    if (!$pj) {
        die("Data peserta jadwal tidak ditemukan.");
    }

    if ($pj['status'] === 'sudah_ujian') {
        die("Anda sudah menyelesaikan ujian ini.");
    }

    if (empty($pj['waktu_mulai'])) {
        die("Ujian belum dimulai dengan benar.");
    }

    // Hitung durasi ujian
    $jamMulaiHR   = strtotime($jadwal['tanggal'] . ' ' . $jadwal['jam_mulai']);
    $jamSelesaiHR = strtotime($jadwal['tanggal'] . ' ' . $jadwal['jam_selesai']);
    $durasi       = $jamSelesaiHR - $jamMulaiHR;

    $endTime = strtotime($pj['waktu_mulai']) + $durasi;

    // Cek waktu habis
    if (time() >= $endTime) {
        die("Waktu ujian telah habis.");
    }

    // Ambil soal
    $soalModel = new SoalModel($this->conn);
    $soal      = $soalModel->getAllGrouped();
    $totalSoal = count($soal);

    // Tentukan soal saat ini
    $current = isset($_GET['no']) ? (int) $_GET['no'] : 1;
    $current = max(1, min($current, $totalSoal));

    // Render view
    $this->render('peserta/ujian', [
        'soal'      => $soal,
        'totalSoal' => $totalSoal,
        'current'   => $current,
        'jadwal'    => $jadwal,
        'pj'        => $pj,
        'endTime'   => $endTime
    ]);

    // Redirect jika waktu_mulai kosong (tetap dipertahankan sesuai kode asli)
    if (empty($pj['waktu_mulai'])) {
        header("Location: index.php?url=peserta/dashboard");
        exit;
    }
}
  
    

    /* =====================================================
       SELESAI UJIAN
    ===================================================== */
public function selesaiUjian()
{
    // ==========================
    // VALIDASI LOGIN & PESERTA
    // ==========================
    $id_user    = $this->checkLogin();
    $id_peserta = $this->getIdPeserta($id_user);

    $jadwalModel = new JadwalModel($this->conn);
    $jadwal = $jadwalModel->getJadwalAktifByPeserta($id_peserta);

    if (!$jadwal) {
        die("Tidak ada jadwal ujian aktif.");
    }

    // ==========================
    // CEK STATUS PESERTA_JADWAL
    // ==========================
    $stmt = $this->conn->prepare("
        SELECT status 
        FROM peserta_jadwal
        WHERE id_peserta = ? AND id_jadwal = ?
        LIMIT 1
    ");
    $stmt->bind_param("ii", $id_peserta, $jadwal['id_jadwal']);
    $stmt->execute();
    $pj = $stmt->get_result()->fetch_assoc();

    if (!$pj) {
        die("Data peserta jadwal tidak ditemukan.");
    }

    if ($pj['status'] === 'sudah_ujian') {
        die("Anda sudah mengikuti ujian.");
    }

    // ==========================
    // VALIDASI JAWABAN
    // ==========================
    $most  = $_POST['most']  ?? [];
    $least = $_POST['least'] ?? [];

    if (count($most) === 0 || count($least) === 0) {
        die("Jawaban tidak lengkap.");
    }

    if (count($most) !== count($least)) {
        die("Jawaban tidak lengkap.");
    }

    foreach ($most as $no => $m) {
        if (!isset($least[$no])) {
            die("Semua soal harus diisi.");
        }
        if ($m === $least[$no]) {
            die("Pilihan MOST dan LEAST tidak boleh sama.");
        }
    }

    // ==========================
    // SIMPAN JAWABAN KE DB
    // ==========================
    $stmtInsert = $this->conn->prepare("
        INSERT INTO jawaban_ujian (id_peserta, id_soal, nilai)
        VALUES (?, ?, ?)
    ");

    if (!$stmtInsert) {
        die("Prepare insert jawaban gagal: " . $this->conn->error);
    }

    foreach ($most as $no => $tipeMost) {

        $tipeLeast = $least[$no];

        $stmtSoal = $this->conn->prepare("
            SELECT id_soal, tipe
            FROM soal_disc
            WHERE nomor = ?
        ");
        $stmtSoal->bind_param("i", $no);
        $stmtSoal->execute();
        $resultSoal = $stmtSoal->get_result();

        while ($soal = $resultSoal->fetch_assoc()) {

            $nilai = 0;

            if ($soal['tipe'] == $tipeMost) {
                $nilai = 1;
            } elseif ($soal['tipe'] == $tipeLeast) {
                $nilai = -1;
            }

            $stmtInsert->bind_param("iii", $id_peserta, $soal['id_soal'], $nilai);
            $stmtInsert->execute();
        }
    }

    // ==========================
    // HITUNG MOST & LEAST
    // ==========================
    $mostCount  = ['D'=>0,'I'=>0,'S'=>0,'C'=>0];
    $leastCount = ['D'=>0,'I'=>0,'S'=>0,'C'=>0];

    foreach ($most as $tipe) {
        if (isset($mostCount[$tipe])) {
            $mostCount[$tipe]++;
        }
    }

    foreach ($least as $tipe) {
        if (isset($leastCount[$tipe])) {
            $leastCount[$tipe]++;
        }
    }

    // ==========================
    // FIX INTI: SKOR DISC (TANPA PEMBAGIAN)
    // ==========================
    $skor = [
        'D' => $mostCount['D'] - $leastCount['D'],
        'I' => $mostCount['I'] - $leastCount['I'],
        'S' => $mostCount['S'] - $leastCount['S'],
        'C' => $mostCount['C'] - $leastCount['C']
    ];

    // ==========================
    // FORWARD CHAINING
    // ==========================
    $fc = new ForwardChaining($this->conn);
    $result = $fc->hitungRekomendasi(
        $skor['D'],
        $skor['I'],
        $skor['S'],
        $skor['C']
    );

    $ranking = $result['ranking'];
    $tipe    = $result['tipe'];
    $top1    = $ranking[0];

    // ==========================
    // INSERT HASIL
    // ==========================
    $stmt = $this->conn->prepare("
        INSERT INTO hasil_disc 
        (
            id_peserta,
            id_jadwal,
            skor_d, skor_i, skor_s, skor_c,
            most_d, most_i, most_s, most_c,
            least_d, least_i, least_s, least_c,
            rekomendasi_posisi,
            nilai_akhir,
            tipe_kepribadian,
            tanggal_hasil
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");

    if (!$stmt) {
        die("Prepare failed: " . $this->conn->error);
    }

    $stmt->bind_param(
        "iiiiiiiiiiiiiisds",
        $id_peserta,
        $jadwal['id_jadwal'],
        $skor['D'],
        $skor['I'],
        $skor['S'],
        $skor['C'],
        $mostCount['D'],
        $mostCount['I'],
        $mostCount['S'],
        $mostCount['C'],
        $leastCount['D'],
        $leastCount['I'],
        $leastCount['S'],
        $leastCount['C'],
        $top1['nama_posisi'],
        $top1['nilai'],
        $tipe
    );

    if (!$stmt->execute()) {
        die("Execute failed: " . $stmt->error);
    }

    // ==========================
    // UPDATE STATUS
    // ==========================
    $update = $this->conn->prepare("
        UPDATE peserta_jadwal
        SET status = 'sudah_ujian'
        WHERE id_peserta = ? AND id_jadwal = ?
    ");
    $update->bind_param("ii", $id_peserta, $jadwal['id_jadwal']);
    $update->execute();

    // ==========================
    // REDIRECT
    // ==========================
    header("Location: index.php?url=peserta/hasil");
    exit;
}
 // ==========================
// HALAMAN HASIL PESERTA
// ==========================
    public function hasil()
    {
        if (!isset($_SESSION['user']['id_user'])) {
            header("Location: index.php?url=auth/login");
            exit;
        }

        $id_user = $_SESSION['user']['id_user'];

        $stmt = $this->conn->prepare("SELECT id_peserta FROM peserta WHERE id_user = ?");
        $stmt->bind_param("i", $id_user);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 0) {
            die("Data peserta tidak ditemukan.");
        }

        $row = $result->fetch_assoc();
        $id_peserta = $row['id_peserta'];

        $stmt = $this->conn->prepare("
            SELECT *
            FROM hasil_disc
            WHERE id_peserta = ?
            ORDER BY tanggal_hasil DESC
            LIMIT 1
        ");
        $stmt->bind_param("i", $id_peserta);
        $stmt->execute();
        $hasil = $stmt->get_result()->fetch_assoc();

        $belumUjian = false;
        if (!$hasil) {
            $belumUjian = true;
        }

        $this->render('peserta/hasil', [
            'hasil'       => $hasil,
            'belumUjian'  => $belumUjian
        ]);

    }

// ====================================================
// UNDUH PDF 
// ===================================================
public function cetak_pdf()
{
    $id_user    = $this->checkLogin();
    $id_peserta = $this->getIdPeserta($id_user);

    if (!$id_peserta) {
        die("Peserta belum terdaftar.");
    }

    // =========================
    // Ambil Data Hasil Terbaru
    // =========================
    $stmt = $this->conn->prepare("
        SELECT *
        FROM hasil_disc
        WHERE id_peserta = ?
        ORDER BY tanggal_hasil DESC
        LIMIT 1
    ");
    $stmt->bind_param("i", $id_peserta);
    $stmt->execute();
    $hasil = $stmt->get_result()->fetch_assoc();

    if (!$hasil) {
        die("Belum ada hasil ujian.");
    }

    // =========================
    // Ambil Data Peserta (Jabatan)
    // =========================
    $stmt2 = $this->conn->prepare("
        SELECT *
        FROM peserta
        WHERE id_peserta = ?
        LIMIT 1
    ");
    $stmt2->bind_param("i", $id_peserta);
    $stmt2->execute();
    $peserta = $stmt2->get_result()->fetch_assoc();

    if (!$peserta) {
        $peserta = [
            'jabatan_sekarang' => '-'
        ];
    }

    // =========================
    // Load Dompdf
    // =========================
    require_once 'vendor/autoload.php';

    $options = new Dompdf\Options();
    $options->set('isRemoteEnabled', true);

    $dompdf = new Dompdf\Dompdf($options);
// =========================
// Ambil Nama HR & Direksi
// =========================
$hr = $this->conn->query("
    SELECT nama FROM users 
    WHERE role = 'hr' 
    LIMIT 1
")->fetch_assoc();

$direksi = $this->conn->query("
    SELECT nama FROM users 
    WHERE role = 'direksi' 
    LIMIT 1
")->fetch_assoc();

$nama_hr = $hr['nama'] ?? '-';
$nama_direksi = $direksi['nama'] ?? '-';
    // =========================
    // Render View PDF
    // =========================
    ob_start();
    require 'views/peserta/laporan_pdf.php';
    $html = ob_get_clean();

    $dompdf->loadHtml($html);
    $dompdf->setPaper('A3', 'portrait');
    $dompdf->render();

    // =========================
    // Preview atau Download
    // =========================
    $preview = isset($_GET['preview']);

    $dompdf->stream(
        "Laporan_DISC_" . date('Ymd') . ".pdf",
        ["Attachment" => $preview ? false : true]
    );
}

  private function render($view, $data = [])
    {
        $data['view'] = $view;
        require "views/layout/layout_peserta.php";
    }

}