<?php

use Avengers\Avenger;
use Avengers\StrongestAvenger;

it('finds the strongest', function () {
    $team = [
        new Avenger('Thor', 8000),
        new Avenger('Hulk', 12000),
        new Avenger('Iron Man', 6000),
    ];
    $strongest = StrongestAvenger::strongestAvenger($team);

    expect($strongest)->not->toBeNull()
        ->and($strongest->name)->toBe('Hulk');
});

it('handles empty team', function () {
    expect(StrongestAvenger::strongestAvenger([]))->toBeNull();
});

it('handles single member', function () {
    $strongest = StrongestAvenger::strongestAvenger([new Avenger('Thor', 8000)]);

    expect($strongest)->not->toBeNull()
        ->and($strongest->name)->toBe('Thor');
});

it('returns first on tie', function () {
    $team = [
        new Avenger('Thor', 8000),
        new Avenger('Iron Man', 8000),
    ];
    $strongest = StrongestAvenger::strongestAvenger($team);

    expect($strongest)->not->toBeNull()
        ->and($strongest->name)->toBe('Thor');
});
