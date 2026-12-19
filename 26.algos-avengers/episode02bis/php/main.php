<?php

require __DIR__ . '/vendor/autoload.php';

use Avengers\VisionProtocol;

$codes = [1, 2, 4, 7, 15, 17];

foreach ($codes as $code) {
    if (VisionProtocol::isPrime($code)) {
        echo "Code $code : accès autorisé par Vision\n";
    } else {
        echo "Code $code : accès refusé par Vision\n";
    }
}
