<?php

require __DIR__ . '/vendor/autoload.php';

use Avengers\Avenger;
use Avengers\AvengersScanner;

$team = [
    new Avenger('Thor', 8000),
    new Avenger('Hulk', 12000),
];

echo 'Is Hulk present? ' . (AvengersScanner::isAvengerPresent($team, 'Hulk') ? 'yes' : 'no') . "\n";
echo 'Is Loki present? ' . (AvengersScanner::isAvengerPresent($team, 'Loki') ? 'yes' : 'no') . "\n";
