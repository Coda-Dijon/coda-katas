<?php

require __DIR__ . '/vendor/autoload.php';

use Avengers\Avenger;
use Avengers\StrongestAvenger;

$team = [
    new Avenger('Thor', 8000),
    new Avenger('Hulk', 12000),
    new Avenger('Iron Man', 6000),
];

$strongest = StrongestAvenger::strongestAvenger($team);
if ($strongest !== null) {
    echo "Strongest Avenger: {$strongest->name} ({$strongest->power})\n";
}
