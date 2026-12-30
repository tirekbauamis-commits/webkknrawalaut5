<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Strict',
    'path' => '/',
]);
session_start();

function admin_password(): string {
    $local = __DIR__ . '/admin-config.local.php';
    if (is_file($local)) {
        $value = require $local;
        if (is_string($value) && $value !== '' && $value !== 'CHANGE-THIS-TO-A-LONG-UNIQUE-PASSWORD') return $value;
    }
    return (string)(getenv('KKN_ADMIN_PASSWORD') ?: '');
}

$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'GET') {
    $configured = admin_password() !== '';
    if (empty($_SESSION['kkn_admin']) || !$configured) respond(['authenticated'=>false,'configured'=>$configured]);
    $_SESSION['kkn_csrf'] ??= bin2hex(random_bytes(32));
    respond(['authenticated'=>true,'csrf'=>$_SESSION['kkn_csrf']]);
}

if ($method !== 'POST') {
    header('Allow: GET, POST');
    respond(['error'=>'Metode tidak didukung.'],405);
}

$data = json_decode(file_get_contents('php://input'),true) ?: [];
if (($data['action'] ?? '') === 'login') {
    $password = admin_password();
    if ($password === '') respond(['error'=>'Password admin belum disetel. Buat api/admin-config.local.php dari contoh yang tersedia.'],503);
    if (!hash_equals($password,(string)($data['password'] ?? ''))) respond(['error'=>'Password tidak cocok.'],401);
    session_regenerate_id(true);
    $_SESSION['kkn_admin']=true;
    $_SESSION['kkn_csrf']=bin2hex(random_bytes(32));
    respond(['ok'=>true,'csrf'=>$_SESSION['kkn_csrf']]);
}

if (($data['action'] ?? '') === 'logout') {
    $_SESSION=[];
    session_destroy();
    respond(['ok'=>true]);
}

respond(['error'=>'Permintaan tidak dikenal.'],400);
