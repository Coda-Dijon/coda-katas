<?php

use Avengers\AvengersCall;

// Exécute le programme et renvoie tout ce qu'il a affiché avec echo
function outputOf(callable $program): string
{
    ob_start();
    try {
        $program();
    } finally {
        $output = ob_get_clean();
    }
    return $output;
}

it('prints one line per hero', function () {
    expect(outputOf(fn () => AvengersCall::main(['main.php', 'Thor', 'Hulk', 'Iron Man'])))
        ->toBe(<<<TXT
            Thor a répondu à l'appel !
            Hulk a répondu à l'appel !
            Iron Man a répondu à l'appel !

            TXT);
});

it('prints nothing without arguments', function () {
    expect(outputOf(fn () => AvengersCall::main(['main.php'])))->toBe('');
});
