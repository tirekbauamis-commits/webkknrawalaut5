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

try {
    $db=db();
    if ($_SERVER['REQUEST_METHOD']==='GET') {
        $rows=$db->query('SELECT id,week_number,title,description,DATE_FORMAT(activity_date,"%Y-%m-%d") AS activity_date,photo_path,video_url,notes FROM weekly_activities ORDER BY week_number,id')->fetch_all(MYSQLI_ASSOC);
        respond($rows);
    }

    if (empty($_SESSION['kkn_admin'])) respond(['error'=>'Login admin diperlukan.'],401);
    $csrf=(string)($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (empty($_SESSION['kkn_csrf']) || !hash_equals((string)$_SESSION['kkn_csrf'],$csrf)) respond(['error'=>'Token keamanan tidak cocok. Muat ulang halaman admin.'],403);

    if ($_SERVER['REQUEST_METHOD']==='DELETE') {
        $data=json_decode(file_get_contents('php://input'),true) ?: [];
        $id=filter_var($data['id'] ?? null,FILTER_VALIDATE_INT);
        if (!$id) respond(['error'=>'ID kegiatan tidak valid.'],422);
        $stmt=$db->prepare('DELETE FROM weekly_activities WHERE id=?');
        $stmt->bind_param('i',$id);$stmt->execute();
        respond(['ok'=>true]);
    }

    if ($_SERVER['REQUEST_METHOD']!=='POST') {
        header('Allow: GET, POST, DELETE');
        respond(['error'=>'Metode tidak didukung.'],405);
    }

    $id=filter_var($_POST['id'] ?? null,FILTER_VALIDATE_INT) ?: null;
    $week=filter_var($_POST['week_number'] ?? null,FILTER_VALIDATE_INT);
    $title=trim((string)($_POST['title'] ?? ''));
    $description=trim((string)($_POST['description'] ?? ''));
    $date=trim((string)($_POST['activity_date'] ?? ''));
    $video=trim((string)($_POST['video_url'] ?? ''));
    $notes=trim((string)($_POST['notes'] ?? ''));
    if (!$week || $week<1 || $week>99 || $title==='' || $description==='') respond(['error'=>'Minggu, judul, dan deskripsi wajib diisi.'],422);
    if ($date!=='' && !DateTime::createFromFormat('Y-m-d',$date)) respond(['error'=>'Format tanggal tidak valid.'],422);
    if ($video!=='' && filter_var($video,FILTER_VALIDATE_URL)===false) respond(['error'=>'Tautan video harus berupa URL yang valid.'],422);

    $photoPath=null;
    $file=$_FILES['photo'] ?? null;
    if ($file && $file['error']!==UPLOAD_ERR_NO_FILE) {
        if ($file['error']!==UPLOAD_ERR_OK || $file['size']>8*1024*1024) respond(['error'=>'Foto gagal diunggah atau lebih dari 8 MB.'],422);
        $mime=(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/avif'=>'avif'][$mime] ?? null;
        if (!$ext) respond(['error'=>'Foto harus JPG, PNG, WebP, atau AVIF.'],422);
        $dir=dirname(__DIR__).'/uploads';
        if (!is_dir($dir) && !mkdir($dir,0775,true)) respond(['error'=>'Folder upload tidak dapat dibuat.'],500);
        $filename='activity-'.bin2hex(random_bytes(8)).'.'.$ext;
        if (!move_uploaded_file($file['tmp_name'],$dir.'/'.$filename)) respond(['error'=>'Foto gagal disimpan.'],500);
        $photoPath='uploads/'.$filename;
    }

    if ($id) {
        if ($photoPath!==null) {
            $stmt=$db->prepare('UPDATE weekly_activities SET week_number=?,title=?,description=?,activity_date=NULLIF(?,""),photo_path=?,video_url=?,notes=? WHERE id=?');
            $stmt->bind_param('issssssi',$week,$title,$description,$date,$photoPath,$video,$notes,$id);
        } else {
            $stmt=$db->prepare('UPDATE weekly_activities SET week_number=?,title=?,description=?,activity_date=NULLIF(?,""),video_url=?,notes=? WHERE id=?');
            $stmt->bind_param('isssssi',$week,$title,$description,$date,$video,$notes,$id);
        }
        $stmt->execute();
    } else {
        $path=$photoPath ?? '';
        $stmt=$db->prepare('INSERT INTO weekly_activities (week_number,title,description,activity_date,photo_path,video_url,notes) VALUES (?,?,?,NULLIF(?,""),?,?,?)');
        $stmt->bind_param('issssss',$week,$title,$description,$date,$path,$video,$notes);
        $stmt->execute();
        $id=$db->insert_id;
    }
    respond(['ok'=>true,'id'=>$id]);
} catch (Throwable $e) {
    error_log($e->__toString());
    respond(['error'=>'Tidak dapat menyimpan kegiatan. Periksa konfigurasi database dan tabel weekly_activities.'],500);
}
