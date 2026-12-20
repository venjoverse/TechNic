<?php

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
date_default_timezone_set('Asia/Manila');
// XAMPP defaults. Change these on a hosted server.
$db = new PDO('mysql:host=localhost;dbname=clinet;charset=utf8mb4', 'root', '', [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);

require __DIR__ . '/includes/schema.php';
upgrade_schema($db);

$base = rtrim(preg_replace('#/(pages|actions)$#', '', str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']))), '/') . '/';
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

function q($sql, $p = [])
{
    global $db;
    $s = $db->prepare($sql);
    $s->execute($p);
    return $s;
}
function e($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES);
}
function post($k)
{
    return trim((string)($_POST[$k] ?? ''));
}
function go($to, $msg = '')
{
    global $base;
    if ($msg) {
        $_SESSION['flash'] = $msg;
    } header("Location: $base$to");
    exit;
}
function user()
{
    static $u = null;
    if (!$u && isset($_SESSION['uid'])) {
        $u = q('SELECT * FROM users WHERE id=?', [$_SESSION['uid']])->fetch();
    } return $u;
}
function is_staff()
{
    return user() && user()['role'] === 'admin';
}
function require_login()
{
    if (!user()) {
        go('index.php', 'Log in to continue.');
    }
}
function require_staff()
{
    if (!is_staff()) {
        go('dashboard.php', 'Clinic staff only.');
    }
}
function token()
{
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
// A one-button form
function button($file, $do, $label, $id = '', $confirm = '', $class = '')
{
    return '<form method="post" action="actions/' . $file . '.php"' . ($confirm ? ' data-confirm="' . e($confirm) . '"' : '') . '>' . token()
      . '<input type="hidden" name="do" value="' . $do . '"><input type="hidden" name="id" value="' . e($id) . '"><button class="mini ' . $class . '">' . $label . '</button></form>';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'], post('csrf'))) {
    go('dashboard.php', 'Your session expired. Try again.');
}

// Saves an uploaded JPG, PNG or WEBP (max 2 MB). Returns its path, or '' if no file was chosen.
function save_image($field, $back)
{
    $f = $_FILES[$field] ?? null;
    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) {
        return '';
    }
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    $info = $f['error'] === UPLOAD_ERR_OK ? @getimagesize($f['tmp_name']) : false;
    if (!$info || !isset($types[$info[2]]) || $f['size'] > 2 * 1024 * 1024) {
        go($back, 'Choose a JPG, PNG or WEBP image under 2 MB.');
    }
    $path = 'uploads/' . bin2hex(random_bytes(12)) . '.' . $types[$info[2]];
    if (!move_uploaded_file($f['tmp_name'], __DIR__ . '/' . $path)) {
        go($back, 'The image could not be saved.');
    }
    return $path;
}
function role()
{
    return user()['role'] ?? '';
}

// Default pictures were exported as .jpg in the database but are shipped as .svg
function image_url($path)
{
    return preg_replace('#^(images/[md]\d)\.jpg$#', '$1.svg', (string)$path);
}
