<?php
// public/index.php — barcha so'rovlar uchun yagona kirish nuqtasi (§5.2). Server document_root shu katalogga yo'naltiriladi.
declare(strict_types=1);
if (PHP_SAPI === 'cli-server') { // php -S uchun: mavjud statik fayl (css/js) to'g'ridan-to'g'ri beriladi
    $f = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($f) && preg_match('#\.(css|js|png|jpg|svg|ico|txt)$#', $f)) return false;
}
ini_set('upload_max_filesize', '21M'); ini_set('post_max_size', '22M'); ini_set('max_file_uploads', '5');
session_start([
    'cookie_httponly' => true, 'cookie_samesite' => 'Lax',
    'cookie_secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
]);
$root = __DIR__ . '/..';
$CFG = require $root . '/config/config.php';
ini_set('display_errors', $CFG['debug'] ? '1' : '0');
require $root . '/app/Core/helpers.php';
foreach (glob($root . '/app/Core/*.php') as $f) { if (!strstr($f, 'helpers')) require_once $f; }
foreach (glob($root . '/app/Models/*.php') as $f) require_once $f;
foreach (glob($root . '/app/Controllers/*.php') as $f) require_once $f;
$PDO = Database::pdo($CFG);

$r = new Router();
$r->add('GET', '/', [HomeController::class, 'index']);
$r->add('GET', '/haqimizda', [HomeController::class, 'about']);
$r->add('GET', '/maqolalar/yangi', [ArticleController::class, 'create']);
$r->add('GET', '/maqolalar', [ArticleController::class, 'index']);
$r->add('POST', '/maqolalar', [ArticleController::class, 'store']);
$r->add('GET', '/maqolalar/{id}/tahrirlash', [ArticleController::class, 'edit']);
$r->add('POST', '/maqolalar/{id}/yangilash', [ArticleController::class, 'update']);
$r->add('POST', '/maqolalar/{id}/ochirish', [ArticleController::class, 'destroy']);
$r->add('POST', '/maqolalar/{id}/holat', [ArticleController::class, 'changeStatus']);
$r->add('GET', '/maqola/{slug}', [ArticleController::class, 'show']);
$r->add('GET', '/eksport/maqolalar.csv', [ArticleController::class, 'exportCsv']);
$r->add('GET', '/yonalishlar/yangi', [CategoryController::class, 'create']);
$r->add('GET', '/yonalishlar', [CategoryController::class, 'index']);
$r->add('POST', '/yonalishlar', [CategoryController::class, 'store']);
$r->add('GET', '/yonalishlar/{id}/tahrirlash', [CategoryController::class, 'edit']);
$r->add('POST', '/yonalishlar/{id}/yangilash', [CategoryController::class, 'update']);
$r->add('POST', '/yonalishlar/{id}/ochirish', [CategoryController::class, 'destroy']);
$r->add('GET', '/taqrizlar/yangi', [ReviewController::class, 'create']);
$r->add('GET', '/taqrizlar', [ReviewController::class, 'index']);
$r->add('POST', '/taqrizlar', [ReviewController::class, 'store']);
$r->add('POST', '/taqrizlar/{id}/ochirish', [ReviewController::class, 'destroy']);
$r->add('GET', '/versiyalar', [VersionController::class, 'index']);
$r->add('GET', '/versiya/{id}', [VersionController::class, 'show']);
$r->add('POST', '/versiyalar', [VersionController::class, 'store']);
$r->add('GET', '/kirish', [AuthController::class, 'loginForm']);
$r->add('POST', '/kirish', [AuthController::class, 'login']);
$r->add('GET', '/royxatdan-otish', [AuthController::class, 'registerForm']);
$r->add('POST', '/royxatdan-otish', [AuthController::class, 'register']);
$r->add('POST', '/chiqish', [AuthController::class, 'logout']);
$r->add('GET', '/boshqaruv', [AdminController::class, 'dashboard']);
$r->add('GET', '/boshqaruv/foydalanuvchilar', [AdminController::class, 'users']);
$r->add('POST', '/boshqaruv/foydalanuvchilar/{id}/rol', [AdminController::class, 'updateUser']);
$r->add('POST', '/boshqaruv/foydalanuvchilar/{id}/holat', [AdminController::class, 'toggleUser']);
$r->add('GET', '/boshqaruv/xabarlar', [AdminController::class, 'contacts']);
$r->add('POST', '/boshqaruv/xabarlar/{id}/oqildi', [AdminController::class, 'readContact']);
$r->add('POST', '/boshqaruv/xabarlar/{id}/ochirish', [AdminController::class, 'deleteContact']);
$r->add('GET', '/aloqa', [ContactController::class, 'index']);
$r->add('POST', '/aloqa', [ContactController::class, 'store']);
$r->add('GET', '/fayllar', [FileController::class, 'index']);
$r->add('POST', '/fayllar/yuklash', [FileController::class, 'upload']);
$r->add('POST', '/fayllar/{id}/almashtirish', [FileController::class, 'replace']);
$r->add('POST', '/fayllar/{id}/ochirish', [FileController::class, 'destroy']);
$r->add('GET', '/fayl/{id}', [FileController::class, 'download']);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if ($path !== '/' && str_ends_with($path, '/')) $path = rtrim($path, '/');
$r->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $path);
