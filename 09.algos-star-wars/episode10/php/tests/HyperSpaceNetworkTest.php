<?php

use Hyperspace\HyperSpaceNetwork;

describe("Episode 10: Les Routes de l'Hyperespace", function () {
    $network = [
        'Coruscant' => ['Tatooine', 'Naboo'],
        'Tatooine' => ['Hoth'],
        'Naboo' => ['Alderaan'],
        'Hoth' => ['Dagobah'],
        'Alderaan' => [],
        'Dagobah' => [],
        'Mustafar' => ['Geonosis'],
        'Geonosis' => [],
    ];

    it('finds path between connected planets', function () use ($network) {
        expect(HyperSpaceNetwork::canReach($network, 'Coruscant', 'Dagobah'))->toBeTrue()
            ->and(HyperSpaceNetwork::canReach($network, 'Coruscant', 'Alderaan'))->toBeTrue();
    });

    it('detects when planets are not connected', function () use ($network) {
        expect(HyperSpaceNetwork::canReach($network, 'Coruscant', 'Mustafar'))->toBeFalse()
            ->and(HyperSpaceNetwork::canReach($network, 'Tatooine', 'Mustafar'))->toBeFalse();
    });

    it('handles same start and destination', function () use ($network) {
        expect(HyperSpaceNetwork::canReach($network, 'Coruscant', 'Coruscant'))->toBeTrue();
    });

    it('handles non-existent planets', function () use ($network) {
        expect(HyperSpaceNetwork::canReach($network, 'Unknown', 'Tatooine'))->toBeFalse()
            ->and(HyperSpaceNetwork::canReach($network, 'Coruscant', 'Unknown'))->toBeFalse();
    });

    it('handles cyclic graphs', function () {
        $cyclicNetwork = [
            'A' => ['B'],
            'B' => ['C'],
            'C' => ['A'],
        ];

        expect(HyperSpaceNetwork::canReach($cyclicNetwork, 'A', 'C'))->toBeTrue()
            ->and(HyperSpaceNetwork::canReach($cyclicNetwork, 'B', 'A'))->toBeTrue();
    });
});
