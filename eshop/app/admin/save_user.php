<?php
$user = new User(Cleaner::str('login', 40), Cleaner::password(), Cleaner::email());
Eshop::userAdd($user);
redirect('/admin', 'Администратор добавлен.');
