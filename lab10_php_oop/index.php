<?php
ob_start();
session_start();

require_once __DIR__ . "/class/helpers.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

// Base URL otomatis (mis. /lab10_php_oop)
define("BASE_URL", rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/"));

// Ambil path: PATH_INFO, fallback ke REQUEST_URI
$path = $_SERVER["PATH_INFO"] ?? "";
if ($path === "") {
    $uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
    $uri = substr($uri, strlen(BASE_URL));
    $path = preg_replace('#^/index\.php#', '', $uri);
}
if (trim($path, "/") === "") $path = "/artikel/index";

$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module   = $segments[0] ?? "artikel";
$page     = $segments[1] ?? "index";

// WHITELIST route
$routes = [
    "artikel/index"  => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"   => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"  => __DIR__ . "/module/artikel/hapus.php"
];
$routeKey = $module . "/" . $page;

include __DIR__ . "/template/header.php";
if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}
include __DIR__ . "/template/footer.php";
ob_end_flush();
