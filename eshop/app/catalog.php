<?php $books = Eshop::getItemsFromCatalog(); ?>
<h1>Каталог книг</h1>
<div class="books">
<?php foreach ($books as $book): ?>
    <article class="book">
        <div class="cover color<?= $book->id % 6 ?>">
            <span><?= e($book->author) ?></span>
            <strong><?= e($book->title) ?></strong>
            <i aria-hidden="true"></i><small>Переплёт &nbsp; / &nbsp; <?= $book->pubyear ?></small>
        </div>
        <div class="bookRow">
            <b><?= money($book->totalCents()) ?></b>
            <form method="post" action="/add_item_to_basket">
                <?= csrf() ?><input type="hidden" name="id" value="<?= $book->id ?>">
                <button>В корзину</button>
            </form>
        </div>
    </article>
<?php endforeach; ?>
</div>
