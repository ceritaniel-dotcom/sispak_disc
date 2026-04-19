<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once "core/Auth.php";      
require_once "models/RuleModel.php";
require_once "models/PesertaModel.php";
require_once "models/HasilModel.php";
require_once "models/JadwalModel.php";
require_once "core/ForwardChaining.php";


class HRController extends Controller
{
        public function dashboard()
    {
        // session_start();

        $pesertaModel = new PesertaModel();
        $hasilModel   = new HasilModel();

        $total_peserta = $pesertaModel->countAll();
        $sudah_ujian   = $hasilModel->countSudahUjian();
        $belum_ujian   = $total_peserta - $sudah_ujian;
        $total_hasil   = $hasilModel->countAll();

        $grafik_posisi = $hasilModel->getDistribusiPosisi();

        $data = [
            'total_peserta' => $total_peserta,
            'sudah_ujian'   => $sudah_ujian,
            'belum_ujian'   => $belum_ujian,
            'total_hasil'   => $total_hasil,
            'grafik_posisi' => $grafik_posisi
        ];

       $this->render('dashboard', $data);
    }

    // ==============================
    // RULE INDEX
    // ==============================
        public function rule_index()
        {
            $ruleModel = $this->model('RuleModel');
            $rules = $ruleModel->getAll();

            $this->render('rule_index', [
                'rules' => $rules
            ]);
        }

    // ==============================
    // FORM TAMBAH
    // ==============================
    public function rule_create()
    {
        $this->render('rule_create');
    }

    // ==============================
    // SIMPAN
    // ==============================
    public function rule_store()
    {
        $ruleModel = $this->model('RuleModel');

        $data = [
            'kode_posisi' => $_POST['kode_posisi'],
            'nama_posisi' => $_POST['nama_posisi'],
            'bobot_d' => $_POST['bobot_d'],
            'bobot_i' => $_POST['bobot_i'],
            'bobot_s' => $_POST['bobot_s'],
            'bobot_c' => $_POST['bobot_c'],
            'deskripsi' => $_POST['deskripsi']
        ];

        $ruleModel->insert($data);

        header("Location: index.php?url=hr/rule_index");
        exit;
    }

    // ==============================
    // EDIT
    // ==============================
    public function rule_edit()
    {
        $id = $_GET['id'];
        $ruleModel = new RuleModel();
        $rule = $ruleModel->getById($id);

       $this->render('rule_edit', ['rule' => $rule]);
    }

    // ==============================
    // UPDATE
    // ==============================
    public function rule_update()
    {
        $id = $_POST['id'];

        $ruleModel = new RuleModel();

        $data = [
            'kode_posisi' => $_POST['kode_posisi'],
            'nama_posisi' => $_POST['nama_posisi'],
            'bobot_d' => $_POST['bobot_d'],
            'bobot_i' => $_POST['bobot_i'],
            'bobot_s' => $_POST['bobot_s'],
            'bobot_c' => $_POST['bobot_c'],
            'deskripsi' => $_POST['deskripsi']
        ];

        $ruleModel->update($id, $data);

        header("Location: index.php?url=hr/rule_index");
    }

    // ==============================
    // DELETE
    // ==============================
    public function rule_delete()
    {
        $id = $_GET['id'];
        $ruleModel = new RuleModel();
        $ruleModel->delete($id);

        header("Location: index.php?url=hr/rule_index");
    }

    /* ======================================================
   SOAL DISC - INDEX (LIST SEMUA SOAL)
======================================================*/
public function soal_index()
{
    $soalModel = $this->model('SoalModel');
    $soal = $soalModel->getAll();

    $this->render('soal_index', [
        'soal' => $soal
    ]);
}


    /* ======================================================
    SOAL DISC - FORM CREATE
    ======================================================*/
    public function soal_create()
    {
       $this->render('soal_create');
    }


