<?php
date_default_timezone_set('Asia/Jakarta');

require_once "config/database.php";
require_once "core/Model.php";
require_once "core/Controller.php";
require_once "core/Auth.php";
require_once "core/ForwardChaining.php";

session_start();

/*
|--------------------------------------------------------------------------
| Routing System
|--------------------------------------------------------------------------
*/

$url = $_GET['url'] ?? 'auth/login';
$url = trim($url);
$url = explode('/', $url);

// Tentukan controller & method
$controllerName = ucfirst($url[0]) . 'Controller';
$method = $url[1] ?? 'login';

// Cek apakah file controller ada
if (!file_exists("controllers/$controllerName.php")) {
    die("Controller $controllerName tidak ditemukan.");
}

require_once "controllers/$controllerName.php";

// Buat object controller
$controller = new $controllerName();

// Cek apakah method ada di controller
if (!method_exists($controller, $method)) {
    die("Method $method tidak ditemukan di $controllerName.");
}

// Jalankan method
$controller->$method();