<?php

class DireksiController extends Controller
{
    public function __construct()
    {
        if (!isset($_SESSION)) {
            session_start();
        }

        if (!isset($_SESSION['user'])) {
            header("Location: index.php?url=auth/login");
            exit;
        }

        if ($_SESSION['user']['role'] != 'direksi') {
            header("Location: index.php?url=auth/login");
            exit;
        }
        
        global $conn;
        $this->conn = $conn;
    }

    /* =========================================
       DASHBOARD DIREKSI
    ==========================================*/
    public function dashboard()
    {
        $hasilModel   = $this->model('HasilModel');
        $pesertaModel = $this->model('PesertaModel');

        $totalPeserta = $pesertaModel->countAll();
        $sudahUjian   = $hasilModel->countSudahUjian();
        $belumUjian   = $totalPeserta - $sudahUjian;

        $grafikLevel  = $hasilModel->getDistribusiLevel();
        $grafikPosisi = $hasilModel->getDistribusiPosisi();

        $data = [
            'totalPeserta' => $totalPeserta,
            'sudahUjian'   => $sudahUjian,
            'belumUjian'   => $belumUjian,
            'grafikLevel'  => $grafikLevel,
            'grafikPosisi' => $grafikPosisi
        ];

        $this->render('direksi/dashboard', $data);
    }

    /* =========================================
       LAPORAN HASIL
       =========================================*/
    public function laporan()
    {
        $hasilModel = $this->model('HasilModel');

        $data['hasil'] = $hasilModel->getAllWithPeserta();

        $this->render('direksi/laporan', $data);
    }


     /*=========================================
       RENDER TEMPLATE
       =========================================*/
        private function render($view, $data = [])
        {
            $viewPath = 'direksi/' . $view;

            require __DIR__ . '/../views/layout/layout_direksi.php';
        }
// =====================================================
// CETAK PDF 
// ====================================================
    public function cetak_pdf()
{
    $id = $_GET['id'] ?? 0;

    if (!$id) {
        die("ID tidak valid.");
    }

    // Ambil hasil + data peserta + data user peserta
    $stmt = $this->conn->prepare("
        SELECT hd.*, p.*, u.nama, u.email
        FROM hasil_disc hd
        JOIN peserta p ON hd.id_peserta = p.id_peserta
        JOIN users u ON p.id_user = u.id_user
        WHERE hd.id_hasil = ?
        LIMIT 1
    ");

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();

    if (!$data) {
        die("Data tidak ditemukan.");
    }

    // HITUNG ULANG NILAI DENGAN FORWARD CHAINING
    require_once "core/ForwardChaining.php";

    $fc = new ForwardChaining($this->conn);

    $result = $fc->hitungRekomendasi(
        $data['skor_d'],
        $data['skor_i'],
        $data['skor_s'],
        $data['skor_c']
    );

    $ranking = $result['ranking'];
    $top = $ranking[0];

    // Override nilai lama dengan nilai terbaru
    $data['nilai_akhir'] = round($top['nilai'], 2);
    $data['rekomendasi_posisi'] = $top['nama_posisi'];

    // LANJUT PROSES PDF
    require_once 'vendor/autoload.php';

    $options = new Dompdf\Options();
    $options->set('isRemoteEnabled', true);

    $dompdf = new Dompdf\Dompdf($options);

    ob_start();
    require 'views/direksi/laporan_hasil_pdf.php';
    $html = ob_get_clean();

    $dompdf->loadHtml($html);
    $dompdf->setPaper('F4', 'landscape');
    $dompdf->render();

    $preview = isset($_GET['preview']);

    $dompdf->stream(
        "Laporan_DISC_" . date('Ymd') . ".pdf",
        ["Attachment" => $preview ? false : true]
    );
}


    // =========================================
    // LAPORAN USER
    // =========================================
        public function laporan_users()
            {
                $userModel = $this->model('UserModel');
                $data['users'] = $userModel->getAll();

                $this->render('direksi/laporan_users', $data);
            }

    // ==============================================
    // CETAK SEMUA USER PDF
    // ==============================================
    public function cetak_users_pdf()
    {
        $userModel = $this->model('UserModel');
        $users = $userModel->getAll();

        if (!$users || count($users) == 0) {
            die("Data user tidak ditemukan.");
        }

        require_once 'vendor/autoload.php';

        $options = new Dompdf\Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf\Dompdf($options);

        ob_start();
        require 'views/direksi/laporan_users_pdf.php';
        $html = ob_get_clean();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portait');
        $dompdf->render();

        $preview = isset($_GET['preview']);

        $dompdf->stream(
            "Laporan_Semua_User.pdf",
            ["Attachment" => $preview ? false : true]
        );
    }
}
