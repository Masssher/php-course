<?php
$price = str_replace(',', '.', Cleaner::str('price', 11));
$year = Cleaner::uint('pubyear');
if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/D', $price) || (float)$price <= 0) {
    throw new DomainException('Цена должна быть положительным числом, максимум две цифры после запятой.');
}
if ($year < 1000 || $year > (int)date('Y')) throw new DomainException('Проверьте год издания.');
$book = new Book(Cleaner::str('title', 180), Cleaner::str('author', 140), $price, $year);
Eshop::addItemToCatalog($book);
redirect('/admin/add_item_to_catalog', 'Книга добавлена в каталог.');
