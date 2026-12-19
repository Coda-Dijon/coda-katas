<?php

require __DIR__ . '/vendor/autoload.php';

use Avengers\Avenger;
use Avengers\AveragePower;

$team = [
    new Avenger('Thor', 8000),
    new Avenger('Hulk', 12000),
    new Avenger('Iron Man', 6000),
];

printf("Average power: %.2F\n", AveragePower::averagePower($team));
