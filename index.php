<?php
declare(strict_types=1);
$index = __DIR__ . '/dist/index.html';
if (is_file($index)) { readfile($index); exit; }
http_response_code(503);
header('Content-Type: text/plain; charset=utf-8');
echo "Frontend belum dibangun. Jalankan npm install lalu npm run build.";
