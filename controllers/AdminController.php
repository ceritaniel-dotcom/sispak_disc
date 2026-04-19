<?php
require_once "models/UserModel.php";
require_once "models/LogModel.php";

class AdminController {

    private $userModel;
    private $logModel;

    public function __construct(){
        

        if($_SESSION['user']['role']!='admin'){
            header("Location: index.php?url=auth/login");
            exit;
        }

        $this->userModel = new UserModel();
        $this->logModel  = new LogModel();
    }

        // ================= USER =================

    public function users()
    {
        $users = $this->userModel->getAll();
       $this->render('admin/users', [
            'users' => $users
        ]);
    }

    // ================= CREATE =================

    public function create()
    {
       $this->render('admin/user_create');
    }

    public function store()
    {
        require_once "models/PesertaModel.php";
        $pesertaModel = new PesertaModel();

        $nama     = trim($_POST['nama']);
        $email    = trim($_POST['email']);
        $password = trim($_POST['password']);
        $role     = $_POST['role'];
        $nik      = trim($_POST['nik']);

        // Validasi email unik
        if ($this->userModel->getByEmail($email)) {
            die("Email sudah terdaftar.");
        }

        // Insert user
        $userId = $this->userModel->create($nama, $email, $password, $role, $nik);

        header("Location: index.php?url=admin/users");
        exit;
    }


    // ================= EDIT =================

    public function edit()
    {
        $id = $_GET['id'];
        $user = $this->userModel->find($id);
       $this->render('admin/user_edit', [
            'user' => $user
        ]);
    }

    // ================= UPDATE =================

    public function update()
    {
        require_once "models/PesertaModel.php";
        $pesertaModel = new PesertaModel();

        $id     = $_POST['id'];
        $nama   = trim($_POST['nama']);
        $email  = trim($_POST['email']);
        $role   = $_POST['role'];
        $status = $_POST['status'];

        $oldUser = $this->userModel->find($id);

        // Update user
        $this->userModel->update($id, $nama, $email, $role, $status);
      
        header("Location: index.php?url=admin/users");
        exit;
    }

    // ================= DELETE =================

    public function delete()
    {
        require_once "models/PesertaModel.php";
        $pesertaModel = new PesertaModel();

        $id = $_GET['id'];

        // Tidak boleh hapus diri sendiri
        if ($_SESSION['user']['id_user'] == $id) {
            die("Tidak bisa menghapus akun sendiri.");
        }

        $user = $this->userModel->find($id);

        // Jika peserta → hapus profil peserta dulu
        if ($user['role'] === 'peserta') {
            $pesertaModel->deleteByUserId($id);
        }

        $this->userModel->delete($id);

        header("Location: index.php?url=admin/users");
        exit;
    }


    // ================= LOG =================
    public function log(){
        $logs = $this->logModel->getAll();
       $this->render('admin/log_login', [
            'logs' => $logs
        ]);
    }

    //=================DASHBOARD===============
      public function dashboard(){
        $total     = $this->userModel->countAll();
        $aktif     = $this->userModel->countByStatus('aktif');
        $nonaktif  = $this->userModel->countByStatus('nonaktif');

        $roleStats = $this->userModel->countByRole();

        $this->render('admin/dashboard', [
            'total' => $total,
            'aktif' => $aktif,
            'nonaktif' => $nonaktif,
            'roleStats' => $roleStats
        ]);
    }

    // ================= APPROVE USER =================
        public function approve_user()
    {
        $pendingUsers = $this->userModel->getPendingUsers();

        $this->render('admin/approve_user', [
            'pendingUsers' => $pendingUsers
        ]);
    }

    // ================= APPROVE ACTION =================
    public function approve()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            die("ID tidak ditemukan.");
        }

        $this->userModel->approve($id);

        header("Location: index.php?url=admin/approve_user");
        exit;
    }
// ==================UNDUH PDF==============================
    public function cetak_user_pdf()
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($id <= 0) {
            die("ID user tidak valid.");
        }

        $user = $this->userModel->find($id);

        if (!$user) {
            die("User tidak ditemukan.");
        }

        require_once 'vendor/autoload.php';

        $options = new Dompdf\Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf\Dompdf($options);

        ob_start();
        require 'views/admin/laporan_user_pdf.php';
        $html = ob_get_clean();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $preview = isset($_GET['preview']);

        $dompdf->stream(
            "Detail_User_" . $user['nama'] . ".pdf",
            ["Attachment" => $preview ? false : true]
        );
    }

   private function render($view, $data = [])
    {
        $data['view'] = $view;

        // kirim semua variabel ke layout
        extract($data);

        require "views/layout/layout_admin.php";
    }

}
