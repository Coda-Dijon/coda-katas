<?php

require __DIR__ . '/vendor/autoload.php';

use Avengers\Avenger;
use Avengers\AvengersRanking;

$team = [
    new Avenger('Hulk', 12000),
    new Avenger('Iron Man', 6000),
    new Avenger('Thor', 8000),
];

AvengersRanking::sortByPower($team);

foreach ($team as $avenger) {
    echo "{$avenger->name}: {$avenger->power}\n";
}
