<?php
declare(strict_types=1);
require __DIR__ . '/../grandma/dialog.php';
require __DIR__ . '/../captcha/challenge.php';
require __DIR__ . '/../eshop/core/Basket.class.php';

$count = 0;
function check(bool $ok, string $case): void {
    global $count;
    if (!$ok) throw new RuntimeException($case);
    ++$count;
}
$d = new Dialogue();
check($d->reply('Вопрос?') === 'АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!', 'Тихая фраза');
check(preg_match('/^НЕТ, НИ РАЗУ С (19[34][0-9]|1950) ГОДА!$/u', $d->reply('Что?!')) === 1, 'Диапазон лет');
$d->reply('ПОКА!');
$d->reply('ПОКА!');
$d->reply('ПОКА! ПОКА! ПОКА!');
check(!$d->finished(), 'Прощание в одной строке');
$d->reply('пока!');
$d->reply('Пока!');
check(!$d->finished(), 'Сброс серии');
check($d->reply('ПОКА!') === 'ДО СВИДАНИЯ, МИЛЫЙ!' && $d->finished(), 'Три отдельных прощания');
check((new Dialogue(1))->reply('пока!') === 'ДО СВИДАНИЯ, МИЛЫЙ!', 'Простой режим');
$code = newChallenge();
check(strlen($code) === 5, 'Длина кода');
$session = ['captcha' => 'ABCD7', 'issued' => time()];
check(checkChallenge($session, 'abcd7'), 'Верное значение');
check(!checkChallenge($session, 'abcd7'), 'Однократность');
$session = ['captcha' => '12345', 'issued' => time() - 310];
check(!checkChallenge($session, '12345'), 'Истёкшее время');
$session = ['captcha' => '12345', 'issued' => time()];
check(!checkChallenge($session, 'FFFFF'), 'Неверный ввод');
$_COOKIE['eshop'] = '{"order-id":"broken"}';
check(!Basket::read(), 'Повреждённая корзина');
$_COOKIE['eshop'] = json_encode(['order-id'=>str_repeat('b',32), 1=>-4]);
check(!Basket::read(), 'Недопустимое количество');
Basket::create();
Basket::add(3);
Basket::add(3);
Basket::remove(3,true);
check(Basket::items() === [3=>1], 'Изменение количества');
Basket::remove(3);
check(Basket::items() === [], 'Удаление позиции');
echo "Проверок пройдено: $count", PHP_EOL;
