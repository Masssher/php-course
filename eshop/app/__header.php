<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> · Переплёт</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<header><div class="wrap bar">
    <a href="/catalog" class="brand"><span aria-hidden="true">◩</span> Переплёт</a>
    <nav>
        <a href="/catalog">Каталог</a>
        <a href="/admin"><?= Eshop::isAdmin() ? 'Управление' : 'Вход' ?></a>
        <a class="pill" href="/basket">Корзина <b><?= array_sum(Basket::items()) ?></b></a>
    </nav>
</div></header>
<main class="wrap">
<?php if (isset($_SESSION['flash'])):
    [$message, $error] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
    <p role="status" class="flash <?= $error ? 'bad' : '' ?>"><?= e($message) ?></p>
<?php endif; ?>
