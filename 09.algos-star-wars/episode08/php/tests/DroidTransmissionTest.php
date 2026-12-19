<?php

use Transmission\DroidTransmission;

describe('Episode 8: La Transmission Droïde', function () {
    it('generates first term', function () {
        expect(DroidTransmission::droidTransmission(1))->toBe('1');
    });

    it('generates second term', function () {
        expect(DroidTransmission::droidTransmission(2))->toBe('11');
    });

    it('generates third term', function () {
        expect(DroidTransmission::droidTransmission(3))->toBe('21');
    });

    it('generates fourth term', function () {
        expect(DroidTransmission::droidTransmission(4))->toBe('1211');
    });

    it('generates fifth term', function () {
        expect(DroidTransmission::droidTransmission(5))->toBe('111221');
    });

    it('generates sixth term', function () {
        expect(DroidTransmission::droidTransmission(6))->toBe('312211');
    });

    it('generates seventh term', function () {
        expect(DroidTransmission::droidTransmission(7))->toBe('13112221');
    });
});
