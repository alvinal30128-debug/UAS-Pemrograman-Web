<?php
session_start();
define('BASE', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));
spl_autoload_register(fn($c) => require __DIR__ . "/class/$c.php");

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES); }
function redirect($p) { header('Location: ' . BASE . $p); exit; }
function csrf() { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function view($file, $data = []) {
    extract($data);
    require __DIR__ . '/template/header.php';
    require __DIR__ . "/module/$file.php";
    require __DIR__ . '/template/footer.php';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals(csrf(), $_POST['csrf'] ?? '')) {
    http_response_code(419); exit('Sesi tidak valid, muat ulang halaman.');
}

$db = new Database(require __DIR__ . '/config.php');
$auth = new Auth($db);
$artikel = new Article($db);

$r = new Router();
$r->add('/', 'home/index');
$r->add('/baca/(\d+)', 'home/baca');
$r->add('/login', 'auth/login');
$r->add('/register', 'auth/register');
$r->add('/logout', 'auth/logout');
$r->add('/admin', 'artikel/index', 'admin');
$r->add('/admin/tambah', 'artikel/form', 'admin');
$r->add('/admin/ubah/(\d+)', 'artikel/form', 'admin');
$r->add('/admin/hapus/(\d+)', 'artikel/hapus', 'admin');

$path = substr(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), strlen(BASE)) ?: '/';
[$module, $role, $params] = $r->match($path) ?? [null, null, []];
if (!$module) { http_response_code(404); view('home/pesan', ['pesan'=>'404 - Halaman tidak ditemukan']); exit; }
if ($role) $auth->require($role);
require __DIR__ . "/module/$module.php";
