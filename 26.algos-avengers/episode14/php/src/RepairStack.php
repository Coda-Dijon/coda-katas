<?php

namespace Avengers;

class RepairStack
{
    /** @var string[] */
    private array $items = [];
    private int $count = 0;

    public function push(string $suitName): void
    {
    }

    // Retourne null si la pile est vide
    public function pop(): ?string
    {
        return null;
    }
}
