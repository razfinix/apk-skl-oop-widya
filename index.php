<?php

use App\Models\User;
use App\Models\Siswa;
use App\Models\Akademik;
use App\Models\Surat;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\SiswaController;
use App\Controllers\NilaiController;
use App\Controllers\SuratController;
use App\Controllers\PengaturanController;
use App\Controllers\UserController;
use App\Controllers\LandingController;

define('BASE_PATH', __DIR__);
define('VIEW_PATH', BASE_PATH . '/views/');
define('APP_NAME', 'SKL Widya Paket 4');
define('APP_DEBUG', true);
require BASE_PATH . '/vendor/autoload.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$conn = require BASE_PATH . '/koneksi.php';
function e($v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function verifyCsrfToken(string $t): void
{
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $t)) {
        http_response_code(419);
        exit('Token keamanan tidak valid. Muat ulang halaman.');
    }
}
function requirePost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Metode tidak diizinkan.');
    }
}
function requireLogin(): void
{
    if (empty($_SESSION['auth'])) {
        header('Location: index.php?module=auth&action=login');
        exit;
    }
}
function isSiswa(): bool
{
    return ($_SESSION['auth']['role'] ?? '') === 'siswa';
}
function requireRole(array $roles): void
{
    requireLogin();
    if (!in_array($_SESSION['auth']['role'], $roles, true)) {
        http_response_code(403);
        exit('403 - Anda tidak memiliki hak akses.');
    }
}
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function getFlash(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}
$models = [User::class => new User($conn), Siswa::class => new Siswa($conn), Akademik::class => new Akademik($conn), Surat::class => new Surat($conn)];
$map = [
    'landing' => [LandingController::class, 'index'],
    'auth' => [AuthController::class, $_GET['action'] ?? 'login'],
    'dashboard' => [DashboardController::class, 'index'],
    'siswa' => [SiswaController::class, $_GET['action'] ?? (isSiswa() ? 'portal' : 'index')],
    'nilai' => [NilaiController::class, $_GET['action'] ?? 'index'],
    'skl' => [SuratController::class, $_GET['action'] ?? 'index'],
    'pengaturan' => [PengaturanController::class, $_GET['action'] ?? 'index'],
    'user' => [UserController::class, $_GET['action'] ?? 'index']
];
$module = $_GET['module'] ?? (empty($_SESSION['auth']) ? 'landing' : 'dashboard');
if ($module === 'auth' && ($_GET['action'] ?? '') === 'logout') {
    $c = new AuthController($models[User::class]);
    $c->logout();
}
if (!isset($map[$module])) {
    http_response_code(404);
    require VIEW_PATH . 'errors/404.php';
    exit;
}
[$class, $method] = $map[$module];
$deps = [
    AuthController::class => [User::class],
    DashboardController::class => [Siswa::class, Surat::class],
    SiswaController::class => [Siswa::class, Akademik::class, Surat::class, User::class],
    NilaiController::class => [Siswa::class, Akademik::class],
    SuratController::class => [Surat::class, Siswa::class, Akademik::class],
    PengaturanController::class => [Akademik::class],
    UserController::class => [User::class],
    LandingController::class => []
];
try {
    $args = [];
    foreach ($deps[$class] as $m) $args[] = $models[$m];
    $controller = new $class(...$args);
    if (!method_exists($controller, $method)) {
        http_response_code(404);
        require VIEW_PATH . 'errors/404.php';
        exit;
    }
    $controller->$method();
} catch (Throwable $ex) {
    http_response_code(500);
    if (APP_DEBUG) {
        echo '<h2>Kesalahan aplikasi</h2><pre>' . e($ex->getMessage()) . '</pre>';
    } else require VIEW_PATH . 'errors/500.php';
}
