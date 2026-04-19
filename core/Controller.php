<?php

class Controller
{
    protected $db;

    public function __construct()
    {
        global $conn;

        if (!$conn) {
            die("Koneksi database tidak ditemukan.");
        }

        $this->db = $conn;
    }

    /* =========================================
       LOAD MODEL
    ==========================================*/
    public function model($model)
    {
        $file = __DIR__ . '/../models/' . $model . '.php';

        if (file_exists($file)) {
            require_once $file;
            return new $model($this->db);
        } else {
            die("Model $model tidak ditemukan.");
        }
    }

    /* =========================================
       LOAD VIEW + AUTO LAYOUT
    ==========================================*/
    public function view($view, $data = [])
{
    if (!empty($data)) {
        extract($data);
    }

    $viewFile = __DIR__ . '/../views/' . $view . '.php';

    if (!file_exists($viewFile)) {
        die("View $view tidak ditemukan.");
    }

    require_once __DIR__ . '/../views/layout/header.php';

    // Sidebar
    if (isset($_SESSION['user']['role'])) {

        switch ($_SESSION['user']['role']) {

            case 'admin':
                require_once __DIR__ . '/../views/layout/sidebar_admin.php';
                break;

            case 'hr':
                require_once __DIR__ . '/../views/layout/sidebar_hr.php';
                break;

            case 'direksi':
                require_once __DIR__ . '/../views/layout/sidebar_direksi.php';
                break;

            case 'peserta':
                require_once __DIR__ . '/../views/layout/sidebar_peserta.php';
                break;
        }
    }

    echo '<div class="content-wrapper">';

    // require_once __DIR__ . '/../views/layout/topbar.php';

    require_once $viewFile;

    echo '</div>';

    require_once __DIR__ . '/../views/layout/footer.php';
}


}
