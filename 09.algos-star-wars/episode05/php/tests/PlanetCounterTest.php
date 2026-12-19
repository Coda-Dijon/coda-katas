<?php

use Planets\PlanetCounter;

describe('Episode 5: Le Recensement Galactique', function () {
    it('counts planet occurrences', function () {
        expect(PlanetCounter::countPlanets(['Tatooine', 'Hoth', 'Tatooine', 'Naboo', 'Hoth', 'Tatooine']))
            ->toEqual([
                'Tatooine' => 3,
                'Hoth' => 2,
                'Naboo' => 1,
            ]);
    });

    it('handles empty array', function () {
        expect(PlanetCounter::countPlanets([]))->toBe([]);
    });

    it('handles single planet repeated', function () {
        expect(PlanetCounter::countPlanets(['Coruscant', 'Coruscant', 'Coruscant']))
            ->toBe(['Coruscant' => 3]);
    });

    it('handles all different planets', function () {
        expect(PlanetCounter::countPlanets(['Tatooine', 'Hoth', 'Naboo']))
            ->toEqual([
                'Tatooine' => 1,
                'Hoth' => 1,
                'Naboo' => 1,
            ]);
    });
});
