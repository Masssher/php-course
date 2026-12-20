<?php
Eshop::removeItemFromBasket(Cleaner::uint('id'), isset($_POST['one']));
redirect('/basket');
