<?php

use Holocron\HolocronSystem;

describe('Episode 09: Le Mystère du Système Holocron', function () {
    describe('hqsToDecimal', function () {
        it('converts single symbols', function () {
            expect(HolocronSystem::hqsToDecimal('⚫'))->toBe(-2)
                ->and(HolocronSystem::hqsToDecimal('⚪'))->toBe(-1)
                ->and(HolocronSystem::hqsToDecimal('0'))->toBe(0)
                ->and(HolocronSystem::hqsToDecimal('⭐'))->toBe(1)
                ->and(HolocronSystem::hqsToDecimal('Y'))->toBe(2);
        });

        it('converts two-digit numbers', function () {
            expect(HolocronSystem::hqsToDecimal('Y0'))->toBe(10)
                ->and(HolocronSystem::hqsToDecimal('⭐⭐'))->toBe(6)
                ->and(HolocronSystem::hqsToDecimal('⚪⚫'))->toBe(-7);
        });

        it('converts three-digit numbers', function () {
            expect(HolocronSystem::hqsToDecimal('Y⭐⭐'))->toBe(56)
                ->and(HolocronSystem::hqsToDecimal('Y⭐0⚪'))->toBe(274);
        });

        it('converts larger numbers', function () {
            expect(HolocronSystem::hqsToDecimal('⭐0000'))->toBe(625)
                ->and(HolocronSystem::hqsToDecimal('YYYYY'))->toBe(1562);
        });

        it('handles negative results', function () {
            expect(HolocronSystem::hqsToDecimal('⚫⚫'))->toBe(-12)
                ->and(HolocronSystem::hqsToDecimal('⚪0'))->toBe(-5);
        });
    });

    describe('calculateForceAverage', function () {
        it('for hqs file', function () {
            $measurements = preg_split('/\r?\n/', trim(file_get_contents(__DIR__ . '/hqs')));

            expect(HolocronSystem::calculateForceAverage($measurements))
                ->toEqualWithDelta(401.1026, 0.0001);
        });
    });
});
