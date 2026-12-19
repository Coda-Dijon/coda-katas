<?php

require __DIR__ . '/vendor/autoload.php';

use Avengers\PymSequence;

$sequence = PymSequence::pymSequence(8);

foreach ($sequence as $term) {
    echo $term . ' ';
}
echo "\n";
