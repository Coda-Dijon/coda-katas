<?php

use Avengers\Avenger;
use Avengers\AvengersRanking;

/**
 * @param Avenger[] $team
 * @return string[]
 */
function namesOf(array $team): array
{
    return array_map(fn (Avenger $avenger) => $avenger->name, $team);
}

it('sorts by ascending power', function () {
    $team = [
        new Avenger('Hulk', 12000),
        new Avenger('Iron Man', 6000),
        new Avenger('Thor', 8000),
    ];
    AvengersRanking::sortByPower($team);

    expect(namesOf($team))->toBe(['Iron Man', 'Thor', 'Hulk']);
});

it('handles already sorted', function () {
    $team = [
        new Avenger('Iron Man', 6000),
        new Avenger('Thor', 8000),
        new Avenger('Hulk', 12000),
    ];
    AvengersRanking::sortByPower($team);

    expect(namesOf($team))->toBe(['Iron Man', 'Thor', 'Hulk']);
});

it('handles single member', function () {
    $team = [new Avenger('Thor', 8000)];
    AvengersRanking::sortByPower($team);

    expect(namesOf($team))->toBe(['Thor']);
});

it('handles equal power', function () {
    $team = [
        new Avenger('Thor', 8000),
        new Avenger('Iron Man', 8000),
    ];
    AvengersRanking::sortByPower($team);

    expect(array_map(fn (Avenger $avenger) => $avenger->power, $team))->toBe([8000, 8000]);
});
