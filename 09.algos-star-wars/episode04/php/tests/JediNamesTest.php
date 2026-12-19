<?php

use Jedi\JediNames;

describe("Episode 4: L'unicité de la Force", function () {
    it('removes duplicate Jedi names', function () {
        expect(JediNames::uniqueJediNames(['Luke', 'Yoda', 'Luke', 'Obi-Wan', 'Yoda']))
            ->toBe(['Luke', 'Yoda', 'Obi-Wan']);
    });

    it('handles empty array', function () {
        expect(JediNames::uniqueJediNames([]))->toBe([]);
    });

    it('handles array with no duplicates', function () {
        expect(JediNames::uniqueJediNames(['Luke', 'Yoda', 'Obi-Wan']))
            ->toBe(['Luke', 'Yoda', 'Obi-Wan']);
    });

    it('handles array with all same names', function () {
        expect(JediNames::uniqueJediNames(['Yoda', 'Yoda', 'Yoda']))
            ->toBe(['Yoda']);
    });
});
