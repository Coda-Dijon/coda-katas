<?php

use Avengers\Avenger;
use Avengers\AveragePower;

it('computes exact average', function () {
    $team = [
        new Avenger('Thor', 8000),
        new Avenger('Hulk', 12000),
        new Avenger('Iron Man', 10000),
    ];
    expect(AveragePower::averagePower($team))->toEqualWithDelta(10000.0, 0.0001);
});

it('computes non exact average', function () {
    $team = [
        new Avenger('Thor', 8000),
        new Avenger('Hulk', 12000),
        new Avenger('Iron Man', 6000),
    ];
    expect(AveragePower::averagePower($team))->toEqualWithDelta(26000.0 / 3.0, 0.0001);
});

it('handles empty team', function () {
    expect(AveragePower::averagePower([]))->toEqualWithDelta(0.0, 0.0001);
});

it('handles single member', function () {
    expect(AveragePower::averagePower([new Avenger('Thor', 8000)]))->toEqualWithDelta(8000.0, 0.0001);
});
