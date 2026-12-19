<?php

use Avengers\VisionProtocol;

it('rejects numbers below two', function () {
    expect(VisionProtocol::isPrime(-7))->toBeFalse()
        ->and(VisionProtocol::isPrime(0))->toBeFalse()
        ->and(VisionProtocol::isPrime(1))->toBeFalse();
});

it('accepts two, the only even prime', function () {
    expect(VisionProtocol::isPrime(2))->toBeTrue();
});

it('rejects even numbers above two', function () {
    expect(VisionProtocol::isPrime(4))->toBeFalse()
        ->and(VisionProtocol::isPrime(100))->toBeFalse();
});

it('accepts known primes', function () {
    expect(VisionProtocol::isPrime(7))->toBeTrue()
        ->and(VisionProtocol::isPrime(17))->toBeTrue()
        ->and(VisionProtocol::isPrime(97))->toBeTrue();
});

it('rejects known composites', function () {
    expect(VisionProtocol::isPrime(15))->toBeFalse()
        ->and(VisionProtocol::isPrime(91))->toBeFalse(); // 7 x 13, piège classique
});
