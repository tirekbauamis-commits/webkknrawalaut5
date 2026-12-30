<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off','samesite'=>'Strict','path'=>'/']);
session_start();

try {
    $db = db();
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $rows = $db->query('SELECT id,name,role,photo,photo_position,photo_zoom,instagram,favorite_playlist_url,birth_info,bio FROM members ORDER BY id')->fetch_all(MYSQLI_ASSOC);
        $rows = array_map(static function (array $m): array {
            return ['id'=>(int)$m['id'],'name'=>$m['name'],'role'=>$m['role'],'photo'=>$m['photo'],'position'=>$m['photo_position'],'zoom'=>(float)$m['photo_zoom'],'instagram'=>$m['instagram'],'playlist'=>$m['favorite_playlist_url'],'birth'=>$m['birth_info'],'bio'=>$m['bio']];
        }, $rows);
        respond($rows);
    }

    if (in_array($_SERVER['REQUEST_METHOD'], ['PATCH','POST'], true)) {
        if (empty($_SESSION['kkn_admin'])) respond(['error'=>'Login admin diperlukan.'], 401);
        $csrf=(string)($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        if (empty($_SESSION['kkn_csrf']) || !hash_equals((string)$_SESSION['kkn_csrf'],$csrf)) respond(['error'=>'Token keamanan tidak cocok. Muat ulang halaman admin.'], 403);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'PATCH') {
        $data = json_decode(file_get_contents('php://input'), true) ?: [];
        $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id < 1 || $id > 11) respond(['error'=>'ID anggota tidak valid.'], 422);
        $allowed = ['name'=>'name','role'=>'role','position'=>'photo_position','zoom'=>'photo_zoom','instagram'=>'instagram','playlist'=>'favorite_playlist_url','birth'=>'birth_info','bio'=>'bio'];
        $sets = []; $values = []; $types = '';
        foreach ($allowed as $key=>$column) if (array_key_exists($key, $data)) {
            if ($key === 'zoom') {
                $zoom = filter_var($data[$key], FILTER_VALIDATE_FLOAT);
                if ($zoom === false || $zoom < 1 || $zoom > 2) respond(['error'=>'Zoom foto harus antara 100% dan 200%.'], 422);
                $sets[]="$column = ?"; $values[]=(float)$zoom; $types.='d';
            } else { $sets[]="$column = ?"; $values[]=(string)$data[$key]; $types.='s'; }
        }
        if (!$sets) respond(['error'=>'Tidak ada perubahan.'], 422);
        $values[]=$id; $types.='i';
        $stmt=$db->prepare('UPDATE members SET '.implode(', ', $sets).' WHERE id = ?');
        $stmt->bind_param($types, ...$values); $stmt->execute();
        respond(['ok'=>true]);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        $file = $_FILES['photo'] ?? null;
        if (!$id || $id < 1 || $id > 11 || !$file || $file['error'] !== UPLOAD_ERR_OK) respond(['error'=>'Unggahan foto tidak valid.'], 422);
        if ($file['size'] > 8 * 1024 * 1024) respond(['error'=>'Ukuran foto maksimal 8 MB.'], 422);
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $ext = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/avif'=>'avif'][$mime] ?? null;
        if (!$ext) respond(['error'=>'Gunakan foto JPG, PNG, WebP, atau AVIF.'], 422);
        $dir = dirname(__DIR__) . '/uploads';
        if (!is_dir($dir) && !mkdir($dir, 0775, true)) respond(['error'=>'Folder uploads tidak dapat dibuat.'], 500);
        $filename = 'member-' . $id . '-' . bin2hex(random_bytes(6)) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $filename)) respond(['error'=>'File gagal disimpan.'], 500);
        $path = 'uploads/' . $filename;
        $stmt = $db->prepare('UPDATE members SET photo = ? WHERE id = ?');
        $stmt->bind_param('si', $path, $id); $stmt->execute();
        respond(['ok'=>true,'photo'=>$path]);
    }

    header('Allow: GET, PATCH, POST');
    respond(['error'=>'Metode tidak didukung.'], 405);
} catch (Throwable $e) {
    error_log($e->__toString());
    respond(['error'=>'Tidak dapat mengakses database. Periksa api/config.local.php dan pastikan database/schema.sql sudah diimpor.'], 500);
}
