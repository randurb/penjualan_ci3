<?php
// router.php - Router script untuk PHP built-in development server
// Handles CodeIgniter routing dengan PHP development server

$requested_resource = $_SERVER["REQUEST_URI"];

// Skip untuk file/folder yang benar-benar ada
if (strpos($requested_resource, '.') !== false) {
    // File dengan extension
    if (is_file(__DIR__ . $requested_resource)) {
        return false;
    }
}

// Routing untuk CodeIgniter
if ($requested_resource !== '/' && file_exists(__DIR__ . $requested_resource)) {
    return false;
}

// Pass semua request ke index.php
require_once __DIR__ . '/index.php';
