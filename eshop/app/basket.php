<?php $items = Eshop::getItemsFromBasket(); ?>
<h1>Корзина</h1>
<?php if (!$items): ?>
    <p>Корзина пока пуста.</p><a class="button" href="/catalog">Выбрать книги</a>
<?php else: ?>
    <?php foreach ($items as $book): ?>
    <article class="line">
        <div><h2><?= e($book->title) ?></h2><?= e($book->author) ?> · <?= $book->pubyear ?></div>
        <form method="post" action="/remove_item_from_basket" class="counter">
            <?= csrf() ?><input type="hidden" name="id" value="<?= $book->id ?>">
            <button name="one" aria-label="Уменьшить">−</button>
            <b><?= $book->quantity ?></b>
            <button formaction="/add_item_to_basket" name="return" value="basket" aria-label="Увеличить">+</button>
            <button class="remove">Удалить</button>
        </form>
        <b><?= money($book->totalCents()) ?></b>
    </article>
    <?php endforeach; ?>
    <div class="end"><strong>Итого <?= money(total($items)) ?></strong>
        <a class="button" href="/create_order">Оформить заказ</a>
    </div>
<?php endif; ?>
