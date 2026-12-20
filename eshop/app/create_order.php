<h1>Оформление заказа</h1>
<form class="panel" action="/save_order" method="post">
    <?= csrf() ?>
    <input type="hidden" name="order_id" value="<?= e(Basket::id()) ?>">
    <label>Имя и фамилия<input name="customer" autocomplete="name" maxlength="120" required></label>
    <label>Электронная почта<input type="email" name="email" autocomplete="email" maxlength="190" required></label>
    <label>Телефон<input name="phone" type="tel" autocomplete="tel" maxlength="35" required></label>
    <label>Адрес доставки<input name="address" autocomplete="street-address" maxlength="350" required></label>
    <button>Заказать на <?= money(total(Eshop::getItemsFromBasket())) ?></button>
    <a href="/basket">Вернуться в корзину</a>
</form>
