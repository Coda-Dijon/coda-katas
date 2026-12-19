<?php

require __DIR__ . '/vendor/autoload.php';

use Avengers\InvertedMessage;

$message = 'ikol';

InvertedMessage::reverseMessage($message);
echo $message . "\n";
