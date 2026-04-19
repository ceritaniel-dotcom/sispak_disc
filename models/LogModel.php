<?php
require_once "core/Model.php";

class LogModel extends Model {

    public function getAll(){
        global $conn;
        return $conn->query("
            SELECT log_login.*, users.nama 
            FROM log_login
            JOIN users ON users.id_user = log_login.id_user
            ORDER BY waktu_login DESC
        ");
    }
}
