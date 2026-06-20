<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use SampleApp\Hello;

$hello = new Hello();
echo $hello->greet('World') . PHP_EOL;
