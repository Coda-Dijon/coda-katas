<?php

use Avengers\WarCry;

it('converts lowercase name', function () {
    $name = 'thor';
    WarCry::toWarCry($name);
    expect($name)->toBe('THOR');
});

it('converts name with space', function () {
    $name = 'Iron Man';
    WarCry::toWarCry($name);
    expect($name)->toBe('IRON MAN');
});

it('handles already uppercase', function () {
    $name = 'HULK';
    WarCry::toWarCry($name);
    expect($name)->toBe('HULK');
});

it('handles empty string', function () {
    $name = '';
    WarCry::toWarCry($name);
    expect($name)->toBe('');
});
