<?php

use Avengers\AvengersUniqueness;

it('removes duplicates keeping order', function () {
    $names = ['Thor', 'Hulk', 'Thor', 'Iron Man', 'Hulk'];

    expect(AvengersUniqueness::uniqueAvengerNames($names))->toBe(['Thor', 'Hulk', 'Iron Man']);
});

it('handles empty list', function () {
    expect(AvengersUniqueness::uniqueAvengerNames([]))->toBe([]);
});

it('handles no duplicates', function () {
    $names = ['Thor', 'Hulk', 'Iron Man'];

    expect(AvengersUniqueness::uniqueAvengerNames($names))->toBe(['Thor', 'Hulk', 'Iron Man']);
});

it('handles only duplicates', function () {
    $names = ['Thor', 'Thor', 'Thor'];

    expect(AvengersUniqueness::uniqueAvengerNames($names))->toBe(['Thor']);
});
