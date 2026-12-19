<?php

use Avengers\Avenger;
use Avengers\AvengersScanner;

it('finds present avenger', function () {
    $team = [
        new Avenger('Thor', 8000),
        new Avenger('Hulk', 12000),
    ];
    expect(AvengersScanner::isAvengerPresent($team, 'Hulk'))->toBeTrue();
});

it('does not find absent avenger', function () {
    $team = [
        new Avenger('Thor', 8000),
        new Avenger('Hulk', 12000),
    ];
    expect(AvengersScanner::isAvengerPresent($team, 'Ultron'))->toBeFalse();
});

it('handles empty team', function () {
    expect(AvengersScanner::isAvengerPresent([], 'Thor'))->toBeFalse();
});

it('finds last avenger', function () {
    $team = [
        new Avenger('Thor', 8000),
        new Avenger('Hulk', 12000),
        new Avenger('Loki', 6000),
    ];
    expect(AvengersScanner::isAvengerPresent($team, 'Loki'))->toBeTrue();
});

it('compares names strictly', function () {
    // Avec ==, PHP compare deux chaînes "numériques" comme des nombres : "1e3" == "1000" vaut true !
    $team = [new Avenger('1e3', 1000)];
    expect(AvengersScanner::isAvengerPresent($team, '1000'))->toBeFalse();
});
