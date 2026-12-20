<?php
declare(strict_types=1);

// Роутер встроенного сервера PHP отдаёт напрямую только таблицу стилей.
if (PHP_SAPI === 'cli-server' && parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) === '/css/style.css') {
    header('Content-Type: text/css; charset=utf-8');
    readfile(__DIR__ . '/css/style.css');
    return;
}
header('Content-Type: text/html; charset=utf-8');
header('X-Content-Type-Options: nosniff');
try {
    require __DIR__ . '/core/init.php';
    require APP_DIR . '__router.php';
} catch (Throwable $err) {
    error_log($err->getMessage());
    http_response_code(500);
    echo 'Не удалось выполнить запрос. Проверьте подключение к базе eshop и импорт core/eshop.sql.';
}