    /* ======================================================
    SOAL DISC - SIMPAN DATA
    ======================================================*/
    public function soal_store()
        {
            // require_once "models/SoalModel.php";
            $model = $this->model('SoalModel');
            $model = new SoalModel();

            $nomor = (int) $_POST['nomor'];

            $d = trim($_POST['d'] ?? '');
            $i = trim($_POST['i'] ?? '');
            $s = trim($_POST['s'] ?? '');
            $c = trim($_POST['c'] ?? '');


            // VALIDASI FIELD KOSONG
            if (!$nomor || $d === '' || $i === '' || $s === '' || $c === '') {

                $_SESSION['error'] = "Semua pernyataan D, I, S, C wajib diisi!";
                header("Location: index.php?url=hr/soal_create");
                exit;
            }
            // CEK NOMOR SUDAH ADA
            $cek = $model->getByNomor($nomor);

            if (!empty($cek)) {
                $_SESSION['error'] = "Nomor soal sudah ada! Tidak boleh duplikat.";
                header("Location: index.php?url=hr/soal_create");
                exit;
            }
            // INSERT
            $data = [
                'D' => $d,
                'I' => $i,
                'S' => $s,
                'C' => $c
            ];

            $model->insertBatch($nomor, $data);

            $_SESSION['success'] = "Soal berhasil ditambahkan.";

            header("Location: index.php?url=hr/soal_index");
            exit;
        }



    /* ======================================================
   SOAL DISC - EDIT FORM
======================================================*/
public function soal_edit()
{
    $id = $_GET['id'] ?? 0;

    $soalModel = $this->model('SoalModel');
    $soal = $soalModel->getById($id);

    if(!$soal){
        die("Soal tidak ditemukan.");
    }

    $this->render('soal_edit', [
        'soal' => $soal
    ]);
}


/* ======================================================
   SOAL DISC - UPDATE
======================================================*/
public function soal_update()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $id = $_POST['id'];

        $data = [
            'nomor'      => $_POST['nomor'],
            'pernyataan' => $_POST['pernyataan'],
            'tipe'       => $_POST['tipe']
        ];

        $soalModel = $this->model('SoalModel');
        $soalModel->update($id, $data);

        header("Location: index.php?url=hr/soal_index");
        exit;
    }
}


/* ======================================================
    SOAL DISC - DELETE
   ======================================================*/
    public function soal_delete()
    {
        $id = $_GET['id'] ?? 0;

        $soalModel = $this->model('SoalModel');
        $soalModel->delete($id);

        header("Location: index.php?url=hr/soal_index");
        exit;
    }

    public function jadwal_index()
    {
        Auth::checkRole(['hr']);

        $model = new JadwalModel();

        // hanya tampilkan jadwal milik HR login
        $data['jadwal'] = $model->getByHR($_SESSION['user']['id_user']);

        $this->render('jadwal_index', $data);
    }

   public function jadwal_create()
        {
            Auth::checkRole(['hr']);

            $pesertaModel = $this->model('PesertaModel');
            $data['peserta'] = $pesertaModel->getAll();

            $this->render('jadwal_create', $data);
        }

// =======================================================
// HAPUS SEMUA SOAL 
// =======================================================
     public function soal_delete_all()
    {
        // Pastikan hanya POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $soalModel = $this->model('SoalModel');
            $soalModel->deleteAll();

            $_SESSION['success'] = "Semua soal DISC berhasil dihapus.";
        }

        header("Location: index.php?url=hr/soal_index");
        exit;
    }

