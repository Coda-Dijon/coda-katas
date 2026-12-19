<?php

require __DIR__ . '/vendor/autoload.php';

use Avengers\AlertThreshold;
use Avengers\Avenger;

$team = [
    new Avenger('Thor', 8000),
    new Avenger('Hulk', 12000),
    new Avenger('Iron Man', 6000),
];

echo 'Avengers above 7000: ' . AlertThreshold::countAboveThreshold($team, 7000) . "\n";
