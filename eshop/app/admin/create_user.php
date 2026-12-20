<h1>Новый администратор</h1>
<form class="panel" method="post" action="/admin/save_user">
    <?= csrf() ?>
    <label>Логин<input name="login" pattern="[a-zA-Z0-9_.\-]{3,40}" required></label>
    <label>Пароль от 10 символов<input name="password" type="password" autocomplete="new-password" minlength="10" required></label>
    <label>Электронная почта<input name="email" type="email" maxlength="190" required></label>
    <button>Создать</button><a href="/admin">К управлению</a>
</form>