public function jadwal_store()
{
    // ==============================
    // CEK ROLE (HANYA HR)
    // ==============================
    Auth::checkRole(['hr']);

    $jadwalModel = $this->model('JadwalModel');
    $pesertaModel = $this->model('PesertaModel');
    $db = $this->db;

    // ==============================
    // VALIDASI INPUT DASAR
    // ==============================
    $nama_jadwal  = $_POST['nama_jadwal'] ?? '';
    $tanggal      = $_POST['tanggal'] ?? '';
    $jam_mulai    = $_POST['jam_mulai'] ?? '';
    $jam_selesai  = $_POST['jam_selesai'] ?? '';
    $lokasi       = $_POST['lokasi'] ?? '';

    // ==============================
    // VALIDASI TANGGAL
    // ==============================
    $today = date('Y-m-d');

    if ($tanggal < $today) {
        $_SESSION['error'] = "Tanggal tidak boleh sebelum hari ini!";
        header("Location: index.php?url=hr/jadwal_create");
        exit;
    }

    // ==============================
    // MULAI TRANSAKSI
    // ==============================
    $db->begin_transaction();

    try {

        // ==============================
        // SIAPKAN DATA INSERT JADWAL
        // ==============================
        $data = [
            'nama_jadwal' => $nama_jadwal,
            'tanggal' => $tanggal,
            'jam_mulai' => $jam_mulai,
            'jam_selesai' => $jam_selesai,
            'lokasi' => $lokasi,
            'status' => 'belum_mulai',
            'dibuat_oleh' => $_SESSION['user']['id_user']
        ];

        // ==============================
        // INSERT KE TABEL JADWAL
        // ==============================
        $id_jadwal = $jadwalModel->insertGetId($data);

        // ==============================
        // ASSIGN PESERTA KE JADWAL
        // ==============================
        if (!empty($_POST['peserta']) && is_array($_POST['peserta'])) {

            // Prepare sekali (lebih efisien)
            $stmt = $db->prepare("
                INSERT INTO peserta_jadwal (id_jadwal, id_peserta, status)
                VALUES (?, ?, 'terdaftar')
            ");

            foreach ($_POST['peserta'] as $id_peserta) {

                // Validasi integer
                $id_peserta = (int) $id_peserta;

                $stmt->bind_param("ii", $id_jadwal, $id_peserta);
                $stmt->execute();
            }

            $stmt->close();
        }

        // ==============================
        // COMMIT JIKA SUKSES
        // ==============================
        $db->commit();

        $_SESSION['success'] = "Jadwal berhasil dibuat.";
        header("Location: index.php?url=hr/jadwal_index");
        exit;

    } catch (Exception $e) {

        // ==============================
        // ROLLBACK JIKA ERROR
        // ==============================
        $db->rollback();

        // Optional: log error
        // error_log($e->getMessage());

        $_SESSION['error'] = "Gagal menyimpan jadwal.";
        header("Location: index.php?url=hr/jadwal_create");
        exit;
    }
}


    public function jadwal_edit()
    {
        Auth::checkRole(['hr']);

        $id = $_GET['id'] ?? 0;

        $model = $this->model('JadwalModel');
        $data['jadwal'] = $model->getById($id);

        if (!$data['jadwal']) {
            die("Jadwal tidak ditemukan.");
        }

        $this->render('jadwal_edit', $data);
    }

    public function jadwal_update()
    {
        Auth::checkRole(['hr']);

        $id = $_POST['id'];

        $model = $this->model('JadwalModel');

        $data = [
            'nama_jadwal' => $_POST['nama_jadwal'],
            'tanggal' => $_POST['tanggal'],
            'jam_mulai' => $_POST['jam_mulai'],
            'jam_selesai' => $_POST['jam_selesai'],
            'lokasi' => $_POST['lokasi'],
            'status' => $_POST['status']
        ];

        $model->update($id, $data);

        header("Location: index.php?url=hr/jadwal_index");
        exit;
    }

    public function jadwal_delete()
    {
        Auth::checkRole(['hr']);

        $id = $_GET['id'] ?? 0;

        $model = $this->model('JadwalModel');
        $model->delete($id);

        header("Location: index.php?url=hr/jadwal_index");
        exit;
    }


        public function peserta_index()
    {
        $pesertaModel = $this->model('PesertaModel');
        $data['peserta'] = $pesertaModel->getAll();

        $this->render('peserta_index', $data);
    }

    public function peserta_create()
    {
        $pesertaModel = $this->model('PesertaModel');
        $userModel = $this->model('UserModel');
        $users = $pesertaModel->getAvailableUsers();

        if($_SERVER['REQUEST_METHOD'] == 'POST') {

            $id_user = $_POST['id_user'];

            // UPDATE NIK ke tabel users
            $userModel->updateNIK($id_user, $_POST['nik']);

            $data = [
                'id_user' => $id_user,
                'jabatan_sekarang' => $_POST['jabatan_sekarang']
            ];

            $pesertaModel->insert($data);

            header("Location: index.php?url=hr/peserta_index");
            exit;
        }

        $this->render('peserta_create', [
            'users' => $users
        ]);
    }



    public function peserta_edit()
    {
        $id = $_GET['id'] ?? 0;

        $pesertaModel = $this->model('PesertaModel');
        $peserta = $pesertaModel->getById($id);

        if(!$peserta){
            die("Peserta tidak ditemukan.");
        }

       $this->render('peserta_edit', [
            'peserta' => $peserta
        ]);
    }

    public function peserta_update()
    {
        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            $id = $_POST['id'];

            $pesertaModel = $this->model('PesertaModel');

            $data = [
                'jabatan_sekarang' => $_POST['jabatan_sekarang']
            ];

            $pesertaModel->update($id, $data);

            header("Location: index.php?url=hr/peserta_index");
            exit;
        }
    }



    public function peserta_delete()
    {
        Auth::checkRole(['hr']);

        $id = $_GET['id'] ?? 0;

        if(!$id){
            die("ID tidak ditemukan.");
        }

        $pesertaModel = $this->model('PesertaModel');
        $pesertaModel->delete($id);

        header("Location: index.php?url=hr/peserta_index");
        exit;
    }

    /* =========================================
   HASIL DISC - INDEX (HR)
    ==========================================*/
    public function hasil_index()
    {
        Auth::checkRole(['hr']);

        $hasilModel = $this->model('HasilModel');
        $data['hasil'] = $hasilModel->getAllWithPeserta();

        $this->render('hasil_index', $data);
    }

    /* =========================================
   HASIL DISC - DETAIL (HR)
    ==========================================*/
        public function hasil_detail()
    {
        Auth::checkRole(['hr']);

        $id = $_GET['id'] ?? null;
        if (!$id) {
            die("ID tidak ditemukan.");
        }

        $hasilModel = $this->model('HasilModel');
        $detail = $hasilModel->getById($id);

        if (!$detail) {
            die("Data hasil tidak ditemukan.");
        }

        // ===============================
        // GUNAKAN FORWARD CHAINING YANG SAMA
        // ===============================
        $fc = new ForwardChaining($this->db);
        $result = $fc->hitungRekomendasi(
        $detail['skor_d'],
        $detail['skor_i'],
        $detail['skor_s'],
        $detail['skor_c']
        );

        $ranking = $result['ranking'];
        $norm    = $result['norm'];

        $data['detail'] = $detail;
        $data['top3']   = array_slice($ranking, 0, 3);
        $data['norm']   = $norm;   // kirim ke view untuk chart

        $this->render('hasil_detail', $data);
    }


  public function laporan()
    {
        $hasilModel = $this->model('HasilModel');

        $tanggal_mulai   = $_GET['tanggal_mulai'] ?? null;
        $tanggal_selesai = $_GET['tanggal_selesai'] ?? null;
        $jabatan         = $_GET['jabatan'] ?? null;

        $data['hasil'] = $hasilModel->getFiltered($tanggal_mulai, $tanggal_selesai, $jabatan);

        $this->render('laporan', $data);
    }

    // PREVIEW SEBELUM DIDOWNLOAD
    private function renderPreview($view, $data = [])
        {
            extract($data);
            require __DIR__ . '/../views/hr/' . $view . '.php';
        }
    public function preview_laporan()
    {
        require_once __DIR__ . '/../vendor/autoload.php';

        $hasilModel = $this->model('HasilModel');
        $jadwalModel = $this->model('JadwalModel');

        $tanggal_mulai   = $_GET['tanggal_mulai'] ?? null;
        $tanggal_selesai = $_GET['tanggal_selesai'] ?? null;
        $jabatan         = $_GET['jabatan'] ?? null;

        $hasil = $hasilModel->getFiltered($tanggal_mulai, $tanggal_selesai, $jabatan);
        $laporan_gelombang = $jadwalModel->getLaporanGelombang();
        $laporan_peserta   = $jadwalModel->getLaporanPesertaPerJadwal();
        $soalModel = $this->model('SoalModel');
        $laporan_soal = $soalModel->getAll();

        // kirim ke view
        ob_start();
        require __DIR__ . '/../views/hr/laporan_pdf.php';
        $html = ob_get_clean();

        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');

        $dompdf->render();
        $dompdf->stream("Preview_Laporan_DISC.pdf", [
            "Attachment" => false
        ]);

        exit;
    }

    public function cetak_laporan()
    {
        require_once __DIR__ . '/../vendor/autoload.php';

        $hasilModel = $this->model('HasilModel');
        $jadwalModel = $this->model('JadwalModel');

        $tanggal_mulai   = $_GET['tanggal_mulai'] ?? null;
        $tanggal_selesai = $_GET['tanggal_selesai'] ?? null;
        $jabatan         = $_GET['jabatan'] ?? null;

        $hasil = $hasilModel->getFiltered($tanggal_mulai, $tanggal_selesai, $jabatan);
        $laporan_gelombang = $jadwalModel->getLaporanGelombang();
        $laporan_peserta   = $jadwalModel->getLaporanPesertaPerJadwal();
        $soalModel = $this->model('SoalModel');
        $laporan_soal = $soalModel->getAll();

        ob_start();
        require __DIR__ . '/../views/hr/laporan_pdf.php';
        $html = ob_get_clean();

        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', true);

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->setBasePath(realpath(__DIR__ . '/../'));
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');

        $dompdf->render();
        $dompdf->stream("Laporan_Hasil_DISC.pdf", [
            "Attachment" => true
        ]);

        exit;
    }

    private function render($view, $data = [])
    {
        $view = 'hr/' . $view;
        require __DIR__ . '/../views/layout/layout_hr.php';
    }

    // import soal dari Excel
    public function soal_import()
    {
        $this->render('soal_import');
    }
    // PROSES import soal
    public function soal_import_process()
    {
        $file = $_FILES['file_excel']['tmp_name'];

        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file);
        $rows = $spreadsheet->getActiveSheet()->toArray();

        $_SESSION['preview_soal'] = $rows;

        $this->render('soal_preview', [
            'rows' => $rows
        ]);
    }

    public function soal_import_save()
{
    $rows = $_SESSION['preview_soal'];

    $model = $this->model('SoalModel');

    foreach ($rows as $index => $row) {

        if ($index == 0) continue;

        $nomor = $row[0];

        $data = [
            'D' => $row[1],
            'I' => $row[2],
            'S' => $row[3],
            'C' => $row[4]
        ];

        $model->insertBatch($nomor, $data);
    }

    unset($_SESSION['preview_soal']);

    header("Location: index.php?url=hr/soal_index");
}

    public function download_template_soal()
{
    require_once __DIR__ . '/../vendor/autoload.php';

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Header
    $sheet->setCellValue('A1', 'nomor');
    $sheet->setCellValue('B1', 'D');
    $sheet->setCellValue('C1', 'I');
    $sheet->setCellValue('D1', 'S');
    $sheet->setCellValue('E1', 'C');

    // contoh isi
    $sheet->setCellValue('A2', '1');
    $sheet->setCellValue('B2', 'Saya suka memimpin');
    $sheet->setCellValue('C2', 'Saya mudah bergaul');
    $sheet->setCellValue('D2', 'Saya sabar');
    $sheet->setCellValue('E2', 'Saya teliti');

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="template_soal_disc.xlsx"');

    $writer->save('php://output');
}

}
