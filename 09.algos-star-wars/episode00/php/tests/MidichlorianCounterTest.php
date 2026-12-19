<?php

use Midichlorians\Jedi;
use Midichlorians\MidichlorianCounter;

describe('Episode 0: les Midichloriens', function () {
    it('sums all midichlorians', function () {
        expect(MidichlorianCounter::totalMidichlorians([
            new Jedi('Luke', 8000),
            new Jedi('Yoda', 12000),
        ]))->toBe(20000);
    });

    it('handles empty list', function () {
        expect(MidichlorianCounter::totalMidichlorians([]))->toBe(0);
    });
});
