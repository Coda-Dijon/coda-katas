<?php

use Skywalker\Jedi;
use Skywalker\SkywalkerPower;

describe('Episode 1 : la puissance de Skywalker', function () {
    it('calculates total power of the bloodline', function () {
        $tree = new Jedi('Anakin', 100, [
            new Jedi('Luke', 120, [
                new Jedi('Rey', 100),
            ]),
            new Jedi('Leia', 90),
        ]);

        expect(SkywalkerPower::skywalkerPower($tree))->toBe(410);
    });
});
