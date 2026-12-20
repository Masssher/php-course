<?php
declare(strict_types=1);

require_once __DIR__ . '/dialog.php';
if (PHP_SAPI !== 'cli') {
    http_response_code(400);
    exit('Запустите программу из терминала командой php grandma/index.php');
}

$grandma = new Dialogue(in_array('--simple', $argv, true) ? 1 : 3);
echo 'ЧЕГО СКАЗАТЬ-ТО ХОТЕЛ, МИЛОК?!', PHP_EOL;
while (!$grandma->finished()) {
    echo '> ';
    $line = fgets(STDIN);
    if ($line === false) {
        break;
    }
    echo $grandma->reply($line), PHP_EOL;
}
