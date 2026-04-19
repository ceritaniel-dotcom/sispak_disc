<?php

class Auth {

    public static function checkRole($roles = []) {

        if (!isset($_SESSION['user'])) {
            header("Location: index.php?url=auth/login");
            exit;
        }

        if (!in_array($_SESSION['user']['role'], $roles)) {
            echo "Akses ditolak.";
            exit;
        }
    }
}
