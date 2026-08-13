<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

function e(?string $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function url(string $path=''): string { return rtrim(BASE_URL,'/') . '/' . ltrim($path,'/'); }
function redirect(string $path): never { header('Location: '.url($path)); exit; }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="'.e(csrf_token()).'">'; }
function verify_csrf(): void { if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(419); exit('Invalid security token. Please go back and try again.'); } }
function is_logged_in(): bool { return !empty($_SESSION['user_id']); }
function current_user(): ?array {
    global $pdo; static $u = false;
    if ($u !== false) return $u;
    if (!is_logged_in()) return $u = null;
    $s=$pdo->prepare('SELECT * FROM users WHERE id=?'); $s->execute([$_SESSION['user_id']]); return $u=$s->fetch() ?: null;
}
function require_login(): void { if (!is_logged_in()) redirect('login.php?next='.rawurlencode($_SERVER['REQUEST_URI'] ?? 'index.php')); }
function require_role(array $roles): void { require_login(); $u=current_user(); if (!$u || !in_array($u['role'],$roles,true)) { http_response_code(403); exit('Access denied.'); } }
function flash(string $type,string $message): void { $_SESSION['flash'][]=[$type,$message]; }
function get_flashes(): array { $f=$_SESSION['flash']??[]; unset($_SESSION['flash']); return $f; }
function record_login(?int $userId): void {
    global $pdo;
    $s=$pdo->prepare('INSERT INTO connection_history(user_id,ip_address,user_agent) VALUES(?,?,?)');
    $s->execute([$userId, $_SERVER['REMOTE_ADDR'] ?? 'unknown', substr($_SERVER['HTTP_USER_AGENT'] ?? '',0,255)]);
}
function upload_image(string $field): ?string {
    if (empty($_FILES[$field]['name'])) return null;
    $f=$_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > MAX_IMAGE_SIZE) throw new RuntimeException('Image is missing, too large, or invalid. Maximum size is 4 MB.');
    $info=@getimagesize($f['tmp_name']);
    if (!$info) throw new RuntimeException('Only real image files are allowed.');
    $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    if (!isset($allowed[$info['mime']])) throw new RuntimeException('Allowed image types: JPG, PNG, WEBP.');
    $name=bin2hex(random_bytes(18)).'.'.$allowed[$info['mime']];
    if (!move_uploaded_file($f['tmp_name'],UPLOAD_DIR.$name)) throw new RuntimeException('Could not save the image.');
    return 'uploads/'.$name;
}
function unread_count(): int { global $pdo; if (!is_logged_in()) return 0; $s=$pdo->prepare('SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0'); $s->execute([$_SESSION['user_id']]); return (int)$s->fetchColumn(); }
