<?php

use Avengers\AvengersAssemble;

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

it('prints avengers assemble', function () {
    expect(outputOf(fn () => AvengersAssemble::main()))
        ->toBe("Avengers, assemble !\n");
});
