<?php
$phone = Cleaner::str('phone', 35);
if (!preg_match('/^\+?[\d\s()\-]+$/D', $phone) || !preg_match('/^\d{7,15}$/', preg_replace('/\D/', '', $phone))) {
    throw new DomainException('Укажите телефон, содержащий от 7 до 15 цифр.');
}
$order = new Order(Cleaner::str('customer', 120), Cleaner::email(), $phone,
    Cleaner::str('address', 350), Cleaner::str('order_id', 32), '', Eshop::getItemsFromBasket());
Eshop::saveOrder($order);
redirect('/catalog', 'Заказ № ' . strtoupper(substr($order->id, 0, 8)) . ' оформлен. Спасибо!');
