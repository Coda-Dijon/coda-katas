<?php

use Avengers\AvengersCensus;
use Avengers\HeroCount;

it('counts occurrences keeping order', function () {
    $names = ['Thor', 'Hulk', 'Thor', 'Iron Man', 'Hulk', 'Thor'];

    expect(AvengersCensus::census($names))->toEqual([
        new HeroCount('Thor', 3),
        new HeroCount('Hulk', 2),
        new HeroCount('Iron Man', 1),
    ]);
});

it('handles empty list', function () {
    expect(AvengersCensus::census([]))->toBe([]);
});

it('handles single name repeated', function () {
    $names = ['Thor', 'Thor', 'Thor'];

    expect(AvengersCensus::census($names))->toEqual([new HeroCount('Thor', 3)]);
});
