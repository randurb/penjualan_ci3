<?php
// Router untuk PHP Built-in Server
// Menangani URL rewriting seperti .htaccess

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Jika file fisik ada, serve langsung
if ($uri !== '/' && file_exists(__DIR__ . $uri)) {
    return false;
}

// Semua request lainnya diarahkan ke index.php
$_SERVER['SCRIPT_NAME'] = '/index.php';
require __DIR__ . '/index.php';
