<?php
Eshop::addItemToBasket(Cleaner::uint('id'));
redirect(($_POST['return'] ?? '') === 'basket' ? '/basket' : '/catalog', 'Книга добавлена в корзину.');
