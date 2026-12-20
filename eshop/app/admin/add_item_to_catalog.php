<h1>Новая книга</h1>
<form class="panel" method="post" action="/admin/save_item_to_catalog">
    <?= csrf() ?>
    <label>Название<input name="title" maxlength="180" required></label>
    <label>Автор<input name="author" maxlength="140" required></label>
    <label>Год издания<input name="pubyear" type="number" min="1000" max="<?= date('Y') ?>" required></label>
    <label>Цена в рублях<input type="number" name="price" min="0.01" max="99999999.99" step="0.01" required></label>
    <button>Добавить</button><a href="/admin">К управлению</a>
</form>
