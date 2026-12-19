<?php

namespace Droids;

class DroidStack
{
    /** @var mixed[] */
    private array $stack = [];

    public function push(mixed $droid): void
    {
        $this->stack[] = $droid;
    }

    public function pop(): mixed
    {
        // array_pop renvoie null quand le tableau est vide
        return array_pop($this->stack);
    }
}
