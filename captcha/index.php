<?php
declare(strict_types=1);
require_once __DIR__ . '/challenge.php';
session_start();
header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $answer = $_POST['answer'] ?? '';
    $_SESSION['result'] = checkChallenge($_SESSION, is_string($answer) ? $answer : '');
    header('Location: index.php', true, 303);
    exit;
}
$result = $_SESSION['result'] ?? null;
unset($_SESSION['result'], $_SESSION['captcha'], $_SESSION['issued']);
session_write_close();
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Проверка кода · CAPTCHA</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
  <div class="label">PHP &nbsp; / &nbsp; 02</div>
  <h1>Проверка кода</h1>
  <p>Введите пять символов с картинки. Регистр букв не важен. Код действует пять минут.</p>
  <?php if ($result !== null): ?>
    <p role="status" class="<?= $result ? 'correct' : 'wrong' ?>">
      <?= $result ? 'Верно! Проверка пройдена.' : 'Код неверен или устарел. Попробуйте ещё раз.' ?>
    </p>
  <?php endif; ?>
  <?php if (extension_loaded('gd')): ?>
    <form method="post" action="index.php">
      <div class="row">
        <img src="image.php?v=<?= bin2hex(random_bytes(6)) ?>" width="210" height="39" alt="Изображение проверочного кода">
        <a href="index.php" aria-label="Обновить картинку" title="Обновить картинку">↻</a>
      </div>
      <label for="answer">Код с картинки</label>
      <input type="text" name="answer" id="answer" autocomplete="off" autocapitalize="characters" maxlength="5" minlength="5" required>
      <button>Проверить</button>
    </form>
  <?php else: ?>
    <p class="wrong">Для создания картинки включите расширение GD в настройках PHP.</p>
  <?php endif; ?>
</main>
</body>
</html>
