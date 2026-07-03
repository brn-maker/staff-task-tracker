<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/upload.php';

checkSessionTimeout();
requireLogin();

$file = $_GET['file'] ?? null;

if (!$file) {
    http_response_code(400);
    die('File not specified');
}

downloadFile($file);
