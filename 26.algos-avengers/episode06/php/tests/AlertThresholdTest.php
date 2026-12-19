<?php

use Avengers\AlertThreshold;
use Avengers\Avenger;

it('counts members above threshold', function () {
    $team = [
        new Avenger('Thor', 8000),
        new Avenger('Hulk', 12000),
        new Avenger('Iron Man', 6000),
    ];
    expect(AlertThreshold::countAboveThreshold($team, 7000))->toBe(2);
});

it('handles empty team', function () {
    expect(AlertThreshold::countAboveThreshold([], 1000))->toBe(0);
});

it('handles nobody above', function () {
    $team = [
        new Avenger('Hawkeye', 3000),
        new Avenger('Black Widow', 3500),
    ];
    expect(AlertThreshold::countAboveThreshold($team, 9000))->toBe(0);
});

it('handles everybody above', function () {
    $team = [
        new Avenger('Thor', 8000),
        new Avenger('Hulk', 12000),
    ];
    expect(AlertThreshold::countAboveThreshold($team, 1000))->toBe(2);
});
