<?php

use Clones\CloneSequence;

describe('Episode 6: La Séquence des Clones', function () {
    it('generates first 10 Fibonacci numbers', function () {
        expect(CloneSequence::cloneSequence(10))
            ->toBe([0, 1, 1, 2, 3, 5, 8, 13, 21, 34]);
    });

    it('handles n = 0', function () {
        expect(CloneSequence::cloneSequence(0))->toBe([]);
    });

    it('handles n = 1', function () {
        expect(CloneSequence::cloneSequence(1))->toBe([0]);
    });

    it('handles n = 2', function () {
        expect(CloneSequence::cloneSequence(2))->toBe([0, 1]);
    });

    it('handles larger sequence', function () {
        expect(CloneSequence::cloneSequence(15))
            ->toBe([0, 1, 1, 2, 3, 5, 8, 13, 21, 34, 55, 89, 144, 233, 377]);
    });
});
