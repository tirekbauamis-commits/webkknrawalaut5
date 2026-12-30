<?php
declare(strict_types=1);
$page=__DIR__.'/dist/admin.html';
if (is_file($page)) { readfile($page); exit; }
http_response_code(503);
header('Content-Type: text/plain; charset=utf-8');
echo 'Admin belum dibangun. Jalankan npm.cmd run build.';
