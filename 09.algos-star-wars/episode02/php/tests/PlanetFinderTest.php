<?php

use Planets\Planet;
use Planets\PlanetFinder;

describe("Episode 2 : l'arbre des Planètes", function () {
    $galaxy = new Planet('Coruscant', [
        new Planet('Tatooine', [new Planet('Naboo', [new Planet('Alderaan')])]),
        new Planet('Hoth', [new Planet('Dagobah'), new Planet('Endor')]),
        new Planet('Mustafar', [new Planet('Geonosis')]),
    ]);

    it('finds planets in the galaxy', function () use ($galaxy) {
        expect(PlanetFinder::findPlanet($galaxy, 'Naboo'))->toBeTrue()
            ->and(PlanetFinder::findPlanet($galaxy, 'Endor'))->toBeTrue()
            ->and(PlanetFinder::findPlanet($galaxy, 'Geonosis'))->toBeTrue()
            ->and(PlanetFinder::findPlanet($galaxy, 'Coruscant'))->toBeTrue()
            ->and(PlanetFinder::findPlanet($galaxy, 'Hoth'))->toBeTrue()
            ->and(PlanetFinder::findPlanet($galaxy, 'Tatooine'))->toBeTrue()
            ->and(PlanetFinder::findPlanet($galaxy, 'Dagobah'))->toBeTrue()
            ->and(PlanetFinder::findPlanet($galaxy, 'Alderaan'))->toBeTrue()
            ->and(PlanetFinder::findPlanet($galaxy, 'Mustafar'))->toBeTrue()
            ->and(PlanetFinder::findPlanet($galaxy, 'Yavin'))->toBeFalse();
    });
});
