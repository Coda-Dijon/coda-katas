<?php

use Avengers\Avenger;
use Avengers\TesseractEnergy;

it('sums all energy', function () {
    $team = [
        new Avenger('Thor', 8000),
        new Avenger('Hulk', 12000),
    ];
    expect(TesseractEnergy::totalTesseractEnergy($team))->toBe(20000);
});

it('handles empty team', function () {
    expect(TesseractEnergy::totalTesseractEnergy([]))->toBe(0);
});

it('handles single member', function () {
    expect(TesseractEnergy::totalTesseractEnergy([new Avenger('Thor', 8000)]))->toBe(8000);
});
