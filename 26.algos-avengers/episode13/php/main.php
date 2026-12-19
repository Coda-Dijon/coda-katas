<?php

require __DIR__ . '/vendor/autoload.php';

use Avengers\LokiCode;

echo 'Is "Kayak" a palindrome? ' . (LokiCode::isPalindrome('Kayak') ? 'yes' : 'no') . "\n";
echo 'Is "Thor" a palindrome? ' . (LokiCode::isPalindrome('Thor') ? 'yes' : 'no') . "\n";
