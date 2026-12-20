<h1>Управление магазином</h1>
<div class="panel">
    <span>Администратор · <?= e($_SESSION['admin']) ?></span>
    <a href="/admin/add_item_to_catalog">Добавить книгу</a>
    <a href="/admin/orders">Посмотреть заказы</a>
    <a href="/admin/create_user">Добавить администратора</a>
    <form method="post" action="/admin/logout"><?= csrf() ?><button>Выйти</button></form>
</div>
