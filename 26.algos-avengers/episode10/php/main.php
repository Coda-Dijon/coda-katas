<?php

require __DIR__ . '/vendor/autoload.php';

use Avengers\AvengersUniqueness;

$names = ['Thor', 'Hulk', 'Thor', 'Iron Man', 'Hulk'];

$unique = AvengersUniqueness::uniqueAvengerNames($names);

foreach ($unique as $name) {
    echo $name . "\n";
}
