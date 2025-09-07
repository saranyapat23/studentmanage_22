<?php

if (session_status() === PHP_SESSION_NONE) {
    session_name('STUMANSESS');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => $_SERVER['HTTP_HOST'],
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

$doc = rtrim(str_replace('\\','/', realpath($_SERVER['DOCUMENT_ROOT'])), '/');
$root = rtrim(str_replace('\\','/', realpath(__DIR__)), '/');
$BASE = str_replace($doc, '', $root);

if (empty($_SESSION['user_id'])) {
    $redirect = urlencode($_SERVER['REQUEST_URI'] ?? '/');
    header("Location: {$BASE}/login_insecure.php?redirect={$redirect}");
    exit;
}