<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\App;
use function Utils\titleCase;
use function Utils\truncate;
use const Utils\APP_VERSION;

$app = new App();
$app->run();

echo PHP_EOL . "--- Вспомогательные функции ---" . PHP_EOL;
echo "Версия приложения: " . APP_VERSION . PHP_EOL;
echo "titleCase: " . titleCase('здравствуйте мир') . PHP_EOL;
echo "truncate: " . truncate('Это очень длинная строка, которая должна быть обрезана', 25) . PHP_EOL;
