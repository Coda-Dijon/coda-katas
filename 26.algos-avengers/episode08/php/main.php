<?php

require __DIR__ . '/vendor/autoload.php';

use Avengers\WarCry;

$name = 'Iron Man';

WarCry::toWarCry($name);
echo $name . "\n";
