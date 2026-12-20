<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') exit;
require_once __DIR__ . '/core/init.php';

$login = $argv[1] ?? 'admin';
$email = $argv[2] ?? 'admin@example.test';
$pass = bin2hex(random_bytes(10));
try {
    Eshop::userAdd(new User($login, $pass, $email));
    echo "Логин: $login\nПароль: $pass\nСохраните его. Повторно пароль не выводится.\n";
} catch (DomainException $err) {
    fwrite(STDERR, $err->getMessage() . PHP_EOL);
    exit(1);
}
