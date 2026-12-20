<?php
declare(strict_types=1);

$pages = [
    '/catalog' => ['catalog', 'Каталог'],
    '/basket' => ['basket', 'Корзина'],
    '/create_order' => ['create_order', 'Оформление заказа'],
    '/enter' => ['enter', 'Вход'],
    '/admin' => ['admin/admin', 'Управление магазином'],
    '/admin/add_item_to_catalog' => ['admin/add_item_to_catalog', 'Добавить книгу'],
    '/admin/create_user' => ['admin/create_user', 'Новый администратор'],
    '/admin/orders' => ['admin/orders', 'Заказы'],
];
$actions = [
    '/add_item_to_basket' => '/catalog',
    '/remove_item_from_basket' => '/basket',
    '/save_order' => '/create_order',
    '/login' => '/enter',
    '/admin/save_item_to_catalog' => '/admin/add_item_to_catalog',
    '/admin/save_user' => '/admin/create_user',
    '/admin/logout' => '/admin',
];

if ($path === '/' || $path === '/index.php') redirect('/catalog');
if (isset($actions[$path])) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit('Для этого действия нужен POST-запрос.');
    }
    try {
        require APP_DIR . ltrim($path, '/') . '.php';
    } catch (DomainException $err) {
        redirect($actions[$path], $err->getMessage(), true);
    }
    exit;
}
if (!isset($pages[$path])) http_response_code(404);
[$view, $title] = $pages[$path] ?? ['404', 'Страница не найдена'];
if ($path === '/create_order' && !Basket::items()) redirect('/basket');
require APP_DIR . '__header.php';
require APP_DIR . $view . '.php';
require APP_DIR . '__footer.php';
