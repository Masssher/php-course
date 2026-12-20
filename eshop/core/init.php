<?php
declare(strict_types=1);

const CORE_DIR = __DIR__ . '/';
const APP_DIR = __DIR__ . '/../app/';
const ADMIN_DIR = APP_DIR . 'admin/';
spl_autoload_register(static function (string $class): void {
    $file = CORE_DIR . $class . '.class.php';
    if (is_file($file)) require_once $file;
});

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function money(int $cents): string
{
    return number_format($cents / 100, $cents % 100 ? 2 : 0, ',', ' ') . ' ₽';
}

function total(array $books): int
{
    return array_sum(array_map(static fn(Book $book) => $book->totalCents(), $books));
}

function csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function redirect(string $path, string $message = '', bool $error = false): never
{
    if ($message !== '') $_SESSION['flash'] = [$message, $error];
    header('Location: ' . $path, true, 303);
    exit;
}

define('DB', [
    'HOST' => getenv('DB_HOST') ?: '127.0.0.1',
    'PORT' => (int)(getenv('DB_PORT') ?: 3306),
    'NAME' => getenv('DB_NAME') ?: 'eshop',
    'USER' => getenv('DB_USER') ?: 'root',
    'PASS' => getenv('DB_PASS') === false ? '' : getenv('DB_PASS'),
]);
Eshop::init(DB);
if (PHP_SAPI === 'cli') return;

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
$_SESSION['csrf'] ??= bin2hex(random_bytes(24));
Basket::init();
$path = rtrim((string)parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') ?: '/';
if (($path === '/admin' || str_starts_with($path, '/admin/')) && !Eshop::isAdmin()) {
    redirect('/enter', 'Войдите, чтобы открыть управление магазином.');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && (!is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['csrf'], $_POST['csrf']))) {
    http_response_code(403);
    exit('Сессия устарела. Обновите страницу и повторите действие.');
}
