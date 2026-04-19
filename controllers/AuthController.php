<?php
require_once "models/UserModel.php";


class AuthController {

    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function login() {
        require "views/auth/login.php";
    }
    // ================================
    //LOGIN
    // ================================
        public function doLogin()
        {

        $email    = trim($_POST['email']);
        $password = trim($_POST['password']);

        // ambil user berdasarkan email
        $user = $this->userModel->findByEmail($email);

        // VALIDASI LOGIN (STEP BY STEP)

        // 1. Email tidak ditemukan
        if (!$user) {
            $_SESSION['error'] = "Email tidak terdaftar!";
            header("Location: index.php?url=auth/login");
            exit;
        }

        // 2. Password salah
        if (!password_verify($password, $user['password'])) {
            $_SESSION['error'] = "Password salah!";
            header("Location: index.php?url=auth/login");
            exit;
        }

        // 3. Akun tidak aktif
        if ($user['status'] !== 'aktif') {
            $_SESSION['error'] = "Akun belum aktif!";
            header("Location: index.php?url=auth/login");
            exit;
        }

        // LOGIN SUKSES

        $_SESSION['user'] = $user;

        // log login
        global $conn;
        $stmt = $conn->prepare(
            "INSERT INTO log_login (id_user, waktu_login, ip_address) VALUES (?,?,?)"
        );
        $now = date("Y-m-d H:i:s");
        $ip  = $_SERVER['REMOTE_ADDR'];
        $stmt->bind_param("iss", $user['id_user'], $now, $ip);
        $stmt->execute();

        // redirect berdasarkan role
        switch ($user['role']) {
            case 'admin':
                header("Location: index.php?url=admin/dashboard");
                break;
            case 'hr':
                header("Location: index.php?url=hr/dashboard");
                break;
            case 'peserta':
                header("Location: index.php?url=peserta/dashboard");
                break;
            case 'direksi':
                header("Location: index.php?url=direksi/dashboard");
                break;
        }

        exit;
    }

      
    public function register() {
        require "views/auth/register.php";
    }

    public function doRegister()
    {
        $nama     = trim($_POST['nama']);
        $email    = trim($_POST['email']);
        $nik      = trim($_POST['nik']);
        $password = trim($_POST['password']);

        if (!preg_match('/^[0-9]{16}$/', $nik)) {
            $_SESSION['error'] = "NIK harus 16 digit angka!";
            header("Location: index.php?url=auth/register");
            exit;
        }

        if ($this->userModel->findByEmail($email)) {
            $_SESSION['error'] = "Email sudah terdaftar!";
            header("Location: index.php?url=auth/register");
            exit;
        }

        if ($this->userModel->findByNik($nik)) {
            $_SESSION['error'] = "NIK sudah digunakan!";
            header("Location: index.php?url=auth/register");
            exit;
        }

        $this->userModel->create($nama, $email, $password, 'peserta', $nik);

        header("Location: index.php?url=auth/login");
        exit;
    }

    public function forgotPassword(){
        require "views/auth/forgot_password.php";
    }

    public function sendReset(){

        $email = $_POST['email'];
        $user = $this->userModel->findByEmail($email);

        if($user){
            // langsung tampilkan form reset
            require "views/auth/reset_password.php";
        } else {
            echo "Email tidak ditemukan!";
        }
    }


    public function resetForm(){
        $token = $_GET['token'];
        require "views/auth/reset_password.php";
    }

  public function updatePassword(){

        $email = $_POST['email'];
        $password = $_POST['password'];

        $user = $this->userModel->findByEmail($email);

        if($user){

            $hash = password_hash($password, PASSWORD_DEFAULT);

            global $conn;
            $stmt = $conn->prepare("UPDATE users SET password=? WHERE email=?");
            $stmt->bind_param("ss",$hash,$email);
            $stmt->execute();

            $success = true;

        } else {
            $success = false;
        }

        require "views/auth/reset_success.php";
    }



    public function logout(){
        session_destroy();
        header("Location: index.php?url=auth/login");
    }
}
