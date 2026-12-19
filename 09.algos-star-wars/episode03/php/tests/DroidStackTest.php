<?php

use Droids\DroidStack;

describe('Episode 3 : le réveil des Droïdes', function () {
    it('manages droids correctly', function () {
        $stack = new DroidStack();
        foreach (['R2D2', 'C3PO', 'BB8', 'K2SO', 'IG-88', 'D-O', 'Chopper', 'L3-37', 'BD-1', 'HK-47'] as $droid) {
            $stack->push($droid);
        }

        expect($stack->pop())->toBe('HK-47')
            ->and($stack->pop())->toBe('BD-1')
            ->and($stack->pop())->toBe('L3-37');
    });

    it('returns null when no droid', function () {
        expect((new DroidStack())->pop())->toBeNull();
    });
});
