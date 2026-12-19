<?php

require __DIR__ . '/vendor/autoload.php';

use Avengers\RepairStack;

$stack = new RepairStack();

$stack->push('Mark III');
$stack->push('Mark IV');

echo 'Repairing: ' . $stack->pop() . "\n";
echo 'Repairing: ' . $stack->pop() . "\n";
