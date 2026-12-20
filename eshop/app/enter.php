<h1>Вход в управление</h1>
<form class="panel" action="/login" method="post">
    <?= csrf() ?>
    <label>Логин<input name="login" autocomplete="username" maxlength="40" required></label>
    <label>Пароль<input type="password" name="password" autocomplete="current-password" required></label>
    <button>Войти</button>
</form>
