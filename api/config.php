<?php
declare(strict_types=1);

function db(): mysqli {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $localPath = __DIR__ . '/config.local.php';
    $local = is_file($localPath) ? require $localPath : [];
    if (!is_array($local)) $local = [];
    $host = (string)($local['host'] ?? (getenv('KKN_DB_HOST') ?: '127.0.0.1'));
    $user = (string)($local['user'] ?? (getenv('KKN_DB_USER') ?: 'root'));
    $pass = (string)($local['pass'] ?? (getenv('KKN_DB_PASS') ?: ''));
    $name = (string)($local['name'] ?? (getenv('KKN_DB_NAME') ?: 'kkn_plp_unila_2027'));
    $conn = new mysqli($host, $user, $pass, $name);
    $conn->set_charset('utf8mb4');
    return $conn;
}

function respond(array $data, int $status = 200): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
