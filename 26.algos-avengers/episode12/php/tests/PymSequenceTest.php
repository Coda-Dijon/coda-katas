<?php

use Avengers\PymSequence;

it('generates first eight terms', function () {
    expect(PymSequence::pymSequence(8))->toBe([0, 1, 1, 2, 3, 5, 8, 13]);
});

it('handles zero terms', function () {
    expect(PymSequence::pymSequence(0))->toBe([]);
});

it('handles one term', function () {
    expect(PymSequence::pymSequence(1))->toBe([0]);
});

it('handles two terms', function () {
    expect(PymSequence::pymSequence(2))->toBe([0, 1]);
});
