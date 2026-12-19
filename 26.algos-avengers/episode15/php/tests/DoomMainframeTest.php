<?php

use Avengers\DoomHash;
use Avengers\DoomMainframe;

it('finds password from known prefix', function () {
    $result = DoomMainframe::crackDoomPassword('Avengers', 4);

    expect($result->password)->toBe('Avengers#92')
        ->and(DoomHash::matchesDoomRules($result->password))->toBeTrue();
});

it('returns no password when suffix too short', function () {
    $result = DoomMainframe::crackDoomPassword('Avengers', 2);

    expect($result->password)->toBe('');
});

it('counts only candidates that respect the rules', function () {
    $result = DoomMainframe::crackDoomPassword('Avengers', 4);

    expect($result->attempts)
        ->toBeGreaterThan(0)
        ->toBeLessThan(1_000_000); // le préfixe doit réduire l'espace, pas l'exploser
});
