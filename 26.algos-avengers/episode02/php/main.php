<?php

require __DIR__ . '/vendor/autoload.php';

use Avengers\Avenger;
use Avengers\TesseractEnergy;

$team = [
    new Avenger('Thor', 8000),
    new Avenger('Hulk', 12000),
];

echo 'Total tesseract energy: ' . TesseractEnergy::totalTesseractEnergy($team) . "\n";
