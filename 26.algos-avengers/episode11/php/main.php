<?php

require __DIR__ . '/vendor/autoload.php';

use Avengers\AvengersCensus;

$names = ['Thor', 'Hulk', 'Thor', 'Iron Man', 'Hulk', 'Thor'];

$counts = AvengersCensus::census($names);

foreach ($counts as $heroCount) {
    echo "{$heroCount->name}: {$heroCount->count}\n";
}
